# Cloudflare API Package

Laravel package for interacting with Cloudflare API.

## Installation

```bash
composer require sashalenz/cloudflare-api
```

The service provider is auto-discovered.

## Configuration

Add your Cloudflare API token to your `.env` file:

```env
CLOUDFLARE_API_TOKEN=your_api_token_here
```

Publish the config file:

```bash
php artisan vendor:publish --tag=cloudflare-api-config
```

## Usage

### DNS Records

#### List DNS Records

```php
use Sashalenz\CloudflareApi\CloudflareApi;

$records = CloudflareApi::dnsRecords()
    ->list('zone_id');
```

#### Get DNS Record Details

```php
$record = CloudflareApi::dnsRecords()
    ->details('zone_id', 'record_id');
```

#### Create DNS Record

```php
$record = CloudflareApi::dnsRecords()
    ->create('zone_id', [
        'type' => 'A',
        'name' => 'example.com',
        'content' => '192.0.2.1',
        'ttl' => 3600,
    ]);
```

#### Update DNS Record

```php
$record = CloudflareApi::dnsRecords()
    ->update('zone_id', 'record_id', [
        'content' => '192.0.2.2',
    ]);
```

#### Delete DNS Record

```php
CloudflareApi::dnsRecords()
    ->delete('zone_id', 'record_id');
```

## License

MIT




