<?php

declare(strict_types=1);

/**
 * Laravel usage example for the Glassnode PHP SDK.
 *
 * After installing the package and publishing the config:
 *   php artisan vendor:publish --tag=glassnode-config
 *
 * Set your API key in .env:
 *   GLASSNODE_API_KEY=your-key-here
 */

// In a controller or service:

use Tigusigalpa\Glassnode\Laravel\Facades\Glassnode;

// Fetch BTC price
$price = Glassnode::market()->price(['a' => 'BTC', 'i' => '24h']);

// Fetch SOPR indicator
$sopr = Glassnode::indicators()->sopr(['a' => 'BTC']);

// List available metrics
$metrics = Glassnode::metadata()->metrics();

// Check API usage
$usage = Glassnode::user()->apiUsage();

// Or use dependency injection:
// public function index(GlassnodeClient $client)
// {
//     $price = $client->market->price(['a' => 'BTC']);
// }
