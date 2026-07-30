<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Metadata resource for the Glassnode API.
 *
 * Provides access to the metadata endpoints for discovering assets,
 * metric paths, and parameter capabilities.
 *
 * Documentation: https://docs.glassnode.com/basic-api/metadata
 */
final class MetadataResource extends AbstractResource
{
    /**
     * List all assets and relevant metadata.
     *
     * @param string $filter Optional CEL filter expression.
     *
     * @return array<string, mixed>
     *
     * Documentation: https://docs.glassnode.com/basic-api/metadata#assets
     */
    public function assets(string $filter = ''): array
    {
        $query = [];
        if ($filter !== '') {
            $query['filter'] = $filter;
        }
        return $this->request('/v1/metadata/assets', $query);
    }

    /**
     * List all available metric paths.
     *
     * @param array<string, mixed> $query Optional filter parameters.
     *
     * @return list<string>
     *
     * Documentation: https://docs.glassnode.com/basic-api/metadata#metrics
     */
    public function metrics(array $query = []): array
    {
        return $this->request('/v1/metadata/metrics', $query);
    }

    /**
     * Get metadata for a specific metric, including available parameters
     * and potential drill-down options.
     *
     * @param string               $metricPath Metric path (e.g. "/indicators/sopr").
     * @param array<string, mixed> $query      Optional additional parameters.
     *
     * @return array<string, mixed>
     *
     * Documentation: https://docs.glassnode.com/basic-api/metadata#metric
     */
    public function metric(string $metricPath, array $query = []): array
    {
        $query['path'] = $this->normalizePath($metricPath);
        return $this->request('/v1/metadata/metric', $query);
    }

    /**
     * Normalize a metric path to start with "/".
     */
    private function normalizePath(string $path): string
    {
        if ($path === '') {
            return $path;
        }
        if (!str_starts_with($path, '/')) {
            $path = '/' . $path;
        }
        return $path;
    }
}
