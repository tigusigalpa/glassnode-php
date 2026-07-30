<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Laravel;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Tigusigalpa\Glassnode\GlassnodeClient;
use Tigusigalpa\Glassnode\GlassnodeConfig;

/**
 * Laravel service provider for the Glassnode SDK.
 *
 * Registers the GlassnodeClient as a singleton in the service container,
 * merges the package configuration, and publishes the configuration file.
 * No network requests are made at boot time.
 */
final class GlassnodeServiceProvider extends ServiceProvider
{
    /**
     * Register services in the container.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/glassnode.php',
            'glassnode'
        );

        $this->app->singleton(GlassnodeClient::class, function (Application $app): GlassnodeClient {
            $config = $app->make('config')->get('glassnode');

            return new GlassnodeClient(GlassnodeConfig::fromArray([
                'api_key' => $config['api_key'] ?? '',
                'base_url' => $config['base_url'] ?? GlassnodeConfig::DEFAULT_BASE_URL,
                'timeout' => $config['timeout'] ?? GlassnodeConfig::DEFAULT_TIMEOUT,
                'retry_attempts' => $config['retry_attempts'] ?? GlassnodeConfig::DEFAULT_RETRY_ATTEMPTS,
                'retry_delay' => $config['retry_delay'] ?? GlassnodeConfig::DEFAULT_RETRY_DELAY,
                'auth_mode' => $config['auth_mode'] ?? GlassnodeConfig::AUTH_MODE_HEADER,
                'user_agent' => $config['user_agent'] ?? GlassnodeConfig::DEFAULT_USER_AGENT,
                'app_id' => $config['app_id'] ?? '',
            ]));
        });

        $this->app->alias(GlassnodeClient::class, 'glassnode');
    }

    /**
     * Bootstrap services. Publishes the configuration file. No network
     * requests are performed here.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../../config/glassnode.php' => config_path('glassnode.php'),
            ], 'glassnode-config');
        }
    }
}
