<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Tests\Unit;

use GuzzleHttp\Psr7\HttpFactory;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface as Psr18Client;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Tigusigalpa\Glassnode\Exceptions\ApiException;
use Tigusigalpa\Glassnode\Exceptions\BadRequestException;
use Tigusigalpa\Glassnode\Exceptions\ConfigurationException;
use Tigusigalpa\Glassnode\Exceptions\NotFoundException;
use Tigusigalpa\Glassnode\Exceptions\RateLimitException;
use Tigusigalpa\Glassnode\Exceptions\TransportException;
use Tigusigalpa\Glassnode\Exceptions\UnauthorizedException;
use Tigusigalpa\Glassnode\GlassnodeClient;
use Tigusigalpa\Glassnode\GlassnodeConfig;
use Tigusigalpa\Glassnode\Transport\CurlTransport;
use Tigusigalpa\Glassnode\Transport\HttpResponse;

/**
 * Unit tests for GlassnodeClient using a mockable transport.
 */
class GlassnodeClientTest extends TestCase
{
    /**
     * Create a client with a mock transport that returns the given response(s).
     */
    private function createClient(array $responses, GlassnodeConfig $config = null): GlassnodeClient
    {
        $config ??= new GlassnodeConfig(
            apiKey: 'test-api-key',
            baseUrl: 'https://api.glassnode.com',
            timeout: 5.0,
            retryAttempts: 0,
        );

        // Use reflection to inject a mock transport
        $client = new GlassnodeClient($config);

        $mockTransport = new class($responses) extends CurlTransport {
            private array $responses;
            private int $index = 0;
            private array $capturedUrls = [];
            private array $capturedHeaders = [];

            public function __construct(array $responses)
            {
                $this->responses = $responses;
            }

            public function get(string $url, array $headers, float $timeout): HttpResponse
            {
                $this->capturedUrls[] = $url;
                $this->capturedHeaders[] = $headers;

                $response = $this->responses[min($this->index, count($this->responses) - 1)];
                $this->index++;

                return $response;
            }

            public function getCapturedUrls(): array
            {
                return $this->capturedUrls;
            }

            public function getCapturedHeaders(): array
            {
                return $this->capturedHeaders;
            }
        };

        $reflection = new \ReflectionClass($client);
        $property = $reflection->getProperty('curlTransport');
        $property->setAccessible(true);
        $property->setValue($client, $mockTransport);

        // Store mock for assertions
        $property2 = $reflection->getProperty('resources');
        $property2->setAccessible(true);
        $property2->setValue($client, array_merge(
            $property2->getValue($client),
            ['__mockTransport' => $mockTransport]
        ));

        return $client;
    }

    public function testConstructorRequiresApiKey(): void
    {
        $this->expectException(ConfigurationException::class);
        new GlassnodeClient(new GlassnodeConfig(apiKey: ''));
    }

    public function testFromEnvWithMissingKey(): void
    {
        // Ensure env var is not set
        putenv('GLASSNODE_API_KEY=');
        $this->expectException(ConfigurationException::class);
        GlassnodeClient::fromEnv();
    }

    public function testFromArray(): void
    {
        $client = GlassnodeClient::fromArray([
            'api_key' => 'test-key',
            'base_url' => 'https://custom.example.com',
            'timeout' => 10.0,
        ]);
        $this->assertSame('test-key', $client->getConfig()->apiKey);
        $this->assertSame('https://custom.example.com', $client->getConfig()->baseUrl);
    }

    public function testGetSuccess(): void
    {
        $response = new HttpResponse(
            statusCode: 200,
            body: '[{"t":1726790400,"v":45000.5}]',
            headers: ['x-rate-limit-limit' => '600', 'x-rate-limit-remaining' => '599'],
        );

        $client = $this->createClient([$response]);
        $result = $client->get('/v1/metrics/market/price_usd_close', ['a' => 'BTC']);

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertSame(45000.5, $result[0]['v']);
    }

    public function testGetUnauthorized(): void
    {
        $response = new HttpResponse(
            statusCode: 401,
            body: '{"message":"invalid api key"}',
        );

        $client = $this->createClient([$response]);

        $this->expectException(UnauthorizedException::class);
        $client->get('/v1/metrics/indicators/sopr', ['a' => 'BTC']);
    }

    public function testGetNotFound(): void
    {
        $response = new HttpResponse(
            statusCode: 404,
            body: '{"message":"not found"}',
        );

        $client = $this->createClient([$response]);

        $this->expectException(NotFoundException::class);
        $client->get('/v1/metrics/indicators/sopr', ['a' => 'BTC']);
    }

