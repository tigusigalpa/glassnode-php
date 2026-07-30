<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Addresses resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/addresses
 */
final class AddressesResource extends AbstractResource
{
    private const CATEGORY = 'addresses';

    public function accumulationCount(array $query = []): mixed
    {
        return $this->request($this->metricPath('accumulation_count', self::CATEGORY), $query);
    }

    public function accumulationBalance(array $query = []): mixed
    {
        return $this->request($this->metricPath('accumulation_balance', self::CATEGORY), $query);
    }

    public function activeCount(array $query = []): mixed
    {
        return $this->request($this->metricPath('active_count', self::CATEGORY), $query);
    }

    public function activeCountWithContracts(array $query = []): mixed
    {
        return $this->request($this->metricPath('active_count_with_contracts', self::CATEGORY), $query);
    }

    public function count(array $query = []): mixed
    {
        return $this->request($this->metricPath('count', self::CATEGORY), $query);
    }

    public function newAddresses(array $query = []): mixed
    {
        return $this->request($this->metricPath('new_entities', self::CATEGORY), $query);
    }

    public function sendingAddresses(array $query = []): mixed
    {
        return $this->request($this->metricPath('sending_count', self::CATEGORY), $query);
    }

    public function receivingAddresses(array $query = []): mixed
    {
        return $this->request($this->metricPath('receiving_count', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
