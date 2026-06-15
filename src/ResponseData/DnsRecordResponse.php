<?php

declare(strict_types=1);

namespace Sashalenz\CloudflareApi\ResponseData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

/**
 * DNS Record response from Cloudflare API.
 */
class DnsRecordResponse extends Data
{
    public function __construct(
        public string $id,
        public string $type,
        public string $name,
        public string $content,
        public Optional|bool|null $proxiable = null,
        public Optional|bool|null $proxied = null,
        public Optional|int|null $ttl = null,
        public Optional|bool|null $locked = null,
        public Optional|string|null $zone_id = null,
        public Optional|string|null $zone_name = null,
        public Optional|string|null $created_on = null,
        public Optional|string|null $modified_on = null,
        public Optional|array|null $data = null,
        public Optional|array|null $meta = null,
        public Optional|string|null $comment = null,
        public Optional|array|null $tags = null,
        public Optional|int|null $priority = null,
    ) {}
}
