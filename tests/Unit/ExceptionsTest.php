<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Tigusigalpa\Glassnode\Exceptions\BadRequestException;
use Tigusigalpa\Glassnode\Exceptions\NotFoundException;
use Tigusigalpa\Glassnode\Exceptions\RateLimitException;
use Tigusigalpa\Glassnode\Exceptions\UnauthorizedException;
use Tigusigalpa\Glassnode\Exceptions\ApiException;
use Tigusigalpa\Glassnode\Exceptions\GlassnodeException;
use Tigusigalpa\Glassnode\Exceptions\ConfigurationException;
use Tigusigalpa\Glassnode\Exceptions\TransportException;

/**
 * Tests for the exception hierarchy.
 */
class ExceptionsTest extends TestCase
{
    public function testAllExceptionsExtendGlassnodeException(): void
    {
        $this->assertInstanceOf(GlassnodeException::class, new ApiException('test', 500));
        $this->assertInstanceOf(GlassnodeException::class, new BadRequestException());
        $this->assertInstanceOf(GlassnodeException::class, new UnauthorizedException());
        $this->assertInstanceOf(GlassnodeException::class, new NotFoundException());
        $this->assertInstanceOf(GlassnodeException::class, new RateLimitException());
        $this->assertInstanceOf(GlassnodeException::class, new ConfigurationException());
        $this->assertInstanceOf(GlassnodeException::class, new TransportException());
    }

    public function testApiExceptionsExtendApiException(): void
    {
        $this->assertInstanceOf(ApiException::class, new BadRequestException());
        $this->assertInstanceOf(ApiException::class, new UnauthorizedException());
        $this->assertInstanceOf(ApiException::class, new NotFoundException());
        $this->assertInstanceOf(ApiException::class, new RateLimitException());
    }

    public function testBadRequestExceptionStatusCode(): void
    {
        $e = new BadRequestException();
        $this->assertSame(400, $e->getStatusCode());
        $this->assertSame(400, $e->getCode());
    }

    public function testUnauthorizedExceptionStatusCode(): void
    {
        $e = new UnauthorizedException();
        $this->assertSame(401, $e->getStatusCode());
    }

    public function testNotFoundExceptionStatusCode(): void
    {
        $e = new NotFoundException();
        $this->assertSame(404, $e->getStatusCode());
    }

    public function testRateLimitExceptionStatusCode(): void
    {
        $e = new RateLimitException();
        $this->assertSame(429, $e->getStatusCode());
    }

    public function testRateLimitExceptionWithHeaders(): void
    {
        $e = new RateLimitException(
            message: 'Rate limited',
            responseBody: ['error' => 'too many requests'],
            rateLimitReset: '60',
            rateLimitLimit: '600',
            rateLimitRemaining: '0',
            requestId: 'req-123',
        );
        $this->assertSame('60', $e->rateLimitReset);
        $this->assertSame('600', $e->rateLimitLimit);
        $this->assertSame('0', $e->rateLimitRemaining);
        $this->assertSame('req-123', $e->requestId);
    }

    public function testApiExceptionCarriesResponseBody(): void
    {
        $body = ['message' => 'server error', 'code' => 500];
        $e = new ApiException('Server error', 500, $body, 'req-456');
        $this->assertSame(500, $e->getStatusCode());
        $this->assertSame($body, $e->responseBody);
        $this->assertSame('req-456', $e->requestId);
    }
}
