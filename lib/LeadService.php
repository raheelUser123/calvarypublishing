<?php
/**
 * Handles lead / contact / newsletter submissions:
 * validate → store in Supabase (with local JSON fallback) → notify by SMTP.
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
            'budget'      => $clean('budget', 60),
            'manuscript_status' => $clean('manuscript_status', 60),
            'message'     => $clean('message', 5000),
            'form_type'   => in_array($in['form_type'] ?? '', ['lead', 'contact', 'popup', 'quote', 'newsletter'], true) ? $in['form_type'] : 'lead',
            'source_page' => $clean('source_page', 300),
        ];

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
        $row = $data + [
            'ip_address'   => client_ip(),
            'user_agent'   => mb_substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 300),
            'landing_page' => $_SESSION['landing_page'] ?? null,
            'referrer'     => $_SESSION['referrer'] ?? null,
            'utm'          => $_SESSION['utm'] ?? new stdClass(),
            'status'       => 'new',
        ];

        $sb = new Supabase();
        $table = $data['form_type'] === 'newsletter' ? 'newsletter_subscribers' : 'leads';
        if ($table === 'newsletter_subscribers') {
            $row = ['email' => $data['email'], 'source_page' => $data['source_page'], 'ip_address' => client_ip()];
        }
        if ($sb->isConfigured()) {
            try {
                return $sb->insert($table, $row);
            } catch (Throwable $e) {
                error_log($e->getMessage());
                // duplicate newsletter email is fine
                if ($table === 'newsletter_subscribers' && strpos($e->getMessage(), '23505') !== false) {
                    return $row;
                }
            }
        }
        // Fallback: keep the lead locally so nothing is lost.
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
            'Service' => $serviceName, 'Budget' => $data['budget'], 'Manuscript' => $data['manuscript_status'],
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
            'New lead: ' . $data['name'] . ($serviceName ? ' — ' . $serviceName : ''),
            Mailer::layout('New Website Lead', $table),
            $data['email'],
            $data['name']
        );

        if (config('smtp.autoreply')) {
            $first = e(explode(' ', $data['name'])[0]);
            $body = "<p>Hi {$first},</p>"
                . '<p>Thank you for reaching out to ' . e(config('name')) . '! We have received your request and a publishing consultant will contact you within one business day.</p>'
                . '<p>Need us sooner? Call us at <a href="' . e(tel_link()) . '" style="color:#e30b1f">' . e(config('phone')) . '</a>.</p>'
                . '<p style="margin-top:24px">Blessings,<br><strong>The ' . e(config('name')) . ' Team</strong><br><em style="color:#6b7280">' . e(config('tagline')) . '</em></p>';
            Mailer::send($data['email'], 'We received your request — ' . config('name'), Mailer::layout('Thank you for contacting us', $body));
        }
    }
}
