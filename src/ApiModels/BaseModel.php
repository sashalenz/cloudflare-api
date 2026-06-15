<?php

declare(strict_types=1);

namespace Sashalenz\CloudflareApi\ApiModels;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Sashalenz\CloudflareApi\Exceptions\CloudflareApiException;
use Sashalenz\CloudflareApi\Request;

/**
 * Base model for Cloudflare API models.
 */
abstract class BaseModel
{
    private bool $canBeCached = false;

    private int $cacheSeconds = -1;

    protected string $baseUrl = 'https://api.cloudflare.com/client/v4';

    protected string $method = '';

    protected array $params = [];

    protected array $headers = [];

    protected string $httpMethod = 'GET';

    /**
     * Get request parameters as array.
     *
     * @return array Request parameters
     */
    protected function getParams(): array
    {
        return $this->params;
    }

    /**
     * Enable caching for the request.
     *
     * @param  int  $seconds  Cache duration in seconds (-1 for forever)
     * @return $this
     */
    public function cache(int $seconds = -1): self
    {
        $this->canBeCached = true;
        $this->cacheSeconds = $seconds;

        return $this;
    }

    /**
     * Validate request parameters.
     *
     * @param  array  $rules  Validation rules
     * @return $this
     *
     * @throws CloudflareApiException
     */
    protected function validate(array $rules = []): self
    {
        $validator = Validator::make(
            $this->getParams(),
            $rules
        );

        if ($validator->fails()) {
            throw new CloudflareApiException('Validation exception '.$validator->errors()->first());
        }

        return $this;
    }

    /**
     * Execute the API request.
     *
     * @return Collection Response data
     *
     * @throws CloudflareApiException
     */
    protected function request(): Collection
    {
        $request = new Request(
            baseUrl: $this->baseUrl,
            method: $this->method,
            params: $this->getParams(),
            headers: $this->headers,
            httpMethod: $this->httpMethod,
        );

        if ($this->canBeCached) {
            return $request->cache($this->cacheSeconds);
        }

        return $request->make();
    }
}
