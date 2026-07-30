<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Derivatives resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/derivatives
 */
final class DerivativesResource extends AbstractResource
{
    private const CATEGORY = 'derivatives';

    public function futuresOpenInterest(array $query = []): mixed
    {
        return $this->request($this->metricPath('futures_open_interest', self::CATEGORY), $query);
    }

    public function futuresVolume(array $query = []): mixed
    {
        return $this->request($this->metricPath('futures_volume', self::CATEGORY), $query);
    }

    public function futuresPerpetualFundingRate(array $query = []): mixed
    {
        return $this->request($this->metricPath('futures_perpetual_funding_rate', self::CATEGORY), $query);
    }

    public function futuresEstimatedLeverageRatio(array $query = []): mixed
    {
        return $this->request($this->metricPath('futures_estimated_leverage_ratio', self::CATEGORY), $query);
    }

    public function optionsOpenInterest(array $query = []): mixed
    {
        return $this->request($this->metricPath('options_open_interest', self::CATEGORY), $query);
    }

    public function optionsVolume24h(array $query = []): mixed
    {
        return $this->request($this->metricPath('options_volume_24h', self::CATEGORY), $query);
    }

    public function futuresLiquidationsLongTotal(array $query = []): mixed
    {
        return $this->request($this->metricPath('futures_long_liquidations_total', self::CATEGORY), $query);
    }

    public function futuresLiquidationsShortTotal(array $query = []): mixed
    {
        return $this->request($this->metricPath('futures_short_liquidations_total', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
