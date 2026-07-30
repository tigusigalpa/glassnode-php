<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Bridges resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/bridges
 */
final class BridgesResource extends AbstractResource
{
    private const CATEGORY = 'bridges';

    public function tvl(array $query = []): mixed
    {
        return $this->request($this->metricPath('tvl', self::CATEGORY), $query);
    }

    public function tvlRelative(array $query = []): mixed
    {
        return $this->request($this->metricPath('tvl_relative', self::CATEGORY), $query);
    }

    public function depositsByChain(array $query = []): mixed
    {
        return $this->request($this->metricPath('deposits_by_chain', self::CATEGORY), $query);
    }

    public function netFlowByChain(array $query = []): mixed
    {
        return $this->request($this->metricPath('net_flow_by_chain', self::CATEGORY), $query);
    }

    public function withdrawalsByChain(array $query = []): mixed
    {
        return $this->request($this->metricPath('withdrawals_by_chain', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
