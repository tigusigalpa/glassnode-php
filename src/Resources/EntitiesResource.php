<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Entities resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/entities
 */
final class EntitiesResource extends AbstractResource
{
    private const CATEGORY = 'entities';

    public function activeEntities(array $query = []): mixed
    {
        return $this->request($this->metricPath('active_count', self::CATEGORY), $query);
    }

    public function newEntities(array $query = []): mixed
    {
        return $this->request($this->metricPath('new_count', self::CATEGORY), $query);
    }

    public function sendingEntities(array $query = []): mixed
    {
        return $this->request($this->metricPath('sending_count', self::CATEGORY), $query);
    }

    public function receivingEntities(array $query = []): mixed
    {
        return $this->request($this->metricPath('receiving_count', self::CATEGORY), $query);
    }

    public function entitiesNetGrowth(array $query = []): mixed
    {
        return $this->request($this->metricPath('net_growth_count', self::CATEGORY), $query);
    }

    public function numberWhales(array $query = []): mixed
    {
        return $this->request($this->metricPath('count', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
