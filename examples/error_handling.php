<?php

declare(strict_types=1);

/**
 * Error handling example for the Glassnode PHP SDK.
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Tigusigalpa\Glassnode\GlassnodeClient;
use Tigusigalpa\Glassnode\GlassnodeConfig;
use Tigusigalpa\Glassnode\Exceptions\BadRequestException;
use Tigusigalpa\Glassnode\Exceptions\UnauthorizedException;
use Tigusigalpa\Glassnode\Exceptions\NotFoundException;
use Tigusigalpa\Glassnode\Exceptions\RateLimitException;
use Tigusigalpa\Glassnode\Exceptions\GlassnodeException;

$client = new GlassnodeClient(new GlassnodeConfig(
    apiKey: 'YOUR_API_KEY',
    retryAttempts: 3,
));

try {
    $data = $client->indicators->sopr(['a' => 'BTC']);
    print_r($data);
} catch (UnauthorizedException $e) {
    echo "Invalid API key — check your GLASSNODE_API_KEY\n";
} catch (RateLimitException $e) {
    printf(
        "Rate limited after retries. Reset in %s seconds.\n",
        $e->rateLimitReset ?? 'unknown'
    );
} catch (BadRequestException $e) {
    printf("Bad request: %s\n", $e->getMessage());
} catch (NotFoundException $e) {
    echo "Metric not found — check the metric path\n";
} catch (GlassnodeException $e) {
    printf("Unexpected error: %s\n", $e->getMessage());
}
