<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode;

use Psr\Http\Client\ClientInterface as Psr18Client;
use Psr\Http\Client\ClientExceptionInterface as Psr18ClientException;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Tigusigalpa\Glassnode\Exceptions\ApiException;
use Tigusigalpa\Glassnode\Exceptions\BadRequestException;
use Tigusigalpa\Glassnode\Exceptions\ConfigurationException;
use Tigusigalpa\Glassnode\Exceptions\NotFoundException;
use Tigusigalpa\Glassnode\Exceptions\RateLimitException;
use Tigusigalpa\Glassnode\Exceptions\TransportException;
use Tigusigalpa\Glassnode\Exceptions\UnauthorizedException;
use Tigusigalpa\Glassnode\Resources\AddressesResource;
use Tigusigalpa\Glassnode\Resources\BridgesResource;
use Tigusigalpa\Glassnode\Resources\BlockchainResource;
use Tigusigalpa\Glassnode\Resources\BreakdownsResource;
use Tigusigalpa\Glassnode\Resources\DeFiResource;
use Tigusigalpa\Glassnode\Resources\DerivativesResource;
use Tigusigalpa\Glassnode\Resources\DistributionResource;
use Tigusigalpa\Glassnode\Resources\EntitiesResource;
use Tigusigalpa\Glassnode\Resources\ETH2Resource;
use Tigusigalpa\Glassnode\Resources\FeesResource;
use Tigusigalpa\Glassnode\Resources\GlobalResource;
use Tigusigalpa\Glassnode\Resources\IndicatorsResource;
use Tigusigalpa\Glassnode\Resources\InstitutionsResource;
use Tigusigalpa\Glassnode\Resources\LightningResource;
use Tigusigalpa\Glassnode\Resources\MacroResource;
use Tigusigalpa\Glassnode\Resources\MarketResource;
use Tigusigalpa\Glassnode\Resources\MempoolResource;
use Tigusigalpa\Glassnode\Resources\MiningResource;
use Tigusigalpa\Glassnode\Resources\MetadataResource;
use Tigusigalpa\Glassnode\Resources\OptionsResource;
use Tigusigalpa\Glassnode\Resources\PointInTimeResource;
use Tigusigalpa\Glassnode\Resources\ProtocolsResource;
use Tigusigalpa\Glassnode\Resources\SignalsResource;
use Tigusigalpa\Glassnode\Resources\SupplyResource;
use Tigusigalpa\Glassnode\Resources\TransactionsResource;
use Tigusigalpa\Glassnode\Resources\TreasuriesResource;
use Tigusigalpa\Glassnode\Resources\UserResource;
use Tigusigalpa\Glassnode\Transport\CurlTransport;
use Tigusigalpa\Glassnode\Transport\HttpResponse;

/**
 * Main Glassnode API client.
 *
 * Provides access to all Glassnode Basic API endpoints through resource
 * group properties. Supports both an internal cURL transport (default)
 * and any PSR-18 compatible HTTP client.
 *
 * @property-read MetadataResource    $metadata
 * @property-read UserResource        $user
 * @property-read AddressesResource   $addresses
 * @property-read BridgesResource     $bridges
 * @property-read BlockchainResource  $blockchain
 * @property-read BreakdownsResource  $breakdowns
 * @property-read DeFiResource        $defi
 * @property-read DerivativesResource $derivatives
 * @property-read DistributionResource $distribution
 * @property-read EntitiesResource    $entities
 * @property-read ETH2Resource        $eth2
 * @property-read FeesResource        $fees
 * @property-read GlobalResource      $global
 * @property-read IndicatorsResource  $indicators
 * @property-read InstitutionsResource $institutions
 * @property-read LightningResource   $lightning
 * @property-read MacroResource       $macro
 * @property-read MarketResource      $market
 * @property-read MempoolResource     $mempool
 * @property-read MiningResource      $mining
 * @property-read OptionsResource     $options
 * @property-read PointInTimeResource $pointInTime
 * @property-read ProtocolsResource   $protocols
 * @property-read SignalsResource     $signals
 * @property-read SupplyResource      $supply
 * @property-read TransactionsResource $transactions
 * @property-read TreasuriesResource  $treasuries
 */
final class GlassnodeClient
{
    private CurlTransport $curlTransport;
    private ?Psr18Client $psrClient = null;
    private ?RequestFactoryInterface $requestFactory = null;
    private ?StreamFactoryInterface $streamFactory = null;

    /** @var array<string, object> */
    private array $resources = [];

