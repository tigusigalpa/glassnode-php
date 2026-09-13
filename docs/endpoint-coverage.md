# Endpoint Coverage

This document maps every Glassnode Basic API endpoint category to the SDK methods that cover it.

## Legend

- **Typed wrapper** — a typed convenience method exists on the category resource
- **Generic client** — available through `GlassnodeClient::get()`
- **Bulk wrapper** — append `/bulk` to the metric path
- **PIT wrapper** — `PointInTimeResource::get()` supports PIT metric paths
- **Check metadata** — use `MetadataResource::metric()` to verify bulk support for a specific metric

## Core Endpoints

| API Path | SDK Method | Parameters | Response | Bulk | Status |
|---|---|---|---|---|---|
| `GET /v1/metadata/assets` | `$client->metadata->assets()` | `filter` | `array` | N/A | Typed wrapper |
| `GET /v1/metadata/metrics` | `$client->metadata->metrics()` | `MetricQuery` | `string[]` | N/A | Typed wrapper |
| `GET /v1/metadata/metric` | `$client->metadata->metric()` | `path`, `query` | `array` | N/A | Typed wrapper |
| `GET /v1/user/api_usage` | `$client->user->apiUsage()` | none | `array` | N/A | Typed wrapper |
| `GET /v1/metrics/<path>` | `$client->get()` | `query` | `mixed` | N/A | Generic client |
| `GET /v1/metrics/<path>/bulk` | `$client->get()` with `/bulk` suffix | `query` | `array` | Yes | Bulk wrapper |

## Category Resources

