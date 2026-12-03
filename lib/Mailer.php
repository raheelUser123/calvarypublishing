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

    /** Wraps content in the branded email layout. */
    public static function layout(string $title, string $body): string
    {
        $logo = url('assets/img/logo.png');
        $name = e(config('name'));
        $year = date('Y');
        $phone = e(config('phone'));
        $email = e(config('email'));
        return <<<HTML
<!DOCTYPE html><html><body style="margin:0;background:#f3f5f9;font-family:Arial,Helvetica,sans-serif;color:#1f2937">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f3f5f9;padding:24px 0"><tr><td align="center">
<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:10px;overflow:hidden;max-width:600px">
<tr><td style="padding:24px 32px;border-bottom:4px solid #e30b1f;text-align:center"><img src="{$logo}" alt="{$name}" width="200" style="max-width:200px;height:auto"></td></tr>
<tr><td style="padding:32px"><h2 style="margin:0 0 16px;color:#071c36;font-family:Georgia,serif">{$title}</h2>{$body}</td></tr>
<tr><td style="background:#071c36;color:#cbd5e1;padding:20px 32px;font-size:12px;text-align:center">{$name} · {$phone} · {$email}<br>&copy; {$year} {$name}. All rights reserved.</td></tr>
</table></td></tr></table></body></html>
HTML;
    }
}
