<?php

declare(strict_types=1);

namespace Sashalenz\CloudflareApi\ResponseData;

use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;
use Spatie\LaravelData\Optional;

/**
 * DNS Record list response from Cloudflare API.
 */
class DnsRecordListResponse extends Data
{
    public function __construct(
        #[DataCollectionOf(DnsRecordResponse::class)]
        public Optional|DataCollection $result,
        public Optional|array $result_info,
        public Optional|bool $success,
        public Optional|array $errors,
        public Optional|array $messages,
    ) {}
}
