<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Mempool resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/mempool
 */
final class MempoolResource extends AbstractResource
{
    private const CATEGORY = 'mempool';

    public function transactionCount(array $query = []): mixed
    {
        return $this->request($this->metricPath('count', self::CATEGORY), $query);
    }

    public function totalAmountOfFees(array $query = []): mixed
    {
        return $this->request($this->metricPath('fees_sum', self::CATEGORY), $query);
    }

    public function totalAmountOfCoins(array $query = []): mixed
    {
        return $this->request($this->metricPath('value_sum', self::CATEGORY), $query);
    }

    public function transactionsSize(array $query = []): mixed
    {
        return $this->request($this->metricPath('size_sum', self::CATEGORY), $query);
    }

    public function averageRelativeFee(array $query = []): mixed
    {
        return $this->request($this->metricPath('fees_relative_mean', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