    public function __construct(
        private readonly GlassnodeConfig $config,
        ?Psr18Client $psrClient = null,
        ?RequestFactoryInterface $requestFactory = null,
        ?StreamFactoryInterface $streamFactory = null,
    ) {
        if ($config->apiKey === '') {
            throw new ConfigurationException(
                'Glassnode API key is required. Set it via GlassnodeConfig or the GLASSNODE_API_KEY environment variable.'
            );
        }

        if (!in_array($config->authMode, [GlassnodeConfig::AUTH_MODE_HEADER, GlassnodeConfig::AUTH_MODE_QUERY], true)) {
            throw new ConfigurationException(
                'Invalid authentication mode. Use GlassnodeConfig::AUTH_MODE_HEADER or GlassnodeConfig::AUTH_MODE_QUERY.'
            );
        }

        if (($psrClient === null) !== ($requestFactory === null)) {
            throw new ConfigurationException(
                'A PSR-18 client and PSR-17 request factory must be supplied together.'
            );
        }

        $this->curlTransport = new CurlTransport();
        $this->psrClient = $psrClient;
        $this->requestFactory = $requestFactory;
        $this->streamFactory = $streamFactory;
    }

    /**
     * Create a client from environment variables.
     */
    public static function fromEnv(): self
    {
        return new self(GlassnodeConfig::fromEnv());
    }

    /**
     * Create a client from an associative array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(GlassnodeConfig::fromArray($data));
    }

    /**
     * Magic getter for resource groups.
     */
    public function __get(string $name): object
    {
        return $this->resource($name);
    }

    /**
     * Magic method call for resource groups, enabling $client->metadata() syntax.
     *
     * @param list<mixed> $arguments
     */
    public function __call(string $name, array $arguments): object
    {
        return $this->resource($name);
    }

    /**
     * Get or create a resource group by name.
     */
    public function resource(string $name): object
    {
        if (isset($this->resources[$name])) {
            return $this->resources[$name];
        }

        $classMap = [
            'metadata' => MetadataResource::class,
            'user' => UserResource::class,
            'addresses' => AddressesResource::class,
            'bridges' => BridgesResource::class,
            'blockchain' => BlockchainResource::class,
            'breakdowns' => BreakdownsResource::class,
            'defi' => DeFiResource::class,
            'derivatives' => DerivativesResource::class,
            'distribution' => DistributionResource::class,
            'entities' => EntitiesResource::class,
            'eth2' => ETH2Resource::class,
            'fees' => FeesResource::class,
            'global' => GlobalResource::class,
            'indicators' => IndicatorsResource::class,
            'institutions' => InstitutionsResource::class,
            'lightning' => LightningResource::class,
            'macro' => MacroResource::class,
            'market' => MarketResource::class,
            'mempool' => MempoolResource::class,
            'mining' => MiningResource::class,
            'options' => OptionsResource::class,
            'pointInTime' => PointInTimeResource::class,
            'protocols' => ProtocolsResource::class,
            'signals' => SignalsResource::class,
            'supply' => SupplyResource::class,
            'transactions' => TransactionsResource::class,
            'treasuries' => TreasuriesResource::class,
        ];

        if (!isset($classMap[$name])) {
            throw new ConfigurationException("Unknown resource: {$name}");
        }

        $class = $classMap[$name];
        return $this->resources[$name] = new $class($this);
    }

    /**
     * Get the configuration object.
     */
    public function getConfig(): GlassnodeConfig
    {
        return $this->config;
    }

    /**
     * Perform a GET request to the Glassnode API and return the decoded
     * JSON response. Handles authentication, error mapping, and retry
     * logic for HTTP 429 responses.
     *
     * @param string               $path  API path (e.g. "/v1/metrics/indicators/sopr").
     * @param array<string, mixed> $query Query parameters.
     *
     * @return mixed Decoded JSON response.
     *
     * @throws ApiException
     * @throws TransportException
     */
    public function get(string $path, array $query = []): mixed
    {
        return $this->doGet($path, $query, 0);
    }

    /**
     * Internal GET with retry loop.
     */
    private function doGet(string $path, array $query, int $attempt): mixed
    {
        $url = $this->buildUrl($path, $query);
        $headers = $this->buildHeaders();

        $response = $this->sendRequest($url, $headers);

        if ($response->statusCode === 429 && $attempt < $this->config->retryAttempts) {
            $delay = $this->calculateRetryDelay($response, $attempt);
            usleep((int)($delay * 1_000_000));
            return $this->doGet($path, $query, $attempt + 1);
        }

        return $this->handleResponse($response, $attempt);
    }

    /**
     * Build the full request URL with query parameters.
     */
    private function buildUrl(string $path, array $query): string
    {
        $url = rtrim($this->config->baseUrl, '/') . '/' . ltrim($path, '/');

        if ($this->config->authMode === GlassnodeConfig::AUTH_MODE_QUERY) {
            $query['api_key'] = $this->config->apiKey;
        }

        $queryString = $this->buildQueryString($query);
        if ($queryString !== '') {
            $url .= '?' . $queryString;
        }

        return $url;
    }

    /**
     * Build HTTP headers for the request.
     *
     * @return array<string, string>
     */
    private function buildHeaders(): array
    {
        $headers = [
            'Accept' => 'application/json',
            'User-Agent' => $this->config->getFullUserAgent(),
        ];

        if ($this->config->authMode === GlassnodeConfig::AUTH_MODE_HEADER) {
            $headers['X-Api-Key'] = $this->config->apiKey;
        }

        return $headers;
    }

