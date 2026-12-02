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

use kim\present\libmultilingual\traits\MultilingualPluginTrait;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\Internet;
use pocketmine\utils\TextFormat;

final class Main extends PluginBase{
    use MultilingualPluginTrait;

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

        /** @var array<int, string> $targets player id => the address to transfer the player to */
        $targets = [];
        foreach($players as $player){
            $address = self::resolveAddress($player->getNetworkSession()->getIp(), $config->address, $this->publicIp ?? false);
            if($address !== null){
                $targets[$player->getId()] = $address;
                $this->sendNotice($player);
            }
        }
        if(count($targets) > 0 && $config->noticeSeconds > 0.0){
            // The transfer packet is sent at once and the client leaves the moment it gets it, so without this pause
            // the notice would never be on the screen. The network thread keeps sending while the server waits.
            usleep((int) ($config->noticeSeconds * 1000000));
        }

        foreach($players as $player){
            $address = $targets[$player->getId()] ?? null;
            if($address === null){
                continue;
            }
            $message = $config->message === "" ? $this->translate("autorejoin.reason", [], $player) : $config->message;
            $player->transfer(address: $address, port: $port, message: $message);
        }
    }

    /** Shows the player, in the player's language, that the server restarts and that the player is moved back */
    private function sendNotice(Player $player) : void{
        $message = $this->pluginConfig->message;
        $title = $message === "" ? $this->translate("autorejoin.title", [], $player) : $message;
        $subtitle = $message === "" ? $this->translate("autorejoin.subtitle", [], $player) : "";
        $stay = max(20, (int) ceil($this->pluginConfig->noticeSeconds * 20));
        $player->sendTitle(TextFormat::RED . $title, $subtitle === "" ? "" : TextFormat::GRAY . $subtitle, 5, $stay, 0);
        // Send it now, the network is not ticked while the server is shutting down
        $player->getNetworkSession()->tick();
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
