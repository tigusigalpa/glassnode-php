<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Mining resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/mining
 */
final class MiningResource extends AbstractResource
{
    private const CATEGORY = 'mining';

    public function hashRate(array $query = []): mixed
    {
        return $this->request($this->metricPath('hash_rate_mean', self::CATEGORY), $query);
    }

    public function difficulty(array $query = []): mixed
    {
        return $this->request($this->metricPath('difficulty_latest', self::CATEGORY), $query);
    }

    public function minerRevenueTotal(array $query = []): mixed
    {
        return $this->request($this->metricPath('revenue_sum', self::CATEGORY), $query);
    }

    public function minerRevenueBlockRewards(array $query = []): mixed
    {
        return $this->request($this->metricPath('revenue_from_rewards', self::CATEGORY), $query);
    }

    public function minerRevenueFees(array $query = []): mixed
    {
        return $this->request($this->metricPath('revenue_from_fees', self::CATEGORY), $query);
    }

    public function thermocap(array $query = []): mixed
    {
        return $this->request($this->metricPath('thermocap', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
