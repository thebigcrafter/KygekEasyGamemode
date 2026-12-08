# KygekEasyGamemode

[![Build](https://github.com/thebigcrafter/KygekEasyGamemode/actions/workflows/build.yml/badge.svg?branch=main)](https://github.com/thebigcrafter/KygekEasyGamemode/actions/workflows/build.yml)
[![Latest release](https://img.shields.io/github/v/release/thebigcrafter/KygekEasyGamemode)](https://github.com/thebigcrafter/KygekEasyGamemode/releases)
[![Downloads](https://img.shields.io/github/downloads/thebigcrafter/KygekEasyGamemode/total)](https://github.com/thebigcrafter/KygekEasyGamemode/releases)
[![License](https://img.shields.io/github/license/thebigcrafter/KygekEasyGamemode)](LICENSE)
[![Discord](https://img.shields.io/discord/1087729577004122112?label=Discord&color=5865F2&logo=discord)](https://discord.gg/PykBfE2TZ9)

> [!IMPORTANT]
> Since version `3.0.3`, thebigcrafter's KygekEasyGamemode plugin is tailored mainly to work with the [Axolotl-PM](https://github.com/axolotl-pm/PocketMine-MP) server software. Plugin support on other post-PMMP forks are not guaranteed nor endorsed by thebigcrafter; if you would like to expand support into other post-PMMP forks, consider forking the [*`PM5-PMMP`*](https://github.com/thebigcrafter/KygekEasyGamemode/tree/pm5-pmmp) branch (which will bring you back to the original PMMP 5 version) into a new repository.

## Requirements

- PHP 8.4.
- Axolotl-PM API 5.0.0 minimum, with compatibility checked through PocketMine-MP release 5.52.0.

# 📖 About

A PocketMine-MP API 5 plugin for quickly changing between gamemodes. It is
maintained by thebigcrafter and is useful for servers where operators switch
gamemodes frequently.

# 🧩 Features

- Works in console.
- Invalid player name detection.
- Customizable messages and localized gamemode names through `config.yml`.

# ⬇️ Installation

1. Download a release from [GitHub Releases](https://github.com/thebigcrafter/KygekEasyGamemode/releases). Use an older release only when investigating a compatibility issue.
2. Put the KygekEasyGamemode.phar file to the plugins folder.
3. Restart Axolotl-PM.
4. Done!

# 🚢 Other Versions
- [Nukkit](https://github.com/KygekTeam/KygekEasyGamemode-Nukkit) 

# 🧪 Build and test

The build process uses [DevTools](https://github.com/AxolotlBucketLabs/DevTools) to package
and validate the plugin PHAR. Development checks use Composer, PHPStan and
PHP-CS-Fixer:

    composer install
    composer analyse
    vendor/bin/php-cs-fixer check --diff

The packaged plugin must retain plugin.yml, resources/ and the PHP source under
src/.

# ⚖️ License
Licensed under the [GNU General Public License v3.0](LICENSE).
