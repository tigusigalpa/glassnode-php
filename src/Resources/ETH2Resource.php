<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * ETH 2.0 resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/eth2
 */
final class ETH2Resource extends AbstractResource
{
    private const CATEGORY = 'eth2';

    public function activeValidators(array $query = []): mixed
    {
        return $this->request($this->metricPath('validators_active', self::CATEGORY), $query);
    }

    public function totalValueStaked(array $query = []): mixed
    {
        return $this->request($this->metricPath('staked_total', self::CATEGORY), $query);
    }

    public function totalValidators(array $query = []): mixed
    {
        return $this->request($this->metricPath('validators_count', self::CATEGORY), $query);
    }

    public function averageValidatorBalance(array $query = []): mixed
    {
        return $this->request($this->metricPath('validator_balance_mean', self::CATEGORY), $query);
    }

    public function participationRate(array $query = []): mixed
    {
        return $this->request($this->metricPath('participation_rate', self::CATEGORY), $query);
    }

    public function estimatedAnnualIssuance(array $query = []): mixed
    {
        return $this->request($this->metricPath('issuance_annualized', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
