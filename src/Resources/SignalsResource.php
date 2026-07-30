<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Signals resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/signals
 */
final class SignalsResource extends AbstractResource
{
    private const CATEGORY = 'signals';

    public function altcoinCycleSignal(array $query = []): mixed
    {
        return $this->request($this->metricPath('altcoin_cycle_signal', self::CATEGORY), $query);
    }

    public function bitcoinRiskSignal(array $query = []): mixed
    {
        return $this->request($this->metricPath('bitcoin_risk_signal', self::CATEGORY), $query);
    }

    public function bitcoinSharpeSignal(array $query = []): mixed
    {
        return $this->request($this->metricPath('bitcoin_sharpe_signal', self::CATEGORY), $query);
    }

    public function bssGoldilocksSignal(array $query = []): mixed
    {
        return $this->request($this->metricPath('bss_goldilocks_signal', self::CATEGORY), $query);
    }

    public function ecosystemMomentumSignal(array $query = []): mixed
    {
        return $this->request($this->metricPath('ecosystem_momentum_signal', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
