<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use Tigusigalpa\Glassnode\Laravel\GlassnodeServiceProvider;

/**
 * Base test case for Laravel-integrated (Feature) tests.
 * Uses Orchestra Testbench to bootstrap a minimal Laravel application.
 */
class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [GlassnodeServiceProvider::class];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('glassnode.api_key', 'test-api-key');
        $app['config']->set('glassnode.base_url', 'https://api.glassnode.com');
    }
}
