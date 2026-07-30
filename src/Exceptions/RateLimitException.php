<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Exceptions;

use Throwable;

/**
 * Thrown when the Glassnode API responds with HTTP 429 (Too Many Requests)
 * and the configured number of automatic retries has been exhausted.
 *
 * Carries the x-rate-limit-* header values for inspection.
 */
class RateLimitException extends ApiException
{
    /**
     * @param string               $message             Human-readable error message.
     * @param array<string, mixed> $responseBody        Decoded JSON response body, if available.
     * @param string|null          $rateLimitReset      Value of x-rate-limit-reset header (seconds until reset).
     * @param string|null          $rateLimitLimit      Value of x-rate-limit-limit header.
     * @param string|null          $rateLimitRemaining  Value of x-rate-limit-remaining header.
     * @param string|null          $requestId           Value of X-Request-ID header.
     * @param Throwable|null       $previous            Previous exception for chaining.
     */
    public function __construct(
        string $message = 'Glassnode API rate limit exceeded.',
        array $responseBody = [],
        ?string $rateLimitReset = null,
        ?string $rateLimitLimit = null,
        ?string $rateLimitRemaining = null,
        ?string $requestId = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct(
            $message,
            429,
            $responseBody,
            $requestId,
            $previous,
            $rateLimitLimit,
            $rateLimitRemaining,
            $rateLimitReset,
        );
    }
}
