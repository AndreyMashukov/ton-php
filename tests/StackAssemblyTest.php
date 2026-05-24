<?php

declare(strict_types=1);

namespace Amashukov\Ton\Tests;

use Amashukov\TonCell\AddressData;
use Amashukov\TonCell\BitReader;
use Amashukov\TonCell\Boc;
use Amashukov\TonCell\Builder;
use Amashukov\TonCell\Cell;
use Amashukov\TonCell\Slice;
use Amashukov\TonCrypto\KeyPair;
use Amashukov\TonCrypto\Mnemonic;
use Amashukov\Toncenter\ToncenterClientInterface;
use Amashukov\Toncenter\ToncenterWalletRpc;
use Amashukov\Toncenter\Vo\TonTransaction;
use Amashukov\TonWallet\Address;
use Amashukov\TonWallet\InternalMessage;
use Amashukov\TonWallet\WalletRpcInterface;
use Amashukov\TonWallet\WalletV4R2;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

final class StackAssemblyTest extends TestCase
{
    /**
     * @return list<array{0: class-string}>
     */
    public static function stackClasses(): array
    {
        return [
            [Cell::class],
            [Builder::class],
            [Slice::class],
            [Boc::class],
            [BitReader::class],
            [AddressData::class],
            [KeyPair::class],
            [Mnemonic::class],
            [WalletV4R2::class],
            [Address::class],
            [InternalMessage::class],
            [ToncenterClientInterface::class],
            [TonTransaction::class],
        ];
    }

    #[DataProvider('stackClasses')]
    public function testEveryStackComponentAutoloads(string $class): void
    {
        self::assertTrue(class_exists($class) || interface_exists($class), sprintf('%s is not autoloadable', $class));
    }

    public function testToncenterImplementsWalletRpcPort(): void
    {
        $implementsPort = (new ReflectionClass(ToncenterWalletRpc::class))->implementsInterface(WalletRpcInterface::class);

        self::assertTrue($implementsPort, 'ToncenterWalletRpc must implement the ton-wallet WalletRpcInterface port');
    }
}
