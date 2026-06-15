<?php

declare(strict_types=1);

namespace Sashalenz\CloudflareApi\RequestData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

/**
 * DNS Record data for create/update operations.
 */
class DnsRecordData extends Data
{
    public function __construct(
        public string $type,
        public string $name,
        public Optional|string $content,
        public Optional|int $ttl,
        public Optional|bool $proxied,
        public Optional|int $priority,
        public Optional|array $data,
        public Optional|string $comment,
        public Optional|array $tags,
    ) {}
}
