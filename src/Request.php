<?php

declare(strict_types=1);

namespace Sashalenz\CloudflareApi;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Sashalenz\CloudflareApi\Exceptions\CloudflareApiException;

/**
 * HTTP request handler for Cloudflare API.
 */
final readonly class Request
{
    /**
     * Make HTTP request to Cloudflare API.
     *
     * @param  string  $baseUrl  Base URL for the request
     * @param  string  $method  HTTP method path
     * @param  array  $params  Request parameters
     * @param  array  $headers  Additional headers
     * @param  string  $httpMethod  HTTP method (GET, POST, PUT, PATCH, DELETE)
     */
    public function __construct(
        private string $baseUrl,
        private string $method,
        private array $params,
        private array $headers,
        private string $httpMethod = 'GET',
    ) {}

    /**
     * Execute the request.
     *
     * @return Collection Response data
     *
     * @throws CloudflareApiException
     */
    public function make(): Collection
    {
        try {
            $timeout = config('cloudflare-api.timeout', 10);
            $retryTimes = config('cloudflare-api.retry_times', 3);
            $retrySleep = config('cloudflare-api.retry_sleep', 100);

            $response = Http::timeout($timeout)
                ->retry($retryTimes, $retrySleep)
                ->baseUrl($this->baseUrl)
                ->withHeaders($this->getAuthHeaders($this->headers));

            $response = match (strtoupper($this->httpMethod)) {
                'POST' => $response->asJson()->post($this->method, $this->params),
                'PUT' => $response->asJson()->put($this->method, $this->params),
                'PATCH' => $response->asJson()->patch($this->method, $this->params),
                'DELETE' => $response->delete($this->method, $this->params),
                default => $response->get($this->method, $this->params),
            };

            $collection = $response->throw()->collect();

            // Cloudflare API returns data in 'result' field, errors in 'errors' field
            if ($collection->has('errors')) {
                $errors = $collection->get('errors');
                if (is_array($errors) && ! empty($errors)) {
                    $error = $errors[0];
                    throw new CloudflareApiException(
                        $error['message'] ?? 'API Error',
                        $error['code'] ?? 0
                    );
                }
            }

            return $collection;
        } catch (RequestException $e) {
            throw new CloudflareApiException('API Exception: '.$e->getMessage(), $e->getCode());
        }
    }

    /**
     * Execute the request with caching.
     *
     * @param  int  $seconds  Cache duration in seconds (-1 for forever)
     * @return Collection Response data
     */
    public function cache(int $seconds = -1): Collection
    {
        if ($seconds === -1) {
            return Cache::rememberForever($this->getCacheKey(), fn () => $this->make());
        }

        return Cache::remember($this->getCacheKey(), $seconds, fn () => $this->make());
    }

    /**
     * Get authorization headers.
     *
     * @param  array  $additionalHeaders  Additional headers to merge
     * @return array Headers with authorization
     */
    private function getAuthHeaders(array $additionalHeaders): array
    {
        $apiToken = config('cloudflare-api.api_token');

        if (empty($apiToken)) {
            throw new CloudflareApiException('Cloudflare API token is not configured');
        }

        return array_merge(
            [
                'Authorization' => 'Bearer '.$apiToken,
                'Content-Type' => 'application/json',
            ],
            $additionalHeaders
        );
    }

    /**
     * Generate cache key for the request.
     *
     * @return string Cache key
     */
    private function getCacheKey(): string
    {
        return collect([
            'cloudflare-api',
            $this->method,
            base64_encode(serialize($this->params)),
        ])
            ->implode('_');
    }
}