    /**
     * Encode API query parameters. Lists are serialized as repeated keys,
     * which is required by Glassnode bulk endpoints (e.g. a=BTC&a=ETH).
     *
     * @param array<string, mixed> $query
     */
    private function buildQueryString(array $query): string
    {
        $pairs = [];

        foreach ($query as $name => $value) {
            $values = is_array($value) ? $value : [$value];

            foreach ($values as $item) {
                if ($item === null) {
                    continue;
                }

                if (is_array($item) || is_object($item)) {
                    throw new ConfigurationException(
                        "Query parameter '{$name}' must be a scalar value or a list of scalar values."
                    );
                }

                $stringValue = is_bool($item) ? ($item ? '1' : '0') : (string) $item;
                $pairs[] = rawurlencode((string) $name) . '=' . rawurlencode($stringValue);
            }
        }

        return implode('&', $pairs);
    }

    /**
     * Send the HTTP request using either PSR-18 or the internal cURL transport.
     */
    private function sendRequest(string $url, array $headers): HttpResponse
    {
        if ($this->psrClient !== null && $this->requestFactory !== null) {
            return $this->sendPsr18Request($url, $headers);
        }

        return $this->curlTransport->get($url, $headers, $this->config->timeout);
    }

    /**
     * Send a request via the PSR-18 client.
     */
    private function sendPsr18Request(string $url, array $headers): HttpResponse
    {
        try {
            $request = $this->requestFactory->createRequest('GET', $url);

            foreach ($headers as $key => $value) {
                $request = $request->withHeader($key, $value);
            }

            $psrResponse = $this->psrClient->sendRequest($request);
        } catch (Psr18ClientException $exception) {
            throw new TransportException('PSR-18 request failed: ' . $exception->getMessage(), 0, $exception);
        }

        $responseHeaders = [];
        foreach ($psrResponse->getHeaders() as $key => $values) {
            $responseHeaders[strtolower($key)] = $values[0] ?? '';
        }

        return new HttpResponse(
            statusCode: $psrResponse->getStatusCode(),
            body: (string)$psrResponse->getBody(),
            headers: $responseHeaders,
        );
    }

    /**
     * Handle the HTTP response, mapping errors to exceptions.
     */
    private function handleResponse(HttpResponse $response, int $attempt): mixed
    {
        $body = $response->body;
        $decoded = $this->decodeBody($body);

        if ($response->statusCode >= 200 && $response->statusCode < 300) {
            return $decoded;
        }

        $message = $this->extractMessage($decoded, $body);
        $responseBody = is_array($decoded) ? $decoded : [];
        $requestId = $response->getHeader('x-request-id');
        $rateLimitLimit = $response->getHeader('x-rate-limit-limit');
        $rateLimitRemaining = $response->getHeader('x-rate-limit-remaining');
        $rateLimitReset = $response->getHeader('x-rate-limit-reset');

        throw match ($response->statusCode) {
            400 => new BadRequestException($message, $responseBody, $requestId),
            401 => new UnauthorizedException($message, $responseBody, $requestId),
            404 => new NotFoundException($message, $responseBody, $requestId),
            429 => new RateLimitException(
                $message,
                $responseBody,
                $rateLimitReset,
                $rateLimitLimit,
                $rateLimitRemaining,
                $requestId,
            ),
            default => new ApiException(
                $message,
                $response->statusCode,
                $responseBody,
                $requestId,
                null,
                $rateLimitLimit,
                $rateLimitRemaining,
                $rateLimitReset,
            ),
        };
    }

    /**
     * Decode the response body as JSON, returning the raw string if decoding fails.
     */
    private function decodeBody(string $body): mixed
    {
        if ($body === '') {
            return null;
        }

        $decoded = json_decode($body, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $body;
        }

        return $decoded;
    }

    /**
     * Extract a human-readable message from the decoded response.
     */
    private function extractMessage(mixed $decoded, string $rawBody): string
    {
        if (is_array($decoded)) {
            return (string)($decoded['message'] ?? $decoded['msg'] ?? $decoded['error'] ?? 'Unknown error');
        }
        if (is_string($decoded)) {
            return strlen($decoded) > 200 ? substr($decoded, 0, 200) : $decoded;
        }
        return 'Unknown error';
    }

    /**
     * Calculate the retry delay, honoring x-rate-limit-reset or using
     * exponential backoff.
     */
    private function calculateRetryDelay(HttpResponse $response, int $attempt): float
    {
        $reset = $response->getHeader('x-rate-limit-reset');
        if ($reset !== null && is_numeric($reset)) {
            return (float)$reset;
        }

        $base = $this->config->retryDelay > 0 ? $this->config->retryDelay : 1.0;
        return $base * pow(2, $attempt);
    }
}
