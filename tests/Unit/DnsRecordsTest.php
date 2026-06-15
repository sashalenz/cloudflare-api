<?php

declare(strict_types=1);

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Sashalenz\CloudflareApi\CloudflareApi;
use Sashalenz\CloudflareApi\Exceptions\CloudflareApiException;
use Sashalenz\CloudflareApi\ResponseData\DnsRecordResponse;

const ZONE = 'zone-test-id';

function cfRecord(array $overrides = []): array
{
    return array_merge([
        'id' => 'rec-1',
        'type' => 'TXT',
        'name' => '_acme-challenge.edge-1.a20.pro',
        'content' => 'token-value',
        'ttl' => 60,
    ], $overrides);
}

it('lists DNS records filtered by name and type', function (): void {
    Http::fake([
        '*/zones/'.ZONE.'/dns_records*' => Http::response([
            'success' => true,
            'result' => [cfRecord(), cfRecord(['id' => 'rec-2', 'content' => 'other'])],
            'result_info' => ['count' => 2],
            'errors' => [],
            'messages' => [],
        ]),
    ]);

    $response = CloudflareApi::dnsRecords()->list(ZONE, [
        'name' => '_acme-challenge.edge-1.a20.pro',
        'type' => 'TXT',
    ]);

    expect($response->success)->toBeTrue()
        ->and($response->result)->toHaveCount(2)
        ->and($response->result->first())->toBeInstanceOf(DnsRecordResponse::class)
        ->and($response->result->first()->content)->toBe('token-value');

    Http::assertSent(fn (Request $req): bool => $req->method() === 'GET'
        && str_contains($req->url(), '/zones/'.ZONE.'/dns_records')
        && str_contains($req->url(), 'type=TXT'));
});

it('creates a TXT record', function (): void {
    Http::fake([
        '*/zones/'.ZONE.'/dns_records' => Http::response([
            'success' => true,
            'result' => cfRecord(),
            'errors' => [],
        ]),
    ]);

    $record = CloudflareApi::dnsRecords()->create(ZONE, [
        'type' => 'TXT',
        'name' => '_acme-challenge.edge-1.a20.pro',
        'content' => 'token-value',
        'ttl' => 60,
    ]);

    expect($record)->toBeInstanceOf(DnsRecordResponse::class)
        ->and($record->id)->toBe('rec-1')
        ->and($record->type)->toBe('TXT');

    Http::assertSent(fn (Request $req): bool => $req->method() === 'POST'
        && str_ends_with($req->url(), '/zones/'.ZONE.'/dns_records')
        && $req['type'] === 'TXT'
        && $req['name'] === '_acme-challenge.edge-1.a20.pro'
        && $req['content'] === 'token-value');
});

it('deletes a record by id', function (): void {
    Http::fake([
        '*/zones/'.ZONE.'/dns_records/rec-1' => Http::response([
            'success' => true,
            'result' => ['id' => 'rec-1'],
        ]),
    ]);

    CloudflareApi::dnsRecords()->delete(ZONE, 'rec-1');

    Http::assertSent(fn (Request $req): bool => $req->method() === 'DELETE'
        && str_ends_with($req->url(), '/zones/'.ZONE.'/dns_records/rec-1'));
});

it('authenticates with the configured api token as a bearer header', function (): void {
    Http::fake(['*' => Http::response(['success' => true, 'result' => []])]);

    CloudflareApi::dnsRecords()->list(ZONE, ['type' => 'TXT']);

    Http::assertSent(fn (Request $req): bool => $req->hasHeader('Authorization', 'Bearer test-cf-token'));
});

it('throws CloudflareApiException when the API returns an error payload', function (): void {
    Http::fake([
        '*' => Http::response([
            'success' => false,
            'result' => null,
            'errors' => [['code' => 1003, 'message' => 'Invalid zone identifier']],
        ]),
    ]);

    CloudflareApi::dnsRecords()->list(ZONE, ['type' => 'TXT']);
})->throws(CloudflareApiException::class, 'Invalid zone identifier');
