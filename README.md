# ton-php

Meta-package: a full TON (The Open Network) SDK for PHP. Installing this package pulls in the cell layer, crypto primitives, Wallet v4r2 contract wrapper, and the toncenter v2 HTTP client.

## Bundled packages

- [`amashukov/ton-cell-php`](https://github.com/AndreyMashukov/ton-cell-php) — TLB Cell / Builder / Slice / canonical BOC encoder
- [`amashukov/ton-crypto-php`](https://github.com/AndreyMashukov/ton-crypto-php) — Ed25519 + TON-style mnemonic
- [`amashukov/ton-wallet-php`](https://github.com/AndreyMashukov/ton-wallet-php) — Wallet v4r2, internal-message builder, address parser
- [`amashukov/toncenter-client-php`](https://github.com/AndreyMashukov/toncenter-client-php) — typed toncenter v2 client

## Status

Pre-1.0. Public API may change before the 1.0 tag.

## Requirements

- PHP 8.3+
- `ext-gmp`
- `ext-sodium`
- `ext-curl`

## License

MIT License.
