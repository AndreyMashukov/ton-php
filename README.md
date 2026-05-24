# ton-php

A standalone [TON (The Open Network)](https://ton.org) SDK for PHP — pure PHP,
zero blockchain-library dependencies. This is an umbrella package: installing
it pulls the whole TON stack in one `composer require`.

## What you get

| Package | Layer |
|---------|-------|
| [`amashukov/ton-cell-php`](https://github.com/AndreyMashukov/ton-cell-php) | TLB `Cell` / `Builder` / `Slice` + canonical BOC encoder (byte-exact with `@ton/core`) |
| [`amashukov/ton-crypto-php`](https://github.com/AndreyMashukov/ton-crypto-php) | Ed25519 `KeyPair` + TON-flavoured PBKDF2 `Mnemonic` (not BIP-39) |
| [`amashukov/ton-wallet-php`](https://github.com/AndreyMashukov/ton-wallet-php) | `WalletV4R2` contract wrapper, `InternalMessage` builder, `Address` parser |
| [`amashukov/toncenter-client-php`](https://github.com/AndreyMashukov/toncenter-client-php) | Typed toncenter v2 client over any PSR-18 transport |

The packages compose cleanly: `Amashukov\Toncenter\ToncenterWalletRpc`
implements the `Amashukov\TonWallet\WalletRpcInterface` port, so a wallet can
read its seqno and broadcast a signed transfer through toncenter with no glue.

## Requirements

- PHP 8.3+
- `ext-gmp` (bigint cell / address math)
- `ext-sodium` (Ed25519)
- `ext-bcmath`
- A PSR-18 HTTP client + PSR-17 factories for the toncenter client (e.g.
  [`amashukov/http-client-php`](https://github.com/AndreyMashukov/http-client-php) + [`nyholm/psr7`](https://github.com/Nyholm/psr7))

## Installation

```bash
composer require amashukov/ton-php
```

## Usage

Each layer keeps its own namespace; import what you need:

```php
use Amashukov\TonCell\Builder;
use Amashukov\TonWallet\WalletV4R2;
use Amashukov\Toncenter\ToncenterClient;
use Amashukov\Toncenter\ToncenterWalletRpc;

// Build cells, derive a wallet, broadcast through toncenter — see each
// sub-package README for the full API.
```

## License

MIT — see [LICENSE](LICENSE). Each bundled package is MIT-licensed in its own
repository.
