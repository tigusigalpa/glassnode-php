<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Global resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/global
 */
final class GlobalResource extends AbstractResource
{
    private const CATEGORY = 'global';

    public function totalMarketCap(array $query = []): mixed
    {
        return $this->request($this->metricPath('marketcap', self::CATEGORY), $query);
    }

    public function totalRealizedCap(array $query = []): mixed
    {
        return $this->request($this->metricPath('marketcap_realized', self::CATEGORY), $query);
    }

    public function totalOpenInterest(array $query = []): mixed
    {
        return $this->request($this->metricPath('open_interest', self::CATEGORY), $query);
    }

    public function medianSOPR(array $query = []): mixed
    {
        return $this->request($this->metricPath('sopr_median', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