    public function testGetBadRequest(): void
    {
        $response = new HttpResponse(
            statusCode: 400,
            body: '{"message":"invalid parameters"}',
        );

        $client = $this->createClient([$response]);

        $this->expectException(BadRequestException::class);
        $client->get('/v1/metrics/indicators/sopr', ['a' => 'BTC']);
    }

    public function testApiErrorWithNonObjectJsonBodyIsWrapped(): void
    {
        $response = new HttpResponse(statusCode: 500, body: '"upstream error"');
        $client = $this->createClient([$response]);

        try {
            $client->get('/v1/metrics/indicators/sopr', ['a' => 'BTC']);
            $this->fail('Expected an API exception.');
        } catch (ApiException $exception) {
            $this->assertSame(500, $exception->statusCode);
            $this->assertSame([], $exception->responseBody);
        }
    }

    public function testGetRateLimitedNoRetry(): void
    {
        $response = new HttpResponse(
            statusCode: 429,
            body: '{"message":"rate limited"}',
            headers: ['x-rate-limit-reset' => '60'],
        );

        $client = $this->createClient([$response]);

        $this->expectException(RateLimitException::class);
        $client->get('/v1/metrics/indicators/sopr', ['a' => 'BTC']);
    }

    public function testGetRateLimitedWithRetrySuccess(): void
    {
        $rateLimitResponse = new HttpResponse(
            statusCode: 429,
            body: '{"message":"rate limited"}',
            headers: ['x-rate-limit-reset' => '0'],
        );

        $successResponse = new HttpResponse(
            statusCode: 200,
            body: '[{"t":1726790400,"v":1.05}]',
        );

        $config = new GlassnodeConfig(
            apiKey: 'test-api-key',
            retryAttempts: 3,
            retryDelay: 0.001,
        );

        $client = $this->createClient([$rateLimitResponse, $successResponse], $config);
        $result = $client->get('/v1/metrics/indicators/sopr', ['a' => 'BTC']);

        $this->assertIsArray($result);
        $this->assertSame(1.05, $result[0]['v']);
    }

    public function testGetRateLimitedRetryExhausted(): void
    {
        $rateLimitResponse = new HttpResponse(
            statusCode: 429,
            body: '{"message":"rate limited"}',
            headers: ['x-rate-limit-reset' => '0'],
        );

        $config = new GlassnodeConfig(
            apiKey: 'test-api-key',
            retryAttempts: 2,
            retryDelay: 0.001,
        );

        $client = $this->createClient(
            [$rateLimitResponse, $rateLimitResponse, $rateLimitResponse],
            $config
        );

        $this->expectException(RateLimitException::class);
        $client->get('/v1/metrics/indicators/sopr', ['a' => 'BTC']);
    }

    public function testHeaderAuthentication(): void
    {
        $response = new HttpResponse(statusCode: 200, body: '[]');
        $client = $this->createClient([$response]);

        $client->get('/v1/metrics/indicators/sopr', ['a' => 'BTC']);

        // Verify the URL doesn't contain api_key as a query parameter
        $reflection = new \ReflectionClass($client);
        $property = $reflection->getProperty('resources');
        $property->setAccessible(true);
        $resources = $property->getValue($client);
        $mock = $resources['__mockTransport'];

        $urls = $mock->getCapturedUrls();
        $this->assertStringNotContainsString('api_key=', $urls[0]);

        $headers = $mock->getCapturedHeaders();
        $this->assertSame('test-api-key', $headers[0]['X-Api-Key']);
    }

    public function testQueryAuthentication(): void
    {
        $config = new GlassnodeConfig(
            apiKey: 'test-api-key',
            authMode: GlassnodeConfig::AUTH_MODE_QUERY,
        );

        $response = new HttpResponse(statusCode: 200, body: '[]');
        $client = $this->createClient([$response], $config);

        $client->get('/v1/metrics/indicators/sopr', ['a' => 'BTC']);

        $reflection = new \ReflectionClass($client);
        $property = $reflection->getProperty('resources');
        $property->setAccessible(true);
        $resources = $property->getValue($client);
        $mock = $resources['__mockTransport'];

        $urls = $mock->getCapturedUrls();
        $this->assertStringContainsString('api_key=test-api-key', $urls[0]);

        $headers = $mock->getCapturedHeaders();
        $this->assertArrayNotHasKey('X-Api-Key', $headers[0]);
    }

    public function testResourceAccess(): void
    {
        $client = $this->createClient([new HttpResponse(200, '[]')]);

        $this->assertInstanceOf(
            \Tigusigalpa\Glassnode\Resources\MetadataResource::class,
            $client->metadata
        );
        $this->assertInstanceOf(
            \Tigusigalpa\Glassnode\Resources\MarketResource::class,
            $client->market
        );
        $this->assertInstanceOf(
            \Tigusigalpa\Glassnode\Resources\IndicatorsResource::class,
            $client->indicators
        );
    }

