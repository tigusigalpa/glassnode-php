<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Distribution resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/distribution
 */
final class DistributionResource extends AbstractResource
{
    private const CATEGORY = 'distribution';

    public function exchangeBalanceTotal(array $query = []): mixed
    {
        return $this->request($this->metricPath('balance_exchanges', self::CATEGORY), $query);
    }

    public function exchangeBalancePercent(array $query = []): mixed
    {
        return $this->request($this->metricPath('balance_exchanges_percent', self::CATEGORY), $query);
    }

    public function exchangeNetPositionChange(array $query = []): mixed
    {
        return $this->request($this->metricPath('exchange_net_position_change', self::CATEGORY), $query);
    }

    public function minerBalance(array $query = []): mixed
    {
        return $this->request($this->metricPath('miner_balance', self::CATEGORY), $query);
    }

    public function minerNetPositionChange(array $query = []): mixed
    {
        return $this->request($this->metricPath('miner_net_position_change', self::CATEGORY), $query);
    }

    public function giniCoefficient(array $query = []): mixed
    {
        return $this->request($this->metricPath('gini', self::CATEGORY), $query);
    }

    public function herfindahlIndex(array $query = []): mixed
    {
        return $this->request($this->metricPath('herfindahl', self::CATEGORY), $query);
    }

    public function supplyInSmartContracts(array $query = []): mixed
    {
        return $this->request($this->metricPath('supply_contracts', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
