<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Breakdowns resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/breakdowns
 */
final class BreakdownsResource extends AbstractResource
{
    private const CATEGORY = 'breakdowns';

    public function supplyByAge(array $query = []): mixed
    {
        return $this->request($this->metricPath('supply_by_age', self::CATEGORY), $query);
    }

    public function supplyByWalletSize(array $query = []): mixed
    {
        return $this->request($this->metricPath('supply_by_wallet_size', self::CATEGORY), $query);
    }

    public function supplyByPnl(array $query = []): mixed
    {
        return $this->request($this->metricPath('supply_by_pnl', self::CATEGORY), $query);
    }

    public function soprByAge(array $query = []): mixed
    {
        return $this->request($this->metricPath('sopr_by_age', self::CATEGORY), $query);
    }

    public function soprByWalletSize(array $query = []): mixed
    {
        return $this->request($this->metricPath('sopr_by_wallet_size', self::CATEGORY), $query);
    }

    public function mvrvByAge(array $query = []): mixed
    {
        return $this->request($this->metricPath('mvrv_by_age', self::CATEGORY), $query);
    }

    public function realizedCapByAge(array $query = []): mixed
    {
        return $this->request($this->metricPath('realized_cap_by_age', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
