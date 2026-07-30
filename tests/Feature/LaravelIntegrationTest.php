<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Tests\Feature;

use Tigusigalpa\Glassnode\GlassnodeClient;
use Tigusigalpa\Glassnode\Laravel\Facades\Glassnode;
use Tigusigalpa\Glassnode\Tests\TestCase;

/**
 * Feature tests for Laravel integration.
 */
class LaravelIntegrationTest extends TestCase
{
    public function testConfigIsMerged(): void
    {
        $this->assertSame('test-api-key', config('glassnode.api_key'));
        $this->assertSame('https://api.glassnode.com', config('glassnode.base_url'));
    }

    public function testClientIsRegisteredAsSingleton(): void
    {
        $client1 = app(GlassnodeClient::class);
        $client2 = app(GlassnodeClient::class);

        $this->assertInstanceOf(GlassnodeClient::class, $client1);
        $this->assertSame($client1, $client2);
    }

    public function testFacadeResolvesClient(): void
    {
        $this->assertInstanceOf(
            \Tigusigalpa\Glassnode\Resources\MetadataResource::class,
            Glassnode::metadata()
        );
        $this->assertInstanceOf(
            \Tigusigalpa\Glassnode\Resources\MarketResource::class,
            Glassnode::market()
        );
    }

    public function testAliasIsRegistered(): void
    {
        $this->assertInstanceOf(GlassnodeClient::class, app('glassnode'));
    }
}
