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
                return $row;
            }
            error_log('Database error: ' . $e->getMessage());
        }

        // Fallback: keep the request as a JSON file so nothing is lost.
        $row['created_at'] = date('c');
        $file = BASE_PATH . '/storage/leads/' . date('Y-m-d_His') . '_' . bin2hex(random_bytes(3)) . '.json';
        @file_put_contents($file, json_encode($row, JSON_PRETTY_PRINT));
        return $row;
    }

    public static function notify(array $data): void
    {
        $services = service_options();
        $serviceName = $services[$data['service']] ?? $data['service'];

        if ($data['form_type'] === 'newsletter') {
            Mailer::send(config('smtp.notify'), 'New newsletter subscriber', Mailer::layout('New Subscriber', '<p>' . e($data['email']) . ' subscribed from ' . e($data['source_page']) . '.</p>'));
            return;
        }

        $rows = [
            'Name' => $data['name'], 'Email' => $data['email'], 'Phone' => $data['phone'],
            'Service' => $serviceName, 'Package' => $data['package'], 'Budget' => $data['budget'], 'Manuscript' => $data['manuscript_status'],
            'Form' => $data['form_type'], 'Page' => $data['source_page'],
            'Landing page' => $_SESSION['landing_page'] ?? '', 'Referrer' => $_SESSION['referrer'] ?? '',
            'UTM' => !empty($_SESSION['utm']) ? http_build_query($_SESSION['utm'], '', ', ') : '',
            'IP' => client_ip(),
        ];
        $table = '<table cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;font-size:14px">';
        foreach ($rows as $k => $v) {
            if ($v === '' || $v === null) continue;
            $table .= '<tr><td style="border-bottom:1px solid #e5e7eb;width:140px;color:#6b7280"><strong>' . e($k) . '</strong></td><td style="border-bottom:1px solid #e5e7eb">' . e($v) . '</td></tr>';
        }
        $table .= '</table>';
        if ($data['message'] !== '') {
            $table .= '<p style="margin-top:16px"><strong>Message:</strong><br>' . nl2br(e($data['message'])) . '</p>';
        }
        Mailer::send(
            config('smtp.notify'),
            'New quote request: ' . $data['name'] . ($data['package'] ? ' — ' . $data['package'] . ' package' : ($serviceName ? ' — ' . $serviceName : '')),
            Mailer::layout('New Quote Request', $table),
            $data['email'],
            $data['name']
        );

        if (config('smtp.autoreply')) {
            $first = e(explode(' ', $data['name'])[0]);
            $body = "<p>Hi {$first},</p>"
                . '<p>Thank you for reaching out to ' . e(config('name')) . '! We have received your quote request and a publishing consultant will contact you within one business day with a custom plan and pricing for your book.</p>'
                . '<p>Need us sooner? Call us at <a href="' . e(tel_link()) . '" style="color:#e30b1f">' . e(config('phone')) . '</a>.</p>'
                . '<p style="margin-top:24px">Blessings,<br><strong>The ' . e(config('name')) . ' Team</strong><br><em style="color:#6b7280">' . e(config('tagline')) . '</em></p>';
            Mailer::send($data['email'], 'We received your quote request — ' . config('name'), Mailer::layout('Thank you for contacting us', $body));
        }
    }
}
