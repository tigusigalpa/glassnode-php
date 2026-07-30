<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Indicators resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/indicators
 */
final class IndicatorsResource extends AbstractResource
{
    private const CATEGORY = 'indicators';

    public function sopr(array $query = []): mixed
    {
        return $this->request($this->metricPath('sopr', self::CATEGORY), $query);
    }

    public function cdd(array $query = []): mixed
    {
        return $this->request($this->metricPath('cdd', self::CATEGORY), $query);
    }

    public function accumulationTrendScore(array $query = []): mixed
    {
        return $this->request($this->metricPath('accumulation_trend_score', self::CATEGORY), $query);
    }

    public function nvt(array $query = []): mixed
    {
        return $this->request($this->metricPath('nvt', self::CATEGORY), $query);
    }

    public function mvrv(array $query = []): mixed
    {
        return $this->request($this->metricPath('mvrv', self::CATEGORY), $query);
    }

    public function nupl(array $query = []): mixed
    {
        return $this->request($this->metricPath('nupl', self::CATEGORY), $query);
    }

    public function realizedProfit(array $query = []): mixed
    {
        return $this->request($this->metricPath('realized_profit', self::CATEGORY), $query);
    }

    public function realizedLoss(array $query = []): mixed
    {
        return $this->request($this->metricPath('realized_loss', self::CATEGORY), $query);
    }

    public function reserveRisk(array $query = []): mixed
    {
        return $this->request($this->metricPath('reserve_risk', self::CATEGORY), $query);
    }

    public function puellMultiple(array $query = []): mixed
    {
        return $this->request($this->metricPath('puell_multiple', self::CATEGORY), $query);
    }

    public function stockToFlow(array $query = []): mixed
    {
        return $this->request($this->metricPath('s2f', self::CATEGORY), $query);
    }

    public function rhodl(array $query = []): mixed
    {
        return $this->request($this->metricPath('rhodl_ratio', self::CATEGORY), $query);
    }

    public function fearGreed(array $query = []): mixed
    {
        return $this->request($this->metricPath('fear_greed_index', self::CATEGORY), $query);
    }

    public function liveliness(array $query = []): mixed
    {
        return $this->request($this->metricPath('liveliness', self::CATEGORY), $query);
    }

    public function dormancy(array $query = []): mixed
    {
        return $this->request($this->metricPath('dormancy', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
