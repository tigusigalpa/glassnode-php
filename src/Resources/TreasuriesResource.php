<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Treasuries resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/treasuries
 */
final class TreasuriesResource extends AbstractResource
{
    private const CATEGORY = 'treasuries';

    public function treasuryBalancesCompanies(array $query = []): mixed
    {
        return $this->request($this->metricPath('balance_companies', self::CATEGORY), $query);
    }

    public function treasuryBalancesGovernments(array $query = []): mixed
    {
        return $this->request($this->metricPath('balance_governments', self::CATEGORY), $query);
    }

    public function treasuryNetFlowsCompanies(array $query = []): mixed
    {
        return $this->request($this->metricPath('flows_companies', self::CATEGORY), $query);
    }

    public function treasuryNetFlowsGovernments(array $query = []): mixed
    {
        return $this->request($this->metricPath('flows_governments', self::CATEGORY), $query);
    }

    public function treasuryCountCompanies(array $query = []): mixed
    {
        return $this->request($this->metricPath('count_companies', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
