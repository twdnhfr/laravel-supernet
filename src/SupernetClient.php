<?php

namespace Supernet\Client;

use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\Facades\App;
use Throwable;

class SupernetClient
{
    public function __construct(
        protected HttpFactory $http,
        protected string $apiKey,
        protected string $apiUrl,
        protected array $environments,
        protected bool $reportQuietly,
        protected array $redactedFields = ['password', 'password_confirmation', '_token'],
        protected array $redactedHeaders = ['authorization', 'cookie', 'x-api-key', 'x-csrf-token'],
    ) {}

    public function captureException(Throwable $exception): void
    {
        if (! $this->shouldReport()) {
            return;
        }

        $payload = $this->buildPayload($exception);

        try {
            $this->http
                ->withHeaders([
                    'X-API-Key' => $this->apiKey,
                    'Accept' => 'application/json',
                ])
                ->timeout(5)
                ->post($this->apiUrl, $payload);
        } catch (Throwable $e) {
            if (! $this->reportQuietly) {
                throw $e;
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildPayload(Throwable $exception): array
    {
        $request = request();

        return [
            'exception_class' => get_class($exception),
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'stack_trace' => $exception->getTraceAsString(),
            'request_url' => $request?->fullUrl(),
            'request_method' => $request?->method(),
            'request_body' => $request ? json_encode($this->sanitizeBody($request->all())) : null,
            'request_headers' => $request ? json_encode($this->sanitizeHeaders($request->headers->all())) : null,
            'php_version' => PHP_VERSION,
            'laravel_version' => App::version(),
            'environment' => App::environment(),
            'severity' => 'error',
            'happened_at' => now()->toIso8601String(),
        ];
    }

    protected function shouldReport(): bool
    {
        if (empty($this->apiKey)) {
            return false;
        }

        if ($this->environments === ['*']) {
            return true;
        }

        return in_array(App::environment(), $this->environments);
    }

    /**
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>
     */
    protected function sanitizeBody(array $body): array
    {
        foreach ($this->redactedFields as $field) {
            if (array_key_exists($field, $body)) {
                $body[$field] = '[REDACTED]';
            }
        }

        return $body;
    }

    /**
     * @param  array<string, array<string>>  $headers
     * @return array<string, string>
     */
    protected function sanitizeHeaders(array $headers): array
    {
        $sanitized = [];
        foreach ($headers as $key => $values) {
            if (in_array(strtolower($key), $this->redactedHeaders)) {
                $sanitized[$key] = '[REDACTED]';
            } else {
                $sanitized[$key] = implode(', ', $values);
            }
        }

        return $sanitized;
    }
}
