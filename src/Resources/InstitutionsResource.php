<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Institutions resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/institutions
 */
final class InstitutionsResource extends AbstractResource
{
    private const CATEGORY = 'institutions';

    public function usSpotETFBalances(array $query = []): mixed
    {
        return $this->request($this->metricPath('holdings_us_spot_etf', self::CATEGORY), $query);
    }

    public function usSpotETFNetFlows(array $query = []): mixed
    {
        return $this->request($this->metricPath('flows_us_spot_etf', self::CATEGORY), $query);
    }

    public function usSpotETFTradingVolume(array $query = []): mixed
    {
        return $this->request($this->metricPath('volume_us_spot_etf', self::CATEGORY), $query);
    }

    public function usSpotETFPrice(array $query = []): mixed
    {
        return $this->request($this->metricPath('price_us_spot_etf', self::CATEGORY), $query);
    }

    public function purposeBitcoinETFHoldings(array $query = []): mixed
    {
        return $this->request($this->metricPath('holdings_purpose_etf', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
