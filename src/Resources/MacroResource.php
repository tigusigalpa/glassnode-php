<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Macro resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/macro
 */
final class MacroResource extends AbstractResource
{
    private const CATEGORY = 'macro';

    public function usInterestRate(array $query = []): mixed
    {
        return $this->request($this->metricPath('usa_interest_rate', self::CATEGORY), $query);
    }

    public function usCentralBankBalanceSheet(array $query = []): mixed
    {
        return $this->request($this->metricPath('usa_central_bank_balance_sheet', self::CATEGORY), $query);
    }

    public function usGDP(array $query = []): mixed
    {
        return $this->request($this->metricPath('usa_gdp', self::CATEGORY), $query);
    }

    public function usCoreInflationRate(array $query = []): mixed
    {
        return $this->request($this->metricPath('usa_core_inflation_rate', self::CATEGORY), $query);
    }

    public function usMoneySupplyM2(array $query = []): mixed
    {
        return $this->request($this->metricPath('usa_money_supply_m2', self::CATEGORY), $query);
    }

    public function euroAreaInterestRate(array $query = []): mixed
    {
        return $this->request($this->metricPath('eu_interest_rate', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
