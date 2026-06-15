<?php

declare(strict_types=1);

namespace Sashalenz\CloudflareApi;

use Sashalenz\CloudflareApi\ApiModels\DnsRecords;

/**
 * Main entry point for Cloudflare API.
 */
class CloudflareApi
{
    /**
     * Get a DNS Records API instance.
     */
    public static function dnsRecords(): DnsRecords
    {
        return new DnsRecords;
    }
}
