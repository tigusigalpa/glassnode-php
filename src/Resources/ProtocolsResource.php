<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Protocols resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/protocols
 */
final class ProtocolsResource extends AbstractResource
{
    private const CATEGORY = 'protocols';

    public function aaveV3AvailableLiquidity(array $query = []): mixed
    {
        return $this->request($this->metricPath('aave-v3/tvl_by_token', self::CATEGORY), $query);
    }

    public function uniswapTVLPerFeeTier(array $query = []): mixed
    {
        return $this->request($this->metricPath('uniswap/tvl_per_fee_tier', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
