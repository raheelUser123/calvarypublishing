<?php
/**
 * Handles lead / contact / newsletter submissions:
 * validate → save to the local SQLite database (JSON-file fallback) → notify by SMTP.
 */
class LeadService
{
    public const STATUSES = ['new', 'contacted', 'qualified', 'proposal', 'won', 'lost', 'spam'];

    /** Validate and normalise input. Returns [$data, $errors]. */
    public static function validate(array $in): array
    {
        $errors = [];
        $clean = fn($k, $max = 255) => mb_substr(trim(strip_tags((string) ($in[$k] ?? ''))), 0, $max);

        $data = [
            'name'        => $clean('name', 120),
            'email'       => strtolower($clean('email', 190)),
            'phone'       => $clean('phone', 40),
            'service'     => $clean('service', 120),
            'package'     => $clean('package', 80),
            'budget'      => $clean('budget', 60),
            'manuscript_status' => $clean('manuscript_status', 60),
            'message'     => $clean('message', 5000),
            'form_type'   => in_array($in['form_type'] ?? '', ['lead', 'contact', 'popup', 'quote', 'newsletter'], true) ? $in['form_type'] : 'lead',
            'source_page' => $clean('source_page', 300),
        ];

        if ($data['form_type'] === 'contact' && $clean('catalog_book') !== '') {
            $book = book_by_slug($clean('catalog_book'));
            if (!$book) {
                $errors['catalog_book'] = 'Please select a valid bookstore title.';
            } else {
                $data['book_slug'] = $book['slug'];
                $data['book_title'] = $book['title'];
            }
        }

        // Optional project details from the detailed contact form; stored with the message.
        $extras = [
            'Preferred contact' => $clean('contact_method', 40),
            'Book title'        => $clean('book_title', 200),
            'Genre'             => $clean('genre', 80),
            'Word count'        => $clean('word_count', 60),
            'Target publish date' => $clean('target_date', 20),
            'Manuscript link'   => filter_var($clean('manuscript_link', 500), FILTER_VALIDATE_URL) ?: '',
            'Heard about us'    => $clean('heard_about', 80),
            'First-time author' => $clean('first_time', 20),
        ];
        $extras = array_filter($extras, fn($v) => $v !== '');
        if ($extras) {
            $lines = [];
            foreach ($extras as $k => $v) $lines[] = $k . ': ' . $v;
            $data['message'] = trim($data['message'] . "\n\n--- Project details ---\n" . implode("\n", $lines));
        }

        if (!empty($in['require_agree']) && empty($in['agree'])) {
            $errors['agree'] = 'Please agree to the Terms & Conditions and Privacy Policy.';
        }
        if ($data['form_type'] !== 'newsletter' && mb_strlen($data['name']) < 2) {
            $errors['name'] = 'Please enter your name.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if ($data['phone'] !== '' && !preg_match('/^[0-9+()\-.\s]{7,40}$/', $data['phone'])) {
            $errors['phone'] = 'Please enter a valid phone number.';
        }
        if (in_array($data['form_type'], ['contact', 'quote'], true) && $data['phone'] === '') {
            $errors['phone'] = 'Please enter your phone number.';
        }
        return [$data, $errors];
    }

    public static function isSpam(array $in): bool
    {
        // Honeypot field must be empty, and form must not be submitted too fast.
        if (!empty($in['website'])) {
            return true;
        }
        $ts = (int) ($in['ts'] ?? 0);
        if ($ts > 0 && (time() - $ts) < 3) {
            return true;
        }
        // Simple rate limit: 5 submissions per 10 minutes per session.
        $now = time();
        $_SESSION['submits'] = array_filter($_SESSION['submits'] ?? [], fn($t) => $t > $now - 600);
        if (count($_SESSION['submits']) >= 5) {
            return true;
        }
        $_SESSION['submits'][] = $now;
        return false;
    }

