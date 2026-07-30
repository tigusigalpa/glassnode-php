<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Exceptions;

use Throwable;

/**
 * Thrown when the Glassnode API responds with HTTP 401 (Unauthorized),
 * typically indicating a missing, invalid, or revoked API key.
 */
class UnauthorizedException extends ApiException
{
    public function __construct(
        string $message = 'Unauthorized: invalid or missing Glassnode API key.',
        array $responseBody = [],
        ?string $requestId = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 401, $responseBody, $requestId, $previous);
    }
}
