# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-01-15

### Added
- Initial release of `glassnode-php`.
- `GlassnodeConfig` immutable configuration with `fromArray()` and `fromEnv()` factories.
- `GlassnodeClient` with cURL transport (default) and PSR-18 client support.
- Header (`X-Api-Key`) and query-string (`api_key`) authentication modes.
- `MetadataResource` — `assets()`, `metrics()`, `metric()` endpoints.
- `UserResource` — `apiUsage()` endpoint.
- 25 category resources with typed convenience methods: Addresses, Bridges, Blockchain, Breakdowns, DeFi, Derivatives, Distribution, Entities, ETH2, Fees, Global, Indicators, Institutions, Lightning, Macro, Market, Mempool, Mining, Options, PointInTime, Protocols, Signals, Supply, Transactions, Treasuries.
- Exception hierarchy: `GlassnodeException`, `ApiException`, `BadRequestException`, `UnauthorizedException`, `NotFoundException`, `RateLimitException`, `ConfigurationException`, `TransportException`.
- Automatic retry on HTTP 429 with `x-rate-limit-reset` header support and exponential backoff.
- Laravel service provider, facade, and publishable configuration file.
- Comprehensive test suite covering authentication, retries, errors, URL encoding, resource routing, and Laravel integration.
- `docs/endpoint-coverage.md` documenting all covered endpoints.
