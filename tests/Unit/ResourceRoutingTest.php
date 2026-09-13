<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Tigusigalpa\Glassnode\GlassnodeClient;
use Tigusigalpa\Glassnode\GlassnodeConfig;
use Tigusigalpa\Glassnode\Transport\HttpResponse;

/**
 * Tests for resource category routing — verifies that each resource
 * method calls the correct API path.
 */
class ResourceRoutingTest extends TestCase
{
    private function createClientWithCapture(array $responses, GlassnodeConfig $config = null): array
    {
        $config ??= new GlassnodeConfig(apiKey: 'test-key', baseUrl: 'https://api.glassnode.com');

        $client = new GlassnodeClient($config);

        $mockTransport = new class($responses) extends \Tigusigalpa\Glassnode\Transport\CurlTransport {
            private array $responses;
            private int $index = 0;
            private array $capturedUrls = [];

            public function __construct(array $responses)
            {
                $this->responses = $responses;
            }

            public function get(string $url, array $headers, float $timeout): HttpResponse
            {
                $this->capturedUrls[] = $url;
                $response = $this->responses[min($this->index, count($this->responses) - 1)];
                $this->index++;
                return $response;
            }

            public function getCapturedUrls(): array
            {
                return $this->capturedUrls;
            }
        };

        $reflection = new \ReflectionClass($client);
        $property = $reflection->getProperty('curlTransport');
        $property->setAccessible(true);
        $property->setValue($client, $mockTransport);

        return [$client, $mockTransport];
    }

    public function testAddressesActiveCountPath(): void
    {
        [$client, $mock] = $this->createClientWithCapture([
            new HttpResponse(200, '[{"t":1,"v":100}]'),
        ]);

        $client->addresses->activeCount(['a' => 'BTC']);
        $urls = $mock->getCapturedUrls();
        $this->assertStringContainsString('/v1/metrics/addresses/active_count', $urls[0]);
    }

    public function testCorrectedMarketRoutes(): void
    {
        [$client, $mock] = $this->createClientWithCapture([
            new HttpResponse(200, '[{"t":1,"v":45000}]'),
            new HttpResponse(200, '[{"t":1,"o":{}}]'),
            new HttpResponse(200, '[{"t":1,"v":45000}]'),
            new HttpResponse(200, '[{"t":1,"v":22000}]'),
            new HttpResponse(200, '[{"t":1,"v":22000}]'),
        ]);

        $client->market->price(['a' => 'BTC']);
        $client->market->priceOHLC(['a' => 'BTC']);
        $client->market->marketCap(['a' => 'BTC']);
        $client->market->realizedCap(['a' => 'BTC']);
        $client->market->realizedPrice(['a' => 'BTC']);
        $urls = $mock->getCapturedUrls();

        $this->assertSame([
            'https://api.glassnode.com/v1/metrics/market/price_usd_close?a=BTC',
            'https://api.glassnode.com/v1/metrics/market/price_usd_ohlc?a=BTC',
            'https://api.glassnode.com/v1/metrics/market/marketcap_usd?a=BTC',
            'https://api.glassnode.com/v1/metrics/market/marketcap_realized_usd?a=BTC',
            'https://api.glassnode.com/v1/metrics/market/price_realized_usd?a=BTC',
        ], $urls);
    }