### Addresses

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/addresses

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/addresses/accumulation_count` | `$client->addresses->accumulationCount()` | Check metadata | Typed wrapper |
| `/addresses/accumulation_balance` | `$client->addresses->accumulationBalance()` | Check metadata | Typed wrapper |
| `/addresses/active_count` | `$client->addresses->activeCount()` | Check metadata | Typed wrapper |
| `/addresses/active_count_with_contracts` | `$client->addresses->activeCountWithContracts()` | Check metadata | Typed wrapper |
| `/addresses/count` | `$client->addresses->count()` | Check metadata | Typed wrapper |
| `/addresses/new_entities` | `$client->addresses->newAddresses()` | Check metadata | Typed wrapper |
| `/addresses/sending_count` | `$client->addresses->sendingAddresses()` | Check metadata | Typed wrapper |
| `/addresses/receiving_count` | `$client->addresses->receivingAddresses()` | Check metadata | Typed wrapper |
| Any other `/addresses/*` | `$client->addresses->getRaw()` | Check metadata | Generic client |

### Bridges

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/bridges

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/bridges/tvl` | `$client->bridges->tvl()` | Check metadata | Typed wrapper |
| `/bridges/tvl_relative` | `$client->bridges->tvlRelative()` | Check metadata | Typed wrapper |
| `/bridges/deposits_by_chain` | `$client->bridges->depositsByChain()` | Check metadata | Typed wrapper |
| `/bridges/net_flow_by_chain` | `$client->bridges->netFlowByChain()` | Check metadata | Typed wrapper |
| `/bridges/withdrawals_by_chain` | `$client->bridges->withdrawalsByChain()` | Check metadata | Typed wrapper |
| Any other `/bridges/*` | `$client->bridges->getRaw()` | Check metadata | Generic client |

### Blockchain

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/blockchain

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/blockchain/block_height` | `$client->blockchain->blockHeight()` | Check metadata | Typed wrapper |
| `/blockchain/block_interval_mean` | `$client->blockchain->blockIntervalMean()` | Check metadata | Typed wrapper |
| `/blockchain/block_interval_median` | `$client->blockchain->blockIntervalMedian()` | Check metadata | Typed wrapper |
| `/blockchain/block_size_mean` | `$client->blockchain->blockSizeMean()` | Check metadata | Typed wrapper |
| `/blockchain/block_size_total` | `$client->blockchain->blockSizeTotal()` | Check metadata | Typed wrapper |
| `/blockchain/blocks_mined` | `$client->blockchain->blocksMined()` | Check metadata | Typed wrapper |
| `/blockchain/utxo_count` | `$client->blockchain->utxosTotal()` | Check metadata | Typed wrapper |
| `/blockchain/utxo_created_count` | `$client->blockchain->utxosCreated()` | Check metadata | Typed wrapper |
| `/blockchain/utxo_spent_count` | `$client->blockchain->utxosSpent()` | Check metadata | Typed wrapper |
| Any other `/blockchain/*` | `$client->blockchain->getRaw()` | Check metadata | Generic client |

### Breakdowns

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/breakdowns

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/breakdowns/supply_by_age` | `$client->breakdowns->supplyByAge()` | Check metadata | Typed wrapper |
| `/breakdowns/supply_by_wallet_size` | `$client->breakdowns->supplyByWalletSize()` | Check metadata | Typed wrapper |
| `/breakdowns/supply_by_pnl` | `$client->breakdowns->supplyByPnl()` | Check metadata | Typed wrapper |
| `/breakdowns/sopr_by_age` | `$client->breakdowns->soprByAge()` | Check metadata | Typed wrapper |
| `/breakdowns/sopr_by_wallet_size` | `$client->breakdowns->soprByWalletSize()` | Check metadata | Typed wrapper |
| `/breakdowns/mvrv_by_age` | `$client->breakdowns->mvrvByAge()` | Check metadata | Typed wrapper |
| `/breakdowns/realized_cap_by_age` | `$client->breakdowns->realizedCapByAge()` | Check metadata | Typed wrapper |
| Any other `/breakdowns/*` | `$client->breakdowns->getRaw()` | Check metadata | Generic client |

### DeFi

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/defi

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/defi/total_value_locked` | `$client->defi->tvl()` | Check metadata | Typed wrapper |
| Any other `/defi/*` | `$client->defi->getRaw()` | Check metadata | Generic client |

### Derivatives

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/derivatives

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/derivatives/futures_open_interest` | `$client->derivatives->futuresOpenInterest()` | Check metadata | Typed wrapper |
| `/derivatives/futures_volume` | `$client->derivatives->futuresVolume()` | Check metadata | Typed wrapper |
| `/derivatives/futures_perpetual_funding_rate` | `$client->derivatives->futuresPerpetualFundingRate()` | Check metadata | Typed wrapper |
| `/derivatives/futures_estimated_leverage_ratio` | `$client->derivatives->futuresEstimatedLeverageRatio()` | Check metadata | Typed wrapper |
| `/derivatives/options_open_interest` | `$client->derivatives->optionsOpenInterest()` | Check metadata | Typed wrapper |
| `/derivatives/options_volume_24h` | `$client->derivatives->optionsVolume24h()` | Check metadata | Typed wrapper |
| `/derivatives/futures_long_liquidations_total` | `$client->derivatives->futuresLiquidationsLongTotal()` | Check metadata | Typed wrapper |
| `/derivatives/futures_short_liquidations_total` | `$client->derivatives->futuresLiquidationsShortTotal()` | Check metadata | Typed wrapper |
| Any other `/derivatives/*` | `$client->derivatives->getRaw()` | Check metadata | Generic client |

### Distribution

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/distribution

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/distribution/balance_exchanges` | `$client->distribution->exchangeBalanceTotal()` | Check metadata | Typed wrapper |
| `/distribution/balance_exchanges_percent` | `$client->distribution->exchangeBalancePercent()` | Check metadata | Typed wrapper |
| `/distribution/exchange_net_position_change` | `$client->distribution->exchangeNetPositionChange()` | Check metadata | Typed wrapper |
| `/distribution/miner_balance` | `$client->distribution->minerBalance()` | Check metadata | Typed wrapper |
| `/distribution/miner_net_position_change` | `$client->distribution->minerNetPositionChange()` | Check metadata | Typed wrapper |
| `/distribution/gini` | `$client->distribution->giniCoefficient()` | Check metadata | Typed wrapper |
| `/distribution/herfindahl` | `$client->distribution->herfindahlIndex()` | Check metadata | Typed wrapper |
| `/distribution/supply_contracts` | `$client->distribution->supplyInSmartContracts()` | Check metadata | Typed wrapper |
| Any other `/distribution/*` | `$client->distribution->getRaw()` | Check metadata | Generic client |

### Entities

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/entities

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/entities/active_count` | `$client->entities->activeEntities()` | Check metadata | Typed wrapper |
| `/entities/new_count` | `$client->entities->newEntities()` | Check metadata | Typed wrapper |
| `/entities/sending_count` | `$client->entities->sendingEntities()` | Check metadata | Typed wrapper |
| `/entities/receiving_count` | `$client->entities->receivingEntities()` | Check metadata | Typed wrapper |
| `/entities/net_growth_count` | `$client->entities->entitiesNetGrowth()` | Check metadata | Typed wrapper |
| `/entities/count` | `$client->entities->numberWhales()` | Check metadata | Typed wrapper |
| Any other `/entities/*` | `$client->entities->getRaw()` | Check metadata | Generic client |

### ETH 2.0

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/eth2

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/eth2/validators_active` | `$client->eth2->activeValidators()` | Check metadata | Typed wrapper |
| `/eth2/staked_total` | `$client->eth2->totalValueStaked()` | Check metadata | Typed wrapper |
| `/eth2/validators_count` | `$client->eth2->totalValidators()` | Check metadata | Typed wrapper |
| `/eth2/validator_balance_mean` | `$client->eth2->averageValidatorBalance()` | Check metadata | Typed wrapper |
| `/eth2/participation_rate` | `$client->eth2->participationRate()` | Check metadata | Typed wrapper |
| `/eth2/issuance_annualized` | `$client->eth2->estimatedAnnualIssuance()` | Check metadata | Typed wrapper |
| Any other `/eth2/*` | `$client->eth2->getRaw()` | Check metadata | Generic client |

### Fees

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/fees

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/fees/volume_sum` | `$client->fees->feesTotal()` | Check metadata | Typed wrapper |
| `/fees/volume_mean` | `$client->fees->feesMean()` | Check metadata | Typed wrapper |
| `/fees/volume_median` | `$client->fees->feesMedian()` | Check metadata | Typed wrapper |
| `/fees/gas_price_mean` | `$client->fees->gasPriceMean()` | Check metadata | Typed wrapper |
| `/fees/gas_price_median` | `$client->fees->gasPriceMedian()` | Check metadata | Typed wrapper |
| `/fees/gas_used_sum` | `$client->fees->gasUsedTotal()` | Check metadata | Typed wrapper |
| `/fees/fee_ratio_multiple` | `$client->fees->feeRatioMultiple()` | Check metadata | Typed wrapper |
| Any other `/fees/*` | `$client->fees->getRaw()` | Check metadata | Generic client |

### Global

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/global

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/global/marketcap` | `$client->global->totalMarketCap()` | Check metadata | Typed wrapper |
| `/global/marketcap_realized` | `$client->global->totalRealizedCap()` | Check metadata | Typed wrapper |
| `/global/open_interest` | `$client->global->totalOpenInterest()` | Check metadata | Typed wrapper |
| `/global/sopr_median` | `$client->global->medianSOPR()` | Check metadata | Typed wrapper |
| Any other `/global/*` | `$client->global->getRaw()` | Check metadata | Generic client |

### Indicators

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/indicators

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/indicators/sopr` | `$client->indicators->sopr()` | Check metadata | Typed wrapper |
| `/indicators/cdd` | `$client->indicators->cdd()` | Check metadata | Typed wrapper |
| `/indicators/accumulation_trend_score` | `$client->indicators->accumulationTrendScore()` | Check metadata | Typed wrapper |
| `/indicators/nvt` | `$client->indicators->nvt()` | Check metadata | Typed wrapper |
| `/indicators/mvrv` | `$client->indicators->mvrv()` | Check metadata | Typed wrapper |
| `/indicators/nupl` | `$client->indicators->nupl()` | Check metadata | Typed wrapper |
| `/indicators/realized_profit` | `$client->indicators->realizedProfit()` | Check metadata | Typed wrapper |
| `/indicators/realized_loss` | `$client->indicators->realizedLoss()` | Check metadata | Typed wrapper |
| `/indicators/reserve_risk` | `$client->indicators->reserveRisk()` | Check metadata | Typed wrapper |
| `/indicators/puell_multiple` | `$client->indicators->puellMultiple()` | Check metadata | Typed wrapper |
| `/indicators/s2f` | `$client->indicators->stockToFlow()` | Check metadata | Typed wrapper |
| `/indicators/rhodl_ratio` | `$client->indicators->rhodl()` | Check metadata | Typed wrapper |
| `/indicators/fear_greed_index` | `$client->indicators->fearGreed()` | Check metadata | Typed wrapper |
| `/indicators/liveliness` | `$client->indicators->liveliness()` | Check metadata | Typed wrapper |
| `/indicators/dormancy` | `$client->indicators->dormancy()` | Check metadata | Typed wrapper |
| Any other `/indicators/*` | `$client->indicators->getRaw()` | Check metadata | Generic client |

### Institutions

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/institutions

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/institutions/holdings_us_spot_etf` | `$client->institutions->usSpotETFBalances()` | Check metadata | Typed wrapper |
| `/institutions/flows_us_spot_etf` | `$client->institutions->usSpotETFNetFlows()` | Check metadata | Typed wrapper |
| `/institutions/volume_us_spot_etf` | `$client->institutions->usSpotETFTradingVolume()` | Check metadata | Typed wrapper |
| `/institutions/price_us_spot_etf` | `$client->institutions->usSpotETFPrice()` | Check metadata | Typed wrapper |
| `/institutions/holdings_purpose_etf` | `$client->institutions->purposeBitcoinETFHoldings()` | Check metadata | Typed wrapper |
| Any other `/institutions/*` | `$client->institutions->getRaw()` | Check metadata | Generic client |

### Lightning

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/lightning

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/lightning/capacity` | `$client->lightning->capacity()` | Check metadata | Typed wrapper |
| `/lightning/node_count` | `$client->lightning->numberOfNodes()` | Check metadata | Typed wrapper |
| `/lightning/channel_count` | `$client->lightning->numberOfChannels()` | Check metadata | Typed wrapper |
| `/lightning/channel_size_mean` | `$client->lightning->channelSizeMean()` | Check metadata | Typed wrapper |
| `/lightning/channel_size_median` | `$client->lightning->channelSizeMedian()` | Check metadata | Typed wrapper |
| `/lightning/base_fee_median` | `$client->lightning->baseFeeMedian()` | Check metadata | Typed wrapper |
| `/lightning/fee_rate_median` | `$client->lightning->feeRateMedian()` | Check metadata | Typed wrapper |
| Any other `/lightning/*` | `$client->lightning->getRaw()` | Check metadata | Generic client |

### Macro

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/macro

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/macro/us_interest_rate` | `$client->macro->usInterestRate()` | N/A | Typed wrapper |
| `/macro/us_central_bank_balance_sheet` | `$client->macro->usCentralBankBalanceSheet()` | N/A | Typed wrapper |
| `/macro/us_gdp` | `$client->macro->usGDP()` | N/A | Typed wrapper |
| `/macro/us_core_inflation_rate` | `$client->macro->usCoreInflationRate()` | N/A | Typed wrapper |
| `/macro/us_money_supply_m2` | `$client->macro->usMoneySupplyM2()` | N/A | Typed wrapper |
| `/macro/euro_interest_rate` | `$client->macro->euroAreaInterestRate()` | N/A | Typed wrapper |
| Any other `/macro/*` | `$client->macro->getRaw()` | N/A | Generic client |

### Market

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/market

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/market/price_usd_close` | `$client->market->price()` | Check metadata | Typed wrapper |
| `/market/price_usd_ohlc` | `$client->market->priceOHLC()` | Check metadata | Typed wrapper |
| `/market/marketcap_usd` | `$client->market->marketCap()` | Check metadata | Typed wrapper |
| `/market/mvrv` | `$client->market->mvrv()` | Check metadata | Typed wrapper |
| `/market/marketcap_realized_usd` | `$client->market->realizedCap()` | Check metadata | Typed wrapper |
| `/market/price_realized_usd` | `$client->market->realizedPrice()` | Check metadata | Typed wrapper |
| `/market/btc_dominance` | `$client->market->btcDominance()` | Check metadata | Typed wrapper |
| `/market/volume` | `$client->market->spotVolume()` | Check metadata | Typed wrapper |
| `/market/volume_usd_24h` | `$client->market->spotVolume24h()` | Check metadata | Typed wrapper |
| `/market/price_drawdown_relative` | `$client->market->priceDrawdownFromATH()` | Check metadata | Typed wrapper |
| `/market/realized_volatility_1m` | `$client->market->realizedVolatility1M()` | Check metadata | Typed wrapper |
| `/market/beta_btc_7d` | `$client->market->betaBtc7D()` | Check metadata | Typed wrapper |
| Any other `/market/*` | `$client->market->getRaw()` | Check metadata | Generic client |

### Mempool

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/mempool

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/mempool/count` | `$client->mempool->transactionCount()` | Check metadata | Typed wrapper |
| `/mempool/fees_sum` | `$client->mempool->totalAmountOfFees()` | Check metadata | Typed wrapper |
| `/mempool/value_sum` | `$client->mempool->totalAmountOfCoins()` | Check metadata | Typed wrapper |
| `/mempool/size_sum` | `$client->mempool->transactionsSize()` | Check metadata | Typed wrapper |
| `/mempool/fees_relative_mean` | `$client->mempool->averageRelativeFee()` | Check metadata | Typed wrapper |
| Any other `/mempool/*` | `$client->mempool->getRaw()` | Check metadata | Generic client |

### Mining

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/mining

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/mining/hash_rate_mean` | `$client->mining->hashRate()` | Check metadata | Typed wrapper |
| `/mining/difficulty_latest` | `$client->mining->difficulty()` | Check metadata | Typed wrapper |
| `/mining/revenue_sum` | `$client->mining->minerRevenueTotal()` | Check metadata | Typed wrapper |
| `/mining/revenue_from_rewards` | `$client->mining->minerRevenueBlockRewards()` | Check metadata | Typed wrapper |
| `/mining/revenue_from_fees` | `$client->mining->minerRevenueFees()` | Check metadata | Typed wrapper |
| `/mining/thermocap` | `$client->mining->thermocap()` | Check metadata | Typed wrapper |
| Any other `/mining/*` | `$client->mining->getRaw()` | Check metadata | Generic client |

### Options

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/options

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/options/open_interest_sum` | `$client->options->openInterest()` | Check metadata | Typed wrapper |
| `/options/volume_sum` | `$client->options->volume()` | Check metadata | Typed wrapper |
| `/options/volume_put_call_ratio` | `$client->options->putCallRatio()` | Check metadata | Typed wrapper |
| `/options/max_pain` | `$client->options->maxPain()` | Check metadata | Typed wrapper |
| `/options/iv_atm` | `$client->options->impliedVolatility()` | Check metadata | Typed wrapper |
| Any other `/options/*` | `$client->options->getRaw()` | Check metadata | Generic client |

### Point-In-Time

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/pit

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| Any `*_pit` path | `$client->pointInTime->get()` | N/A | PIT wrapper |
| Any `*_pit/bulk` path | `$client->pointInTime->getBulk()` | Yes | Bulk wrapper |

### Protocols

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/protocols

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/protocols/aave-v3/tvl_by_token` | `$client->protocols->aaveV3AvailableLiquidity()` | Check metadata | Typed wrapper |
| `/protocols/uniswap/tvl_per_fee_tier` | `$client->protocols->uniswapTVLPerFeeTier()` | Check metadata | Typed wrapper |
| Any other `/protocols/*` | `$client->protocols->getRaw()` | Check metadata | Generic client |

### Signals

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/signals

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/signals/altcoin_cycle_signal` | `$client->signals->altcoinCycleSignal()` | N/A | Typed wrapper |
| `/signals/bitcoin_risk_signal` | `$client->signals->bitcoinRiskSignal()` | N/A | Typed wrapper |
| `/signals/bitcoin_sharpe_signal` | `$client->signals->bitcoinSharpeSignal()` | N/A | Typed wrapper |
| `/signals/bss_goldilocks_signal` | `$client->signals->bssGoldilocksSignal()` | N/A | Typed wrapper |
| `/signals/ecosystem_momentum_signal` | `$client->signals->ecosystemMomentumSignal()` | N/A | Typed wrapper |
| Any other `/signals/*` | `$client->signals->getRaw()` | N/A | Generic client |

### Supply

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/supply

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/supply/current` | `$client->supply->circulatingSupply()` | Check metadata | Typed wrapper |
| `/supply/active` | `$client->supply->activeSupply()` | Check metadata | Typed wrapper |
| `/supply/lth` | `$client->supply->longTermHolderSupply()` | Check metadata | Typed wrapper |
| `/supply/sth` | `$client->supply->shortTermHolderSupply()` | Check metadata | Typed wrapper |
| `/supply/inflation_rate` | `$client->supply->inflationRate()` | Check metadata | Typed wrapper |
| `/supply/profit_relative` | `$client->supply->profitableSupply()` | Check metadata | Typed wrapper |
| `/supply/hodl_waves` | `$client->supply->hodlWaves()` | Check metadata | Typed wrapper |
| Any other `/supply/*` | `$client->supply->getRaw()` | Check metadata | Generic client |

### Transactions

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/transactions

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/transactions/count` | `$client->transactions->count()` | Check metadata | Typed wrapper |
| `/transactions/rate` | `$client->transactions->rate()` | Check metadata | Typed wrapper |
| `/transactions/size_mean` | `$client->transactions->sizeMean()` | Check metadata | Typed wrapper |
| `/transactions/size_sum` | `$client->transactions->sizeTotal()` | Check metadata | Typed wrapper |
| `/transactions/volume_mean` | `$client->transactions->transferVolumeMean()` | Check metadata | Typed wrapper |
| `/transactions/volume_sum` | `$client->transactions->transferVolumeTotal()` | Check metadata | Typed wrapper |
| `/transactions/deposits_count` | `$client->transactions->exchangeDeposits()` | Check metadata | Typed wrapper |
| `/transactions/withdrawals_count` | `$client->transactions->exchangeWithdrawals()` | Check metadata | Typed wrapper |
| Any other `/transactions/*` | `$client->transactions->getRaw()` | Check metadata | Generic client |

### Treasuries

**Documentation:** https://docs.glassnode.com/basic-api/endpoints/treasuries

| Metric Path | SDK Method | Bulk | Status |
|---|---|---|---|
| `/treasuries/balance_companies` | `$client->treasuries->treasuryBalancesCompanies()` | N/A | Typed wrapper |
| `/treasuries/balance_governments` | `$client->treasuries->treasuryBalancesGovernments()` | N/A | Typed wrapper |
| `/treasuries/flows_companies` | `$client->treasuries->treasuryNetFlowsCompanies()` | N/A | Typed wrapper |
| `/treasuries/flows_governments` | `$client->treasuries->treasuryNetFlowsGovernments()` | N/A | Typed wrapper |
| `/treasuries/count_companies` | `$client->treasuries->treasuryCountCompanies()` | N/A | Typed wrapper |
| Any other `/treasuries/*` | `$client->treasuries->getRaw()` | N/A | Generic client |

## Bulk Support

Bulk endpoints are available at `/v1/metrics/<path>/bulk` for metrics where `metadata/metric` reports `bulk_supported: true`. Use `$client->get('/v1/metrics/<path>/bulk', $query)` with repeated query parameters to fetch data for multiple assets, exchanges, or networks in a single request.

**Timerange constraints for bulk requests:**
- `10m` and `1h` resolutions: 10 days
- `1d` (24h) resolution: 31 days
- `1w` and `1month` resolutions: 93 days

**Credit consumption:** Each bulk request costs as many credits as individual calls would. BTC costs 1 credit per request; all other assets cost 2 credits. Always specify assets explicitly.

## Point-In-Time Metrics

Point-in-Time (PIT) metrics include a `computed_at` timestamp indicating when the data was computed. Use `$client->pointInTime->get()` to retrieve PIT data with the `computed_at` field preserved.
