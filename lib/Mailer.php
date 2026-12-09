<?php
/**
 * SMTP mailer built on PHPMailer.
 */
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

class Mailer
{
    public static function isConfigured(): bool
    {
        return config('smtp.host') && config('smtp.username') && config('smtp.password');
    }

    /**
     * @param string|array $to
     */
    public static function send($to, string $subject, string $html, ?string $replyTo = null, ?string $replyName = null): bool
    {
        if (!class_exists(PHPMailer::class)) {
            error_log('PHPMailer not installed. Run: composer install');
            return false;
        }
        if (!self::isConfigured()) {
            error_log('SMTP not configured; email "' . $subject . '" not sent.');
            return false;
        }

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = config('smtp.host');
            $mail->SMTPAuth   = true;
            $mail->Username   = config('smtp.username');
            $mail->Password   = config('smtp.password');
            $mail->Port       = config('smtp.port');
            $mail->SMTPSecure = config('smtp.secure') === 'tls' ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
            $mail->CharSet    = 'UTF-8';
            $mail->Timeout    = 20;

            $mail->setFrom(config('smtp.from'), config('smtp.from_name'));
            foreach ((array) $to as $address) {
                foreach (array_filter(array_map('trim', explode(',', $address))) as $addr) {
                    $mail->addAddress($addr);
                }
            }
            if ($replyTo) {
                $mail->addReplyTo($replyTo, $replyName ?? '');
            }
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $html;
            $mail->AltBody = trim(html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '</p>', '</tr>'], "\n", $html))));
            return $mail->send();
        } catch (MailException $e) {
            error_log('Mailer error: ' . $mail->ErrorInfo);
            return false;
        }
    }

    public static function details(array $fields): string
    {
        $rows = '';
        foreach ($fields as $label => $value) {
            if ($value === '' || $value === null) {
                continue;
            }
            $rows .= '<tr><th scope="row" align="left" style="padding:9px 12px;border-bottom:1px solid #dce6f0;color:#334b65;font-size:13px">' . e($label)
                . '</th><td style="padding:9px 12px;border-bottom:1px solid #dce6f0;overflow-wrap:anywhere">' . e($value) . '</td></tr>';
        }
        return $rows === '' ? '' : '<table width="100%" cellpadding="0" cellspacing="0" style="background:#f2f6fb;margin:18px 0;font-size:14px">' . $rows . '</table>';
    }

    /** Wraps content in a branded layout using inline styles for email clients. */
    public static function layout(string $title, string $body, string $label = 'Calvary Publishers'): string
    {
        $logo = 'https://calvarypublishers.com/assets/img/logo.webp';
        $site = e(url());
        $name = e(config('name'));
        $tagline = e(config('tagline'));
        $email = e(config('email'));
        $heading = e($title);
        $eyebrow = e($label);
        return <<<HTML
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;background:#eef2f7;font-family:Arial,Helvetica,sans-serif;color:#24364b">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef2f7"><tr><td align="center" style="padding:28px 12px">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#fff;border:1px solid #dce6f0;border-top:5px solid #244c76;border-radius:14px">
<tr><td style="padding:26px 30px 18px"><a href="{$site}"><img src="{$logo}" alt="{$name}" width="160" style="display:block;width:160px;max-width:100%;height:auto;border:0"></a></td></tr>
<tr><td style="padding:10px 30px 30px;font-size:15px;line-height:1.6">
<p style="margin:0 0 8px;color:#244c76;font-size:12px;font-weight:bold;letter-spacing:1.5px;text-transform:uppercase">{$eyebrow}</p>
<h1 style="margin:0 0 16px;color:#0b203b;font-size:28px;line-height:1.2">{$heading}</h1>
{$body}</td></tr>
<tr><td style="background:#0b203b;color:#cfdef0;padding:20px 30px;border-radius:0 0 13px 13px;font-size:13px;line-height:1.6">
<strong style="color:#fff">{$name}</strong><br>{$tagline}<br><a href="mailto:{$email}" style="color:#d8eaff">{$email}</a></td></tr>
</table></td></tr></table></body></html>
HTML;
    }
}
