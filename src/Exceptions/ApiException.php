<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Exceptions;

use Throwable;

/**
 * Base exception for errors returned by the Glassnode API.
 *
 * Carries the HTTP status code, decoded response body, and optional
 * rate-limit metadata. The API key is never included in the exception
 * data.
 */
class ApiException extends GlassnodeException
{
    /**
     * @param string               $message             Human-readable error message.
     * @param int                  $statusCode          HTTP status code.
     * @param array<string, mixed> $responseBody        Decoded JSON response body, if available.
     * @param string|null          $requestId           Value of the X-Request-ID header, if present.
     * @param Throwable|null       $previous            Previous exception for chaining.
     * @param string|null          $rateLimitLimit      Value of x-rate-limit-limit header.
     * @param string|null          $rateLimitRemaining  Value of x-rate-limit-remaining header.
     * @param string|null          $rateLimitReset      Value of x-rate-limit-reset header.
     */
    public function __construct(
        string $message,
        public readonly int $statusCode = 0,
        public readonly array $responseBody = [],
        public readonly ?string $requestId = null,
        ?Throwable $previous = null,
        public readonly ?string $rateLimitLimit = null,
        public readonly ?string $rateLimitRemaining = null,
        public readonly ?string $rateLimitReset = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    /**
     * Get the HTTP status code associated with this exception.
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}
