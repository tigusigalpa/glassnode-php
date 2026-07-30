<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Exceptions;

use Throwable;

/**
 * Thrown when the Glassnode API responds with HTTP 404 (Not Found),
 * indicating the requested resource or endpoint does not exist.
 */
class NotFoundException extends ApiException
{
    public function __construct(
        string $message = 'The requested Glassnode resource was not found.',
        array $responseBody = [],
        ?string $requestId = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 404, $responseBody, $requestId, $previous);
    }
}
