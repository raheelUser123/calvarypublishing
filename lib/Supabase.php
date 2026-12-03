<?php
/**
 * Minimal server-side Supabase (PostgREST) client.
 * Uses the service role key — never expose it to the browser.
 */
class Supabase
{
    private string $url;
    private string $key;

    public function __construct(?string $url = null, ?string $key = null)
    {
        $this->url = rtrim($url ?? (string) config('supabase.url'), '/');
        $this->key = $key ?? (string) config('supabase.key');
    }

    public function isConfigured(): bool
    {
        return $this->url !== '' && $this->key !== '' && strpos($this->url, 'YOUR-PROJECT') === false;
    }

    /** INSERT one row; returns the inserted row. */
    public function insert(string $table, array $row): array
    {
        return $this->request('POST', $table, [], $row, ['Prefer: return=representation'])[0] ?? [];
    }

    /** SELECT rows. $query is PostgREST params, e.g. ['select'=>'*','order'=>'created_at.desc','limit'=>50]. */
    public function select(string $table, array $query = [], ?int &$total = null): array
    {
        $headers = ['Prefer: count=exact'];
        $rows = $this->request('GET', $table, $query, null, $headers, $respHeaders);
        if (isset($respHeaders['content-range']) && preg_match('#/(\d+)$#', $respHeaders['content-range'], $m)) {
            $total = (int) $m[1];
        }
        return $rows;
    }

    /** UPDATE rows matching $filters, e.g. ['id' => 'eq.<uuid>']. */
    public function update(string $table, array $filters, array $values): array
    {
        return $this->request('PATCH', $table, $filters, $values, ['Prefer: return=representation']);
    }

    public function delete(string $table, array $filters): void
    {
        $this->request('DELETE', $table, $filters);
    }

    private function request(string $method, string $table, array $query = [], ?array $body = null, array $extraHeaders = [], ?array &$respHeaders = null): array
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException('Supabase is not configured.');
        }
        $endpoint = $this->url . '/rest/v1/' . rawurlencode($table);
        if ($query) {
            $endpoint .= '?' . http_build_query($query);
        }
        $headers = array_merge([
            'apikey: ' . $this->key,
            'Authorization: Bearer ' . $this->key,
            'Content-Type: application/json',
            'Accept: application/json',
        ], $extraHeaders);

        $respHeaders = [];
        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HEADERFUNCTION => function ($ch, $line) use (&$respHeaders) {
                $parts = explode(':', $line, 2);
                if (count($parts) === 2) {
                    $respHeaders[strtolower(trim($parts[0]))] = trim($parts[1]);
                }
                return strlen($line);
            },
        ]);
        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        }
        $response = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new RuntimeException('Supabase request failed: ' . $error);
        }
        if ($status >= 400) {
            throw new RuntimeException("Supabase error ($status): " . $response);
        }
        $decoded = json_decode($response ?: '[]', true);
        return is_array($decoded) ? $decoded : [];
    }
}
