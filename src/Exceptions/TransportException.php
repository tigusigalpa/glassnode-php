<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Exceptions;

/**
 * Thrown when an HTTP transport error occurs — e.g. connection
 * timeout, DNS failure, or malformed response.
 */
class TransportException extends GlassnodeException
{
}
