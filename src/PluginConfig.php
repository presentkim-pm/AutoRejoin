<?php

/**
 *  ____                           _   _  ___
 * |  _ \ _ __ ___  ___  ___ _ __ | |_| |/ (_)_ __ ___
 * | |_) | '__/ _ \/ __|/ _ \ '_ \| __| ' /| | '_ ` _ \
 * |  __/| | |  __/\__ \  __/ | | | |_| . \| | | | | | |
 * |_|   |_|  \___||___/\___|_| |_|\__|_|\_\_|_| |_| |_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author       PresentKim (debe3721@gmail.com)
 * @link         https://github.com/PresentKim
 * @license      https://www.gnu.org/licenses/lgpl-3.0 LGPL-3.0 License
 *
 *   (\ /)
 *  ( . .) ♥
 *  c(")(")
 *
 * @noinspection PhpUnused
 */

declare(strict_types=1);
namespace kim\present\autorejoin;

use pocketmine\utils\Config;

final readonly class PluginConfig{

    private function __construct(
        /** The address players are transferred to, an empty string to use the public IP of this machine */
        public string $address,
        /** The port players are transferred to, 0 to use the server port */
        public int $port,
        /** The message shown to players while they are transferred */
        public string $message
    ){}

    public static function fromConfig(Config $config) : self{
        $port = (int) $config->get("port", 0);
        if($port < 0 || $port > 65535){
            throw new \InvalidArgumentException("port must be between 0 and 65535, got $port");
        }
        return new self(
            address: trim((string) $config->get("address", "")),
            port: $port,
            message: (string) $config->get("message", "")
        );
    }
}
