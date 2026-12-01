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

use pocketmine\scheduler\AsyncTask;
use pocketmine\utils\Internet;

/**
 * Looks up the public IP of this machine off the main thread, so the server shutdown does not wait for it
 */
final class PublicIpLookupTask extends AsyncTask{
    private const string TLS_KEY_ON_COMPLETION = "onCompletion";

    /** @phpstan-param \Closure(string|false) : void $onCompletion */
    public function __construct(\Closure $onCompletion){
        $this->storeLocal(self::TLS_KEY_ON_COMPLETION, $onCompletion);
    }

    public function onRun() : void{
        $this->setResult(Internet::getIP());
    }

    public function onCompletion() : void{
        /** @phpstan-var \Closure(string|false) : void $onCompletion */
        $onCompletion = $this->fetchLocal(self::TLS_KEY_ON_COMPLETION);
        $result = $this->getResult();
        $onCompletion(is_string($result) ? $result : false);
    }
}