    public static function store(array $data): array
    {
        $isNewsletter = $data['form_type'] === 'newsletter';
        $row = $isNewsletter
            ? ['email' => $data['email'], 'source_page' => $data['source_page'], 'ip_address' => client_ip()]
            : $data + [
                'ip_address'   => client_ip(),
                'user_agent'   => mb_substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 300),
                'landing_page' => $_SESSION['landing_page'] ?? null,
                'referrer'     => $_SESSION['referrer'] ?? null,
                'utm'          => !empty($_SESSION['utm']) ? json_encode($_SESSION['utm']) : null,
                'status'       => 'new',
            ];

        try {
            $row['id'] = Database::insert($isNewsletter ? 'newsletter_subscribers' : 'quotes', $row);
            return $row;
        } catch (Throwable $e) {
            // Duplicate newsletter email is not an error.
            if ($isNewsletter && stripos($e->getMessage(), 'UNIQUE') !== false) {
                return $row + ['duplicate' => true];
            }
            error_log('Database error: ' . $e->getMessage());
        }

        // Fallback: keep the request as a JSON file so nothing is lost.
        $row['created_at'] = date('c');
        $row['reference'] = bin2hex(random_bytes(6));
        $file = BASE_PATH . '/storage/leads/' . date('Y-m-d_His') . '_' . $row['reference'] . '.json';
        if (file_put_contents($file, json_encode($row, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), LOCK_EX) === false) {
            throw new RuntimeException('Unable to store form submission.');
        }
        return $row;
    }

    public static function notify(array $data, array $stored): void
    {
        $newsletter = $data['form_type'] === 'newsletter';
        $book = $data['book_title'] ?? '';
        $topic = match (true) {
            $newsletter => 'Newsletter subscription',
            $book !== '' => 'Book inquiry',
            $data['form_type'] === 'contact' => 'Contact inquiry',
            default => 'Publishing request',
        };
        $services = service_options();
        $serviceName = $services[$data['service']] ?? $data['service'];
        $details = [
            'Reference' => $stored['id'] ?? $stored['reference'] ?? '',
            'Book' => $book,
            'Service' => $serviceName,
            'Package' => $data['package'],
        ];
        $adminDetails = $details + [
            'Name' => $data['name'], 'Email' => $data['email'], 'Phone' => $data['phone'],
            'Budget' => $data['budget'], 'Manuscript' => $data['manuscript_status'],
            'Form' => $data['form_type'], 'Page' => $data['source_page'],
            'Landing page' => $stored['landing_page'] ?? '', 'Referrer' => $stored['referrer'] ?? '',
            'UTM' => !empty($_SESSION['utm']) ? http_build_query($_SESSION['utm'], '', ', ') : '',
        ];
        $adminBody = Mailer::details($adminDetails);
        if ($data['message'] !== '') {
            $adminBody .= '<p><strong>Message</strong><br>' . nl2br(e($data['message'])) . '</p>';
        }
        if (isset($stored['id'])) {
            $adminPath = $newsletter ? 'admin/subscribers' : 'admin/quote?id=' . (int) $stored['id'];
            $adminBody .= '<p><a style="color:#244c76" href="' . e(url($adminPath)) . '">Open in admin</a></p>';
        }
        Mailer::send(config('smtp.notify'), 'New ' . strtolower($topic), Mailer::layout('New ' . strtolower($topic), $adminBody, 'Admin notification'), $data['email'], $data['name']);

        if (!config('smtp.autoreply')) {
            return;
        }
        $title = $newsletter ? 'You’re subscribed!' : 'We’ve received your ' . strtolower($topic);
        if ($newsletter) {
            $body = '<p>Thanks for subscribing to Calvary Publishers. We’ll email you about new titles and publishing resources.</p>';
        } else {
            $first = e(explode(' ', $data['name'])[0]);
            $next = $book !== ''
                ? 'Our team will follow up about availability and how to get your copy.'
                : 'Our team will review your request and follow up by email.';
            $body = "<p>Hi {$first},</p><p>Thank you for reaching out to Calvary Publishers. {$next}</p>"
                . Mailer::details($details);
        }
        $body .= '<p>Blessings,<br><strong>The Calvary Publishers Team</strong></p>';
        Mailer::send($data['email'], $title, Mailer::layout($title, $body, $newsletter ? 'Subscription confirmed' : $topic), config('email'), config('name'));
    }
}
