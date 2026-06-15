<?php

declare(strict_types=1);

namespace Sashalenz\CloudflareApi\Tests;

use Illuminate\Support\Facades\Cache;
use Orchestra\Testbench\TestCase as Orchestra;
use Sashalenz\CloudflareApi\CloudflareApiServiceProvider;
use Spatie\LaravelData\LaravelDataServiceProvider;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        // Requests can be cached; start each test cold for deterministic counts.
        Cache::flush();
    }

    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
            CloudflareApiServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        config()->set('cloudflare-api.api_token', 'test-cf-token');
        config()->set('cloudflare-api.retry_times', 1);
        config()->set('cloudflare-api.retry_sleep', 0);
    }
}
