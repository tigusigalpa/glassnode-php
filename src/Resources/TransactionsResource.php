<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Transactions resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/transactions
 */
final class TransactionsResource extends AbstractResource
{
    private const CATEGORY = 'transactions';

    public function count(array $query = []): mixed
    {
        return $this->request($this->metricPath('count', self::CATEGORY), $query);
    }

    public function rate(array $query = []): mixed
    {
        return $this->request($this->metricPath('rate', self::CATEGORY), $query);
    }

    public function sizeMean(array $query = []): mixed
    {
        return $this->request($this->metricPath('size_mean', self::CATEGORY), $query);
    }

    public function sizeTotal(array $query = []): mixed
    {
        return $this->request($this->metricPath('size_sum', self::CATEGORY), $query);
    }

    public function transferVolumeMean(array $query = []): mixed
    {
        return $this->request($this->metricPath('volume_mean', self::CATEGORY), $query);
    }

    public function transferVolumeTotal(array $query = []): mixed
    {
        return $this->request($this->metricPath('volume_sum', self::CATEGORY), $query);
    }

    public function exchangeDeposits(array $query = []): mixed
    {
        return $this->request($this->metricPath('deposits_count', self::CATEGORY), $query);
    }

    public function exchangeWithdrawals(array $query = []): mixed
    {
        return $this->request($this->metricPath('withdrawals_count', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
