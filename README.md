# Patrimeo Contracts

Public contracts (interfaces and types) for Patrimeo core and addons. This package defines the standard API that all Patrimeo addons must implement to integrate with the core system.

## Overview

The contracts package provides the foundational interfaces and classes that enable communication between Patrimeo core and its addons. All addons depend on this package to ensure compatibility and interoperability.

## Key Components

### Interfaces

- **`AddonDescriptor`** - Defines the metadata interface that all addons must implement (key, capability, label, service class, version, settings)
- **`AddonRegistrar`** - Interface for registering addons with the core system
- **`AssetBalance`** - Contract for addons that provide asset balance functionality

### Enums

- **`Capability`** - Defines addon capabilities:
  - `ASSET_BALANCE` - Provides asset balance data
  - `ASSET_TRANSACTIONS` - Provides asset transaction data
  - `VALUATION` - Provides asset valuation data

### Error Handling

- **`AddonError`** - Exception class for addon-specific errors with HTTP status code and error details support

## Usage

This package is automatically included as a dependency when creating new Patrimeo addons. Addons implement the contracts defined here to integrate with Patrimeo core.

## Requirements

- PHP ^8.4
- Filament ^4.0

## License

MIT
