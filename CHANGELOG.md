# Changelog

All notable changes to `cloudflare-api` will be documented in this file.

## 1.0.0 - 2026-06-15

- Initial release.
- `CloudflareApi::dnsRecords()` — list / details / create / update / delete DNS records via the Cloudflare v4 API.
- `spatie/laravel-data` request/response DTOs (`DnsRecordData`, `DnsRecordResponse`, `DnsRecordListResponse`).
- Bearer-token auth from `config('cloudflare-api.api_token')`; configurable timeout + retry.