    public function testUnknownResourceThrowsException(): void
    {
        $client = $this->createClient([new HttpResponse(200, '[]')]);

        $this->expectException(ConfigurationException::class);
        $client->resource('nonexistent');
    }

    public function testMalformedJsonReturnsRawString(): void
    {
        $response = new HttpResponse(
            statusCode: 200,
            body: '{invalid json',
        );

        $client = $this->createClient([$response]);
        $result = $client->get('/v1/metrics/indicators/sopr', ['a' => 'BTC']);

        $this->assertSame('{invalid json', $result);
    }

    public function testObjectTimeSeriesResponse(): void
    {
        $response = new HttpResponse(
            statusCode: 200,
            body: '[{"t":1726790400,"o":{"high":100,"low":90}}]',
        );

        $client = $this->createClient([$response]);
        $result = $client->get('/v1/metrics/market/price_usd_ohlc', ['a' => 'BTC']);

        $this->assertIsArray($result);
        $this->assertSame(100, $result[0]['o']['high']);
        $this->assertSame(90, $result[0]['o']['low']);
    }

    public function testBulkResponse(): void
    {
        $response = new HttpResponse(
            statusCode: 200,
            body: '{"data":[{"t":1726790400,"bulk":[{"a":"BTC","v":2.1}]}]}',
        );

        $client = $this->createClient([$response]);
        $result = $client->get('/v1/metrics/market/mvrv/bulk', ['a' => ['BTC', 'ETH']]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('data', $result);
        $this->assertCount(1, $result['data']);

        $reflection = new \ReflectionClass($client);
        $property = $reflection->getProperty('resources');
        $property->setAccessible(true);
        $mock = $property->getValue($client)['__mockTransport'];

        $this->assertSame(
            'https://api.glassnode.com/v1/metrics/market/mvrv/bulk?a=BTC&a=ETH',
            $mock->getCapturedUrls()[0],
        );
    }

    public function testPsr18ClientErrorsAreWrappedAsTransportExceptions(): void
    {
        $psrClient = new class implements Psr18Client {
            public function sendRequest(RequestInterface $request): ResponseInterface
            {
                throw new class('connection refused') extends \RuntimeException implements ClientExceptionInterface {
                };
            }
        };

        $client = new GlassnodeClient(
            new GlassnodeConfig(apiKey: 'test-api-key'),
            $psrClient,
            new HttpFactory(),
        );

        try {
            $client->get('/v1/metrics/indicators/sopr', ['a' => 'BTC']);
            $this->fail('Expected a transport exception.');
        } catch (TransportException $exception) {
            $this->assertSame('PSR-18 request failed: connection refused', $exception->getMessage());
            $this->assertInstanceOf(ClientExceptionInterface::class, $exception->getPrevious());
        }
    }

    public function testPsr18ClientAndRequestFactoryMustBeProvidedTogether(): void
    {
        $this->expectException(ConfigurationException::class);

        new GlassnodeClient(
            new GlassnodeConfig(apiKey: 'test-api-key'),
            new class implements Psr18Client {
                public function sendRequest(RequestInterface $request): ResponseInterface
                {
                    throw new \LogicException('not called');
                }
            },
        );
    }

    public function testInvalidAuthenticationModeIsRejected(): void
    {
        $this->expectException(ConfigurationException::class);

        new GlassnodeClient(new GlassnodeConfig(
            apiKey: 'test-api-key',
            authMode: 'invalid',
        ));
    }

    public function testConfigDefaults(): void
    {
        $config = new GlassnodeConfig(apiKey: 'key');
        $this->assertSame('https://api.glassnode.com', $config->baseUrl);
        $this->assertSame(15.0, $config->timeout);
        $this->assertSame(0, $config->retryAttempts);
        $this->assertSame('header', $config->authMode);
        $this->assertSame('glassnode-php/1.0.0', $config->userAgent);
    }

    public function testConfigUserAgentWithAppId(): void
    {
        $config = new GlassnodeConfig(apiKey: 'key', appId: 'my-bot');
        $this->assertSame('glassnode-php/1.0.0 my-bot', $config->getFullUserAgent());
    }

    public function testConfigFromEnv(): void
    {
        putenv('GLASSNODE_API_KEY=env-key');
        putenv('GLASSNODE_BASE_URL=https://custom.api.com');
        $config = GlassnodeConfig::fromEnv();
        $this->assertSame('env-key', $config->apiKey);
        $this->assertSame('https://custom.api.com', $config->baseUrl);
        putenv('GLASSNODE_API_KEY=');
        putenv('GLASSNODE_BASE_URL=');
    }
}
