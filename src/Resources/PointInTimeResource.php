<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Point-In-Time resource for the Glassnode API.
 *
 * Point-in-Time metrics include a computed_at timestamp indicating when
 * the data point was computed, which is important for backtesting and
 * historical analysis.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/pit
 */
final class PointInTimeResource extends AbstractResource
{
    /**
     * Get a point-in-time metric as decoded JSON.
     *
     * @param string               $metricPath Full metric path (e.g. "/indicators/sopr_pit").
     * @param array<string, mixed> $query      Query parameters.
     */
    public function get(string $metricPath, array $query = []): mixed
    {
        $path = '/v1/metrics' . $this->normalizePath($metricPath);
        return $this->request($path, $query);
    }

    /**
     * Get a bulk point-in-time metric.
     *
     * @param string               $metricPath Full metric path (e.g. "/market/mvrv_pit").
     * @param array<string, mixed> $query      Query parameters.
     */
    public function getBulk(string $metricPath, array $query = []): mixed
    {
        $path = '/v1/metrics' . $this->normalizePath($metricPath) . '/bulk';
        return $this->request($path, $query);
    }

    private function normalizePath(string $path): string
    {
        if (!str_starts_with($path, '/')) {
            $path = '/' . $path;
        }
        return $path;
    }
}
