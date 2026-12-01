<?php

declare(strict_types=1);

namespace kim\present\autorejoin\tests;

use kim\present\autorejoin\Main;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class MainTest extends TestCase{

    /** @return iterable<string, array{string, string, string|false, string|null}> */
    public static function addressProvider() : iterable{
        yield 'remote player goes to the public ip' => ['203.0.113.7', '', '198.51.100.1', '198.51.100.1'];
        yield 'localhost player stays on localhost' => ['127.0.0.1', '', '198.51.100.1', '127.0.0.1'];
        yield 'localhost player without internet' => ['127.0.0.1', '', false, '127.0.0.1'];
        yield 'remote player without internet is skipped' => ['203.0.113.7', '', false, null];
        yield 'remote player with an empty public ip is skipped' => ['203.0.113.7', '', '', null];
        yield 'configured address is used for everyone' => ['127.0.0.1', 'play.example.com', false, 'play.example.com'];
        yield 'ipv6 public ip' => ['203.0.113.7', '', '2001:db8::1', '2001:db8::1'];
    }

    #[DataProvider('addressProvider')]
    public function testResolveAddress(string $playerIp, string $address, string|false $publicIp, ?string $expected) : void{
        self::assertSame($expected, Main::resolveAddress($playerIp, $address, $publicIp));
    }
}
