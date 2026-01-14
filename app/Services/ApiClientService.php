<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ApiClientService
{
    protected int $timeout = 30;
    protected int $retryAttempts = 3;
    protected array $headers = [];
    protected ?array $auth = null;

    /**
     * Make HTTP GET request
     */
    public function get(string $url, array $headers = []): array
    {
        return $this->request('GET', $url, [], array_merge($this->headers, $headers));
    }

    /**
     * Make HTTP POST request
     */
    public function post(string $url, array $data = [], array $headers = []): array
    {
        return $this->request('POST', $url, $data, array_merge($this->headers, $headers));
    }

    /**
     * Set authentication
     */
    public function withAuth(array $config): self
    {
        $this->auth = $config;

        switch ($config['auth_type'] ?? 'none') {
            case 'api_key':
                $this->headers[$config['api_key_header'] ?? 'X-API-Key'] = $config['api_key'];
                break;

            case 'bearer':
                $this->headers['Authorization'] = 'Bearer ' . $config['bearer_token'];
                break;

            case 'basic':
                $this->headers['Authorization'] = 'Basic ' . base64_encode(
                    $config['username'] . ':' . $config['password']
                );
                break;
        }

        return $this;
    }

    /**
     * Set timeout
     */
    public function setTimeout(int $seconds): self
    {
        $this->timeout = $seconds;
        return $this;
    }

    /**
     * Set retry attempts
     */
    public function withRetry(int $attempts): self
    {
        $this->retryAttempts = $attempts;
        return $this;
    }

    /**
     * Add custom headers
     */
    public function withHeaders(array $headers): self
    {
        $this->headers = array_merge($this->headers, $headers);
        return $this;
    }

    /**
     * Make HTTP request with retry logic
     */
    protected function request(string $method, string $url, array $data = [], array $headers = []): array
    {
        $startTime = microtime(true);
        $lastException = null;

        for ($attempt = 1; $attempt <= $this->retryAttempts; $attempt++) {
            try {
                $response = Http::timeout($this->timeout)
                    ->withHeaders($headers)
                    ->withOptions(['verify' => false]) // For development
                    ->{strtolower($method)}($url, $data);

                $responseTime = (int) ((microtime(true) - $startTime) * 1000);

                // Log successful request
                $this->logRequest($method, $url, $headers, $data, $response, $responseTime);

                if ($response->successful()) {
                    return [
                        'success' => true,
                        'status' => $response->status(),
                        'data' => $response->json(),
                        'response_time' => $responseTime
                    ];
                }

                // Non-successful status code
                return [
                    'success' => false,
                    'status' => $response->status(),
                    'error' => "HTTP {$response->status()}: " . $response->body(),
                    'response_time' => $responseTime
                ];

            } catch (\Exception $e) {
                $lastException = $e;
                Log::warning("API request attempt {$attempt} failed: {$e->getMessage()}");

                if ($attempt < $this->retryAttempts) {
                    sleep(1); // Wait 1 second before retry
                }
            }
        }

        // All attempts failed
        $responseTime = (int) ((microtime(true) - $startTime) * 1000);
        $this->logFailedRequest($method, $url, $headers, $data, $lastException, $responseTime);

        return [
            'success' => false,
            'status' => 0,
            'error' => $lastException ? $lastException->getMessage() : 'Request failed',
            'response_time' => $responseTime
        ];
    }

    /**
     * Log successful request
     */
    protected function logRequest(string $method, string $url, array $headers, array $data, $response, int $responseTime): void
    {
        $logPath = storage_path('app/content/api-registry/api-logs.json');
        $logs = [];

        if (file_exists($logPath)) {
            $logs = json_decode(file_get_contents($logPath), true) ?? [];
        }

        $logs[] = [
            'timestamp' => now()->toIso8601String(),
            'method' => $method,
            'url' => $url,
            'request_headers' => $this->sanitizeHeaders($headers),
            'request_body' => $data,
            'response_status' => $response->status(),
            'response_time_ms' => $responseTime,
            'success' => true
        ];

        // Keep only last 100 logs
        if (count($logs) > 100) {
            $logs = array_slice($logs, -100);
        }

        file_put_contents($logPath, json_encode($logs, JSON_PRETTY_PRINT));
    }

    /**
     * Log failed request
     */
    protected function logFailedRequest(string $method, string $url, array $headers, array $data, ?\Exception $exception, int $responseTime): void
    {
        $logPath = storage_path('app/content/api-registry/api-logs.json');
        $logs = [];

        if (file_exists($logPath)) {
            $logs = json_decode(file_get_contents($logPath), true) ?? [];
        }

        $logs[] = [
            'timestamp' => now()->toIso8601String(),
            'method' => $method,
            'url' => $url,
            'request_headers' => $this->sanitizeHeaders($headers),
            'request_body' => $data,
            'response_status' => 0,
            'response_time_ms' => $responseTime,
            'error' => $exception ? $exception->getMessage() : 'Unknown error',
            'success' => false
        ];

        // Keep only last 100 logs
        if (count($logs) > 100) {
            $logs = array_slice($logs, -100);
        }

        file_put_contents($logPath, json_encode($logs, JSON_PRETTY_PRINT));
    }

    /**
     * Sanitize headers (remove sensitive data from logs)
     */
    protected function sanitizeHeaders(array $headers): array
    {
        $sanitized = $headers;
        $sensitiveKeys = ['Authorization', 'X-API-Key', 'Api-Key', 'Token'];

        foreach ($sensitiveKeys as $key) {
            if (isset($sanitized[$key])) {
                $sanitized[$key] = '***REDACTED***';
            }
        }

        return $sanitized;
    }

    /**
     * Validate API response structure
     */
    public function validateResponse(array $response, array $requiredKeys = []): bool
    {
        if (!$response['success']) {
            return false;
        }

        $data = $response['data'] ?? [];

        foreach ($requiredKeys as $key) {
            if (!isset($data[$key])) {
                return false;
            }
        }

        return true;
    }
}
