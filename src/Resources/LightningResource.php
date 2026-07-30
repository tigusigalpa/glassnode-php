<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Lightning Network resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/lightning
 */
final class LightningResource extends AbstractResource
{
    private const CATEGORY = 'lightning';

    public function capacity(array $query = []): mixed
    {
        return $this->request($this->metricPath('capacity', self::CATEGORY), $query);
    }

    public function numberOfNodes(array $query = []): mixed
    {
        return $this->request($this->metricPath('node_count', self::CATEGORY), $query);
    }

    public function numberOfChannels(array $query = []): mixed
    {
        return $this->request($this->metricPath('channel_count', self::CATEGORY), $query);
    }

    public function channelSizeMean(array $query = []): mixed
    {
        return $this->request($this->metricPath('channel_size_mean', self::CATEGORY), $query);
    }

    public function channelSizeMedian(array $query = []): mixed
    {
        return $this->request($this->metricPath('channel_size_median', self::CATEGORY), $query);
    }

    public function baseFeeMedian(array $query = []): mixed
    {
        return $this->request($this->metricPath('base_fee_median', self::CATEGORY), $query);
    }

    public function feeRateMedian(array $query = []): mixed
    {
        return $this->request($this->metricPath('fee_rate_median', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