    public function testCorrectedMacroRoutes(): void
    {
        [$client, $mock] = $this->createClientWithCapture([
            new HttpResponse(200, '[{"t":1,"v":5.25}]'),
            new HttpResponse(200, '[{"t":1,"v":1}]'),
            new HttpResponse(200, '[{"t":1,"v":1}]'),
            new HttpResponse(200, '[{"t":1,"v":1}]'),
            new HttpResponse(200, '[{"t":1,"v":1}]'),
            new HttpResponse(200, '[{"t":1,"v":1}]'),
        ]);

        $client->macro->usInterestRate();
        $client->macro->usCentralBankBalanceSheet();
        $client->macro->usGDP();
        $client->macro->usCoreInflationRate();
        $client->macro->usMoneySupplyM2();
        $client->macro->euroAreaInterestRate();
        $urls = $mock->getCapturedUrls();

        $this->assertSame([
            'https://api.glassnode.com/v1/metrics/macro/us_interest_rate',
            'https://api.glassnode.com/v1/metrics/macro/us_central_bank_balance_sheet',
            'https://api.glassnode.com/v1/metrics/macro/us_gdp',
            'https://api.glassnode.com/v1/metrics/macro/us_core_inflation_rate',
            'https://api.glassnode.com/v1/metrics/macro/us_money_supply_m2',
            'https://api.glassnode.com/v1/metrics/macro/euro_interest_rate',
        ], $urls);
    }

    public function testIndicatorsSoprPath(): void
    {
        [$client, $mock] = $this->createClientWithCapture([
            new HttpResponse(200, '[{"t":1,"v":1.05}]'),
        ]);

        $client->indicators->sopr(['a' => 'BTC']);
        $urls = $mock->getCapturedUrls();
        $this->assertStringContainsString('/v1/metrics/indicators/sopr', $urls[0]);
    }

    public function testMetadataAssetsPath(): void
    {
        [$client, $mock] = $this->createClientWithCapture([
            new HttpResponse(200, '{"data":[]}'),
        ]);

        $client->metadata->assets();
        $urls = $mock->getCapturedUrls();
        $this->assertStringContainsString('/v1/metadata/assets', $urls[0]);
    }

    public function testMetadataMetricsPath(): void
    {
        [$client, $mock] = $this->createClientWithCapture([
            new HttpResponse(200, '["/indicators/sopr"]'),
        ]);

        $client->metadata->metrics();
        $urls = $mock->getCapturedUrls();
        $this->assertStringContainsString('/v1/metadata/metrics', $urls[0]);
    }

    public function testMetadataMetricPath(): void
    {
        [$client, $mock] = $this->createClientWithCapture([
            new HttpResponse(200, '{"path":"/indicators/sopr"}'),
        ]);

        $client->metadata->metric('/indicators/sopr');
        $urls = $mock->getCapturedUrls();
        $this->assertStringContainsString('/v1/metadata/metric', $urls[0]);
        $this->assertStringContainsString('path=%2Findicators%2Fsopr', $urls[0]);
    }

    public function testUserApiUsagePath(): void
    {
        [$client, $mock] = $this->createClientWithCapture([
            new HttpResponse(200, '{"creditsUsed":42}'),
        ]);

        $client->user->apiUsage();
        $urls = $mock->getCapturedUrls();
        $this->assertStringContainsString('/v1/user/api_usage', $urls[0]);
    }

    public function testPointInTimeGetPath(): void
    {
        [$client, $mock] = $this->createClientWithCapture([
            new HttpResponse(200, '[{"t":1,"v":1.05,"computed_at":2}]'),
        ]);

        $client->pointInTime->get('/indicators/sopr_pit', ['a' => 'BTC']);
        $urls = $mock->getCapturedUrls();
        $this->assertStringContainsString('/v1/metrics/indicators/sopr_pit', $urls[0]);
    }

    public function testAll25ResourcesAccessible(): void
    {
        [$client, $mock] = $this->createClientWithCapture(
            array_fill(0, 25, new HttpResponse(200, '[]'))
        );

        $resources = [
            'addresses', 'bridges', 'blockchain', 'breakdowns', 'defi',
            'derivatives', 'distribution', 'entities', 'eth2', 'fees',
            'global', 'indicators', 'institutions', 'lightning', 'macro',
            'market', 'mempool', 'mining', 'options', 'pointInTime',
            'protocols', 'signals', 'supply', 'transactions', 'treasuries',
        ];

        foreach ($resources as $name) {
            $this->assertNotNull($client->resource($name), "Resource {$name} should be accessible");
        }
    }
}
