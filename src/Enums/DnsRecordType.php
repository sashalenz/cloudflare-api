<?php

declare(strict_types=1);

namespace Sashalenz\CloudflareApi\Enums;

/**
 * DNS Record types supported by Cloudflare.
 */
enum DnsRecordType: string
{
    case A = 'A';
    case AAAA = 'AAAA';
    case CNAME = 'CNAME';
    case MX = 'MX';
    case TXT = 'TXT';
    case NS = 'NS';
    case SRV = 'SRV';
    case SOA = 'SOA';
    case CAA = 'CAA';
    case PTR = 'PTR';
    case LOC = 'LOC';
    case SSHFP = 'SSHFP';
    case SVCB = 'SVCB';
    case HTTPS = 'HTTPS';
    case URI = 'URI';
    case CERT = 'CERT';
    case DNSKEY = 'DNSKEY';
    case DS = 'DS';
    case NAPTR = 'NAPTR';
    case SMIMEA = 'SMIMEA';
    case TLSA = 'TLSA';
}
