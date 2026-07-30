<?php

declare(strict_types=1);

namespace Tigusigalpa\Glassnode\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
use Tigusigalpa\Glassnode\GlassnodeClient;
use Tigusigalpa\Glassnode\Resources\AddressesResource;
use Tigusigalpa\Glassnode\Resources\BridgesResource;
use Tigusigalpa\Glassnode\Resources\BlockchainResource;
use Tigusigalpa\Glassnode\Resources\BreakdownsResource;
use Tigusigalpa\Glassnode\Resources\DeFiResource;
use Tigusigalpa\Glassnode\Resources\DerivativesResource;
use Tigusigalpa\Glassnode\Resources\DistributionResource;
use Tigusigalpa\Glassnode\Resources\EntitiesResource;
use Tigusigalpa\Glassnode\Resources\ETH2Resource;
use Tigusigalpa\Glassnode\Resources\FeesResource;
use Tigusigalpa\Glassnode\Resources\GlobalResource;
use Tigusigalpa\Glassnode\Resources\IndicatorsResource;
use Tigusigalpa\Glassnode\Resources\InstitutionsResource;
use Tigusigalpa\Glassnode\Resources\LightningResource;
use Tigusigalpa\Glassnode\Resources\MacroResource;
use Tigusigalpa\Glassnode\Resources\MarketResource;
use Tigusigalpa\Glassnode\Resources\MempoolResource;
use Tigusigalpa\Glassnode\Resources\MiningResource;
use Tigusigalpa\Glassnode\Resources\MetadataResource;
use Tigusigalpa\Glassnode\Resources\OptionsResource;
use Tigusigalpa\Glassnode\Resources\PointInTimeResource;
use Tigusigalpa\Glassnode\Resources\ProtocolsResource;
use Tigusigalpa\Glassnode\Resources\SignalsResource;
use Tigusigalpa\Glassnode\Resources\SupplyResource;
use Tigusigalpa\Glassnode\Resources\TransactionsResource;
use Tigusigalpa\Glassnode\Resources\TreasuriesResource;
use Tigusigalpa\Glassnode\Resources\UserResource;

/**
 * Laravel facade exposing the Glassnode API.
 *
 * @method static MetadataResource      metadata()
 * @method static UserResource          user()
 * @method static AddressesResource     addresses()
 * @method static BridgesResource       bridges()
 * @method static BlockchainResource    blockchain()
 * @method static BreakdownsResource    breakdowns()
 * @method static DeFiResource          defi()
 * @method static DerivativesResource   derivatives()
 * @method static DistributionResource  distribution()
 * @method static EntitiesResource      entities()
 * @method static ETH2Resource          eth2()
 * @method static FeesResource          fees()
 * @method static GlobalResource        global()
 * @method static IndicatorsResource    indicators()
 * @method static InstitutionsResource  institutions()
 * @method static LightningResource     lightning()
 * @method static MacroResource         macro()
 * @method static MarketResource        market()
 * @method static MempoolResource       mempool()
 * @method static MiningResource        mining()
 * @method static OptionsResource       options()
 * @method static PointInTimeResource   pointInTime()
 * @method static ProtocolsResource     protocols()
 * @method static SignalsResource       signals()
 * @method static SupplyResource        supply()
 * @method static TransactionsResource  transactions()
 * @method static TreasuriesResource    treasuries()
 * @method static mixed                 get(string $path, array $query = [])
 *
 * @see GlassnodeClient
 */
final class Glassnode extends Facade
{
    /**
     * Get the registered name of the component in the service container.
     */
    protected static function getFacadeAccessor(): string
    {
        return GlassnodeClient::class;
    }
}
