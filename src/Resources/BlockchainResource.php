<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Blockchain resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/blockchain
 */
final class BlockchainResource extends AbstractResource
{
    private const CATEGORY = 'blockchain';

    public function blockHeight(array $query = []): mixed
    {
        return $this->request($this->metricPath('block_height', self::CATEGORY), $query);
    }

    public function blockIntervalMean(array $query = []): mixed
    {
        return $this->request($this->metricPath('block_interval_mean', self::CATEGORY), $query);
    }

    public function blockIntervalMedian(array $query = []): mixed
    {
        return $this->request($this->metricPath('block_interval_median', self::CATEGORY), $query);
    }

    public function blockSizeMean(array $query = []): mixed
    {
        return $this->request($this->metricPath('block_size_mean', self::CATEGORY), $query);
    }

    public function blockSizeTotal(array $query = []): mixed
    {
        return $this->request($this->metricPath('block_size_total', self::CATEGORY), $query);
    }

    public function blocksMined(array $query = []): mixed
    {
        return $this->request($this->metricPath('blocks_mined', self::CATEGORY), $query);
    }

    public function utxosTotal(array $query = []): mixed
    {
        return $this->request($this->metricPath('utxo_count', self::CATEGORY), $query);
    }

    public function utxosCreated(array $query = []): mixed
    {
        return $this->request($this->metricPath('utxo_created_count', self::CATEGORY), $query);
    }

    public function utxosSpent(array $query = []): mixed
    {
        return $this->request($this->metricPath('utxo_spent_count', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
