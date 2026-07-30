<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

use Tigusigalpa\Glassnode\GlassnodeClient;

/**
 * Base resource class for all Glassnode API resource groups.
 *
 * Provides the request method used by all category resources to call
 * the Glassnode API and return decoded JSON data.
 */
abstract class AbstractResource
{
    public function __construct(
        protected readonly GlassnodeClient $client,
    ) {
    }

    /**
     * Perform a GET request and return the decoded JSON response.
     *
     * @param string               $path  API path (e.g. "/v1/metrics/indicators/sopr").
     * @param array<string, mixed> $query Query parameters.
     *
     * @return mixed Decoded JSON response.
     */
    protected function request(string $path, array $query = []): mixed
    {
        return $this->client->get($path, $query);
    }

    /**
     * Build the metric API path from a metric name.
     *
     * @param string $metricName Metric name (e.g. "sopr").
     * @param string $category   Category prefix (e.g. "indicators").
     *
     * @return string Full API path (e.g. "/v1/metrics/indicators/sopr").
     */
    protected function metricPath(string $metricName, string $category): string
    {
        return "/v1/metrics/{$category}/{$metricName}";
    }
}
