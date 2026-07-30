<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Exceptions;

use Throwable;

/**
 * Thrown when the Glassnode API responds with HTTP 400 (Bad Request),
 * indicating invalid parameters or an unsupported asset.
 */
class BadRequestException extends ApiException
{
    public function __construct(
        string $message = 'Bad request: invalid parameters or unsupported asset.',
        array $responseBody = [],
        ?string $requestId = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 400, $responseBody, $requestId, $previous);
    }
}
