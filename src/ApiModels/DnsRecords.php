<?php

declare(strict_types=1);

namespace Sashalenz\CloudflareApi\ApiModels;

use Sashalenz\CloudflareApi\Exceptions\CloudflareApiException;
use Sashalenz\CloudflareApi\RequestData\DnsRecordData;
use Sashalenz\CloudflareApi\ResponseData\DnsRecordListResponse;
use Sashalenz\CloudflareApi\ResponseData\DnsRecordResponse;

/**
 * DNS Records API model.
 */
class DnsRecords extends BaseModel
{
    protected string $baseUrl = 'https://api.cloudflare.com/client/v4';

    protected string $httpMethod = 'GET';

    /**
     * List DNS records for a zone.
     *
     * @param  string  $zoneId  Zone ID
     * @param  array  $params  Query parameters (name, type, content, etc.)
     *
     * @throws CloudflareApiException
     */
    public function list(string $zoneId, array $params = []): DnsRecordListResponse
    {
        $this->method = "/zones/{$zoneId}/dns_records";
        $this->params = $params;
        $this->httpMethod = 'GET';

        $response = $this->request();

        return DnsRecordListResponse::from([
            'result' => $response->get('result', []),
            // Cloudflare omits result_info on some responses; the DTO field is
            // non-nullable, so default to [] rather than passing null.
            'result_info' => $response->get('result_info', []),
            'success' => $response->get('success', false),
            'errors' => $response->get('errors', []),
            'messages' => $response->get('messages', []),
        ]);
    }

    /**
     * Get DNS record details.
     *
     * @param  string  $zoneId  Zone ID
     * @param  string  $recordId  DNS Record ID
     *
     * @throws CloudflareApiException
     */
    public function details(string $zoneId, string $recordId): DnsRecordResponse
    {
        $this->method = "/zones/{$zoneId}/dns_records/{$recordId}";
        $this->params = [];
        $this->httpMethod = 'GET';

        $response = $this->request();

        return DnsRecordResponse::from($response->get('result', []));
    }

    /**
     * Create a new DNS record.
     *
     * @param  string  $zoneId  Zone ID
     * @param  DnsRecordData|array  $data  DNS record data
     *
     * @throws CloudflareApiException
     */
    public function create(string $zoneId, DnsRecordData|array $data): DnsRecordResponse
    {
        $this->method = "/zones/{$zoneId}/dns_records";
        $this->httpMethod = 'POST';

        if (is_array($data)) {
            $data = DnsRecordData::from($data);
        }

        $this->params = $data->toArray();
        $response = $this->request();

        return DnsRecordResponse::from($response->get('result', []));
    }

    /**
     * Update an existing DNS record.
     *
     * @param  string  $zoneId  Zone ID
     * @param  string  $recordId  DNS Record ID
     * @param  DnsRecordData|array  $data  DNS record data
     *
     * @throws CloudflareApiException
     */
    public function update(string $zoneId, string $recordId, DnsRecordData|array $data): DnsRecordResponse
    {
        $this->method = "/zones/{$zoneId}/dns_records/{$recordId}";
        $this->httpMethod = 'PATCH';

        if (is_array($data)) {
            $data = DnsRecordData::from($data);
        }

        $this->params = $data->toArray();
        $response = $this->request();

        return DnsRecordResponse::from($response->get('result', []));
    }

    /**
     * Delete a DNS record.
     *
     * @param  string  $zoneId  Zone ID
     * @param  string  $recordId  DNS Record ID
     *
     * @throws CloudflareApiException
     */
    public function delete(string $zoneId, string $recordId): array
    {
        $this->method = "/zones/{$zoneId}/dns_records/{$recordId}";
        $this->params = [];
        $this->httpMethod = 'DELETE';

        $response = $this->request();

        return [
            'id' => $response->get('result.id'),
            'success' => $response->get('success', false),
        ];
    }
}
