<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Options resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/options
 */
final class OptionsResource extends AbstractResource
{
    private const CATEGORY = 'options';

    public function openInterest(array $query = []): mixed
    {
        return $this->request($this->metricPath('open_interest_sum', self::CATEGORY), $query);
    }

    public function volume(array $query = []): mixed
    {
        return $this->request($this->metricPath('volume_sum', self::CATEGORY), $query);
    }

    public function putCallRatio(array $query = []): mixed
    {
        return $this->request($this->metricPath('volume_put_call_ratio', self::CATEGORY), $query);
    }

    public function maxPain(array $query = []): mixed
    {
        return $this->request($this->metricPath('max_pain', self::CATEGORY), $query);
    }

    public function impliedVolatility(array $query = []): mixed
    {
        return $this->request($this->metricPath('iv_atm', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
