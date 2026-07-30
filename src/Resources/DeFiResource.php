<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * DeFi resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/defi
 */
final class DeFiResource extends AbstractResource
{
    private const CATEGORY = 'defi';

    public function tvl(array $query = []): mixed
    {
        return $this->request($this->metricPath('total_value_locked', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
