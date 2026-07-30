<?php

declare(strict_types=1);

/**
 * Basic usage example for the Glassnode PHP SDK.
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Tigusigalpa\Glassnode\GlassnodeClient;
use Tigusigalpa\Glassnode\GlassnodeConfig;

// Create a client — use fromEnv() in production to read GLASSNODE_API_KEY
$client = new GlassnodeClient(new GlassnodeConfig(
    apiKey: 'YOUR_API_KEY',
    timeout: 15.0,
    retryAttempts: 3,
    retryDelay: 1.0,
));

// Or from environment
// $client = GlassnodeClient::fromEnv();

// Fetch BTC price
$price = $client->market->price(['a' => 'BTC', 'i' => '24h']);
if (!empty($price)) {
    $latest = end($price);
    printf("BTC price at %d: $%.2f\n", $latest['t'], $latest['v']);
}

// Fetch SOPR indicator
$sopr = $client->indicators->sopr(['a' => 'BTC', 'i' => '24h']);
if (!empty($sopr)) {
    $latest = end($sopr);
    printf("Latest SOPR: %.4f\n", $latest['v']);
}

// List available assets
$assets = $client->metadata->assets();
printf("Total assets: %d\n", count($assets['data'] ?? []));

// Check API credit usage
$usage = $client->user->apiUsage();
printf("Credits used this month: %d\n", $usage['creditsUsed'] ?? 0);
