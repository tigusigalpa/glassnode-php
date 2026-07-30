<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Supply resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/supply
 */
final class SupplyResource extends AbstractResource
{
    private const CATEGORY = 'supply';

    public function circulatingSupply(array $query = []): mixed
    {
        return $this->request($this->metricPath('current', self::CATEGORY), $query);
    }

    public function activeSupply(array $query = []): mixed
    {
        return $this->request($this->metricPath('active', self::CATEGORY), $query);
    }

    public function longTermHolderSupply(array $query = []): mixed
    {
        return $this->request($this->metricPath('lth', self::CATEGORY), $query);
    }

    public function shortTermHolderSupply(array $query = []): mixed
    {
        return $this->request($this->metricPath('sth', self::CATEGORY), $query);
    }

    public function inflationRate(array $query = []): mixed
    {
        return $this->request($this->metricPath('inflation_rate', self::CATEGORY), $query);
    }

    public function profitableSupply(array $query = []): mixed
    {
        return $this->request($this->metricPath('profit_relative', self::CATEGORY), $query);
    }

    public function hodlWaves(array $query = []): mixed
    {
        return $this->request($this->metricPath('hodl_waves', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
