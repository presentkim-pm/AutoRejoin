<?php

declare(strict_types=1);

namespace kim\present\autorejoin\tests;

use kim\present\autorejoin\PluginConfig;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use pocketmine\utils\Config;

final class PluginConfigTest extends TestCase{

    /** @param array<string, mixed> $data */
    private static function createConfig(array $data) : Config{
        return new Config(sys_get_temp_dir() . "/autorejoin-" . uniqid("", true) . ".json", Config::JSON, $data);
    }

    public function testDefaults() : void{
        $config = PluginConfig::fromConfig(self::createConfig([]));

        self::assertSame("", $config->message);
        self::assertSame(2.0, $config->noticeSeconds);
    }

    public function testLegacyDefaultMessageIsNotACustomMessage() : void{
        $config = PluginConfig::fromConfig(self::createConfig(["message" => PluginConfig::LEGACY_DEFAULT_MESSAGE]));

        self::assertSame("", $config->message);
    }

    public function testCustomMessageIsKept() : void{
        $config = PluginConfig::fromConfig(self::createConfig(["message" => "§eBe right back!"]));

        self::assertSame("§eBe right back!", $config->message);
    }

    /** @return iterable<string, array{int|float|string, float}> */
    public static function noticeSecondsProvider() : iterable{
        yield "zero transfers at once" => [0, 0.0];
        yield "fraction" => [1.5, 1.5];
        yield "negative is zero" => [-3, 0.0];
        yield "too long is capped" => [60, PluginConfig::MAX_NOTICE_SECONDS];
        yield "numeric string" => ["3", 3.0];
    }

    #[DataProvider('noticeSecondsProvider')]
    public function testNoticeSeconds(int|float|string $value, float $expected) : void{
        $config = PluginConfig::fromConfig(self::createConfig(["notice-seconds" => $value]));

        self::assertSame($expected, $config->noticeSeconds);
    }
}
