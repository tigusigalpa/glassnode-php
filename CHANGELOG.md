# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- GitHub Actions workflows for package validation, PHP 8.1 unit compatibility and PHP 8.2–8.4 full tests, PHPUnit coverage with Codecov, and scheduled CodeQL analysis of GitHub Actions workflows.
- CI, test, coverage, CodeQL, and Codecov badges in the README.

### Fixed
- Corrected the macro and market resource routes to match the Glassnode API and `glassnode-go` 1.1.x.
- Serialize array query values as repeated keys, enabling valid bulk requests such as `a=BTC&a=ETH`.
- Wrap PSR-18 client failures in `TransportException` and safely handle non-object JSON API error bodies.
- Preserve sub-second cURL timeouts by configuring the timeout in milliseconds.
- Corrected the documented default retry configuration and example endpoint paths.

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
