<!-- PROJECT BADGES -->
<div align="center">

![Version][version-badge]
[![Stars][stars-badge]][stars-url]
[![License][license-badge]][license-url]

</div>


<!-- PROJECT LOGO -->
<br />
<div align="center">
  <h3>AutoRejoin</h3>
  <p align="center">
    A plugin that automatically transfers players back to this server when the server closes! (axolotl-pm/PocketMine-MP 5.x)

[Contact to me][author-discord] · [Report a bug][issues-url] · [Request a feature][issues-url]

  </p>
</div>


<!-- ABOUT THE PROJECT -->

### Overview

When the server is stopped or restarted, players are normally kicked back to the main menu and have to join again by hand.
This plugin transfers every online player to this server's own address while it shuts down, so their client reconnects as soon as the server is back.

- Players are transferred to the `address` in `config.yml`. Set it to the domain or proxy address players use to join.
- Without an `address`, players connected through `127.0.0.1` are transferred back to `127.0.0.1` and the others to
  the public IP of the machine. The public IP is looked up in the background when the server starts; when it is unknown
  (no internet access), only the localhost players are transferred.
- Right before the transfer each player sees a title in their own language (English and Korean are built in, see
  `resources/locale`): "Server is restarting" and "You will be reconnected automatically in a moment". The server waits
  `notice-seconds` (2 by default) for it, because the client leaves the moment it gets the transfer packet and would
  never show it. Players that are not transferred (no address to send them to) see nothing.
- [HotPluginReload](https://github.com/presentkim-pm/HotPluginReload) relies on this plugin to bring players back after
  it restarts the server.
- No commands or permissions.

---

### Configuration

`plugin_data/AutoRejoin/config.yml`

```yaml
# The address players are transferred back to. Empty uses the public IP of this machine.
address: ""
# [int] The port players are transferred back to. 0 uses the server port.
port: 0
# The title shown to players right before they are transferred. Empty uses the messages translated into each player's
# language (resources/locale), a custom text is shown as it is.
message: ""
# [float: seconds] How long the server waits, with the title on the players' screens, before it transfers them.
# 0 transfers at once (the title is then gone before the client can show it). The maximum is 10.
notice-seconds: 2
```

A `message` you changed in an older version is still used, as the title. The old default
(`§cServer is restarting, please wait...`) counts as not set, so it is translated now.

---

### Installation & Requirements

- **Server**
  - [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` or higher (`plugin.yml` `api: [5.51.0]`),
    which uses BedrockProtocol 64 (Bedrock `1.26.60`).
  - PHP `8.4` or higher.
- **Installation**
  - Download `AutoRejoin.phar` from [GitHub Releases][releases-url] and place it into your server's `plugins` directory.
  - Restart the server; the plugin will load automatically according to `plugin.yml`.
- **Old versions**
  - The version for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) `5.x` (up to `5.44`,
    Poggit releases) is kept on the [`legacy/pmmp-5.44`](https://github.com/presentkim-pm/autorejoin/tree/legacy/pmmp-5.44) branch.
- **Development**
  - `composer install` then `composer test` runs the PHPUnit tests.

---

### License

Distributed under the **LGPL 3.0**. See [LICENSE][license-url] for more information

-----

[author-discord]: https://discordapp.com/users/345772340279508993

[version-badge]: https://img.shields.io/github/v/release/presentkim-pm/autorejoin?display_name=tag&style=for-the-badge&label=VERSION

[release-badge]: https://img.shields.io/github/downloads/presentkim-pm/autorejoin/total?style=for-the-badge&label=GITHUB%20

[stars-badge]: https://img.shields.io/github/stars/presentkim-pm/autorejoin.svg?style=for-the-badge

[license-badge]: https://img.shields.io/github/license/presentkim-pm/autorejoin.svg?style=for-the-badge

[stars-url]: https://github.com/presentkim-pm/autorejoin/stargazers

[releases-url]: https://github.com/presentkim-pm/autorejoin/releases

[issues-url]: https://github.com/presentkim-pm/autorejoin/issues

[license-url]: https://github.com/presentkim-pm/autorejoin/blob/main/LICENSE

