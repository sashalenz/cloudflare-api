<?php

declare(strict_types=1);

namespace Sashalenz\CloudflareApi;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

/**
 * Service provider for Cloudflare API package.
 */
class CloudflareApiServiceProvider extends PackageServiceProvider
{
    /**
     * Configure the package.
     */
    public function configurePackage(Package $package): void
    {
        $package
            ->name('cloudflare-api')
            ->hasConfigFile();
    }
}
