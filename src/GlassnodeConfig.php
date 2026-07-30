<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode;

/**
 * Immutable configuration for the Glassnode PHP SDK.
 *
 * Holds all settings needed to communicate with the Glassnode Basic API:
 * API key, base URL, timeout, retry behaviour, and authentication mode.
 * Instances are created via the constructor or the static fromArray / fromEnv
 * factories and cannot be mutated after construction.
 */
final class GlassnodeConfig
{
    public const DEFAULT_BASE_URL = 'https://api.glassnode.com';
    public const DEFAULT_TIMEOUT = 15.0;
    public const DEFAULT_RETRY_ATTEMPTS = 0;
    public const DEFAULT_RETRY_DELAY = 1.0;
    public const DEFAULT_USER_AGENT = 'glassnode-php/1.0.0';

    public const AUTH_MODE_HEADER = 'header';
    public const AUTH_MODE_QUERY = 'query';

    /**
     * @param string $apiKey        Glassnode API key.
     * @param string $baseUrl       Base URL for API requests.
     * @param float  $timeout       Request timeout in seconds.
     * @param int    $retryAttempts Number of retries on HTTP 429 (0 = no retry).
     * @param float  $retryDelay    Base delay in seconds for exponential backoff.
     * @param string $authMode      Authentication mode: 'header' or 'query'.
     * @param string $userAgent     User-Agent header value.
     * @param string $appId         Optional application identifier appended to User-Agent.
     */
    public function __construct(
        public readonly string $apiKey = '',
        public readonly string $baseUrl = self::DEFAULT_BASE_URL,
        public readonly float $timeout = self::DEFAULT_TIMEOUT,
        public readonly int $retryAttempts = self::DEFAULT_RETRY_ATTEMPTS,
        public readonly float $retryDelay = self::DEFAULT_RETRY_DELAY,
        public readonly string $authMode = self::AUTH_MODE_HEADER,
        public readonly string $userAgent = self::DEFAULT_USER_AGENT,
        public readonly string $appId = '',
    ) {
    }

    /**
     * Create a configuration from an associative array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            apiKey: (string)($data['api_key'] ?? ''),
            baseUrl: (string)($data['base_url'] ?? self::DEFAULT_BASE_URL),
            timeout: (float)($data['timeout'] ?? self::DEFAULT_TIMEOUT),
            retryAttempts: (int)($data['retry_attempts'] ?? self::DEFAULT_RETRY_ATTEMPTS),
            retryDelay: (float)($data['retry_delay'] ?? self::DEFAULT_RETRY_DELAY),
            authMode: (string)($data['auth_mode'] ?? self::AUTH_MODE_HEADER),
            userAgent: (string)($data['user_agent'] ?? self::DEFAULT_USER_AGENT),
            appId: (string)($data['app_id'] ?? ''),
        );
    }

    /**
     * Create a configuration from environment variables.
     */
    public static function fromEnv(): self
    {
        return new self(
            apiKey: (string)(getenv('GLASSNODE_API_KEY') ?: ''),
            baseUrl: (string)(getenv('GLASSNODE_BASE_URL') ?: self::DEFAULT_BASE_URL),
            timeout: (float)(getenv('GLASSNODE_TIMEOUT') ?: self::DEFAULT_TIMEOUT),
            retryAttempts: (int)(getenv('GLASSNODE_RETRY_ATTEMPTS') ?: self::DEFAULT_RETRY_ATTEMPTS),
            retryDelay: (float)(getenv('GLASSNODE_RETRY_DELAY') ?: self::DEFAULT_RETRY_DELAY),
        );
    }

    /**
     * Build the full User-Agent string, optionally including the app ID.
     */
    public function getFullUserAgent(): string
    {
        $ua = $this->userAgent;
        if ($this->appId !== '') {
            $ua .= ' ' . $this->appId;
        }
        return $ua;
    }
}
