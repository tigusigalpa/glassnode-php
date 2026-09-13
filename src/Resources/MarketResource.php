<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Resources;

/**
 * Market resource for the Glassnode API.
 *
 * Documentation: https://docs.glassnode.com/basic-api/endpoints/market
 */
final class MarketResource extends AbstractResource
{
    private const CATEGORY = 'market';

    public function price(array $query = []): mixed
    {
        return $this->request($this->metricPath('price_usd_close', self::CATEGORY), $query);
    }

    public function priceOHLC(array $query = []): mixed
    {
        return $this->request($this->metricPath('price_usd_ohlc', self::CATEGORY), $query);
    }

    public function marketCap(array $query = []): mixed
    {
        return $this->request($this->metricPath('marketcap_usd', self::CATEGORY), $query);
    }

    public function mvrv(array $query = []): mixed
    {
        return $this->request($this->metricPath('mvrv', self::CATEGORY), $query);
    }

    public function realizedCap(array $query = []): mixed
    {
        return $this->request($this->metricPath('marketcap_realized_usd', self::CATEGORY), $query);
    }

    public function realizedPrice(array $query = []): mixed
    {
        return $this->request($this->metricPath('price_realized_usd', self::CATEGORY), $query);
    }

    public function btcDominance(array $query = []): mixed
    {
        return $this->request($this->metricPath('btc_dominance', self::CATEGORY), $query);
    }

    public function spotVolume(array $query = []): mixed
    {
        return $this->request($this->metricPath('volume', self::CATEGORY), $query);
    }

    public function spotVolume24h(array $query = []): mixed
    {
        return $this->request($this->metricPath('volume_usd_24h', self::CATEGORY), $query);
    }

    public function priceDrawdownFromATH(array $query = []): mixed
    {
        return $this->request($this->metricPath('price_drawdown_relative', self::CATEGORY), $query);
    }

    public function realizedVolatility1M(array $query = []): mixed
    {
        return $this->request($this->metricPath('realized_volatility_1m', self::CATEGORY), $query);
    }

    public function betaBtc7D(array $query = []): mixed
    {
        return $this->request($this->metricPath('beta_btc_7d', self::CATEGORY), $query);
    }

    public function getRaw(string $metricName, array $query = []): mixed
    {
        return $this->request($this->metricPath($metricName, self::CATEGORY), $query);
    }
}
