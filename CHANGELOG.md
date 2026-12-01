# Changelog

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
