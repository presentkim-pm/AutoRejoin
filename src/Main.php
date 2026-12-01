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

use pocketmine\plugin\PluginBase;
use pocketmine\utils\Internet;

final class Main extends PluginBase{
    private const string LOCALHOST = "127.0.0.1";

    private PluginConfig $pluginConfig;

    /** The public IP of this machine, null until it is looked up and false when it is unknown */
    private string|false|null $publicIp = null;

    protected function onLoad() : void{
        $this->saveDefaultConfig();
        $this->pluginConfig = PluginConfig::fromConfig($this->getConfig());
    }

    protected function onEnable() : void{
        if($this->pluginConfig->address === ""){
            // Look it up now, the server is already shutting down when it is needed
            $this->getServer()->getAsyncPool()->submitTask(new PublicIpLookupTask(function(string|false $ip) : void{
                $this->publicIp ??= $ip;
                if($ip === false){
                    $this->getLogger()->warning("Could not find the public IP, set address in config.yml");
                }
            }));
        }
    }

    protected function onDisable() : void{
        if(!$this->getServer()->isRunning()){
            $this->transferPlayers();
        }
    }

    private function transferPlayers() : void{
        $server = $this->getServer();
        $players = $server->getOnlinePlayers();
        if(count($players) === 0){
            return;
        }

        $config = $this->pluginConfig;
        if($config->address === ""){
            // The lookup has not finished yet, wait for it here as a last resort
            $this->publicIp ??= Internet::getIP();
        }
        $port = $config->port === 0 ? $server->getPort() : $config->port;
        foreach($players as $player){
            $address = self::resolveAddress($player->getNetworkSession()->getIp(), $config->address, $this->publicIp ?? false);
            if($address === null){
                continue;
            }

            $player->transfer(
                address: $address,
                port: $port,
                message: $config->message === "" ? null : $config->message
            );
        }
    }

    /**
     * Returns the address that a player should be transferred to : this server's address as the player sees it.
     * The configured address is used for everyone. Without it, a player connected through localhost goes back to
     * localhost, the others to the public IP of this machine.
     *
     * @param string       $playerIp the address the player is connected from
     * @param string       $address  the configured address, an empty string if it is not set
     * @param string|false $publicIp the public IP of this machine, false when it is unknown
     *
     * @return string|null null if there is no address to transfer the player to
     */
    public static function resolveAddress(string $playerIp, string $address, string|false $publicIp) : ?string{
        if($address !== ""){
            return $address;
        }
        if($playerIp === self::LOCALHOST){
            return self::LOCALHOST;
        }
        return $publicIp === false || $publicIp === "" ? null : $publicIp;
    }
}
