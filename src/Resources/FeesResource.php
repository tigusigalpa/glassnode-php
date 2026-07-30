<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Fees resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/fees
 */
final class FeesResource extends AbstractResource
{
    private const CATEGORY = 'fees';

    public function feesTotal(array $query = []): mixed
    {
        return $this->request($this->metricPath('volume_sum', self::CATEGORY), $query);
    }

    public function feesMean(array $query = []): mixed
    {
        return $this->request($this->metricPath('volume_mean', self::CATEGORY), $query);
    }

    public function feesMedian(array $query = []): mixed
    {
        return $this->request($this->metricPath('volume_median', self::CATEGORY), $query);
    }

    public function gasPriceMean(array $query = []): mixed
    {
        return $this->request($this->metricPath('gas_price_mean', self::CATEGORY), $query);
    }

    public function gasPriceMedian(array $query = []): mixed
    {
        return $this->request($this->metricPath('gas_price_median', self::CATEGORY), $query);
    }

    public function gasUsedTotal(array $query = []): mixed
    {
        return $this->request($this->metricPath('gas_used_sum', self::CATEGORY), $query);
    }

    public function feeRatioMultiple(array $query = []): mixed
    {
        return $this->request($this->metricPath('fee_ratio_multiple', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
