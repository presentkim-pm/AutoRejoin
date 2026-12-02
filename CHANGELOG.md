# Changelog

## 2.2.0 (2026-12-02)

### ✨ Features
- Players see a title in their own language right before they are transferred: "Server is restarting" and "You will be
  reconnected automatically in a moment" (`eng` and `kor` in `resources/locale`, through
  [presentkim/libmultilingual](https://packagist.org/packages/presentkim/libmultilingual) `^2.1`).
- `notice-seconds` in `config.yml` (2 by default, 0 to turn off): the server waits that long with the title on the
  screens before it transfers the players. The client leaves the moment it gets the transfer packet, so without the
  wait the title was never on the screen. The message of the transfer, which is only shown in the server log, is
  translated too.

### 🔄 Changes
- `message` in `config.yml` is empty by default, which uses the translated messages. A `message` that you changed is
  kept: it is shown as the title as it is. The old default (`§cServer is restarting, please wait...`) is treated as
  not set, so existing configs get the translation. An empty `message` no longer uses the server's default transfer
  message.

## 2.1.0 (2026-12-01)

### ✨ Features
- `config.yml` with `address`, `port` and `message`. Set `address` to the domain or proxy address that players use to
  join; the automatically found public IP sent players to the wrong place behind a domain or a proxy.

### 🔄 Changes
- The plugin data folder is kept for `config.yml`, so
  [presentkim/remove-plugin-data-folder](https://packagist.org/packages/presentkim/remove-plugin-data-folder) is no
  longer bundled.
- The public IP is looked up in the background when the server starts instead of while it shuts down, so the
  shutdown does not wait for it.

## 2.0.0 (2026-11-27)

The Poggit plugin version for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) 5.x is kept on the
[`legacy/pmmp-5.44`](https://github.com/presentkim-pm/autorejoin/tree/legacy/pmmp-5.44) branch.

### ⚠️ Breaking changes
- Targets [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` (BedrockProtocol 64,
  Bedrock `1.26.60`) and **PHP 8.4+**.
- Distributed as a phar from GitHub Releases instead of Poggit.

### 🔄 Changes
- Bundles [presentkim/remove-plugin-data-folder](https://packagist.org/packages/presentkim/remove-plugin-data-folder) `^2.0` through Composer instead of the Poggit virion.
- `Main` is `final`; the address choice is the public static `Main::resolveAddress()`. The public IP is only looked up when somebody is online.
- A README was added.
- `composer.json` added (Composer is only used for development, testing and bundling libraries); `plugin.yml` has
  `src-namespace-prefix`, and the source files moved from `src/kim/present/autorejoin/` to `src/`.

### 🐛 Fixes
- `Internet::getIP()` returns `false` when it cannot find the public IP, which made `Player::transfer()` throw a `TypeError` while the server was shutting down. Such players are skipped instead (localhost players are still transferred).
