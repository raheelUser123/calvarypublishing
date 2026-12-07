<?php

class Recaptcha
{
    public const ACTION = 'form_submit';
    private const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    public static function enabled(): bool
    {
        return config('recaptcha.site_key') !== '' || config('recaptcha.secret_key') !== '';
    }

    public static function verify(mixed $token): bool
    {
        if (!self::enabled()) {
            return true;
        }

        $secret = config('recaptcha.secret_key');
        if (config('recaptcha.site_key') === '' || $secret === '' || !function_exists('curl_init')) {
            error_log('reCAPTCHA verification requires both keys and PHP cURL.');
            return false;
        }
        if (!is_string($token) || trim($token) === '' || strlen($token) > 8192) {
            return false;
        }

        $request = curl_init(self::VERIFY_URL);
        curl_setopt_array($request, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query(['secret' => $secret, 'response' => $token]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT => 6,
        ]);
        $body = curl_exec($request);
        $status = curl_getinfo($request, CURLINFO_RESPONSE_CODE);
        curl_close($request);

        if (!is_string($body) || $status !== 200) {
            error_log('reCAPTCHA verification service was unavailable.');
            return false;
        }
        $response = json_decode($body, true);
        $expectedHost = parse_url(config('url'), PHP_URL_HOST);
        $actualHost = $response['hostname'] ?? null;
        $score = $response['score'] ?? null;
        return ($response['success'] ?? false) === true
            && ($response['action'] ?? '') === self::ACTION
            && is_string($expectedHost) && is_string($actualHost)
            && self::hostname($actualHost) === self::hostname($expectedHost)
            && is_numeric($score) && $score <= 1 && $score >= config('recaptcha.min_score');
    }

    private static function hostname(string $host): string
    {
        return preg_replace('/^www\./', '', strtolower(rtrim($host, '.')));
    }
}
