# KygekEasyGamemode

[![Build](https://github.com/thebigcrafter/KygekEasyGamemode/actions/workflows/build.yml/badge.svg?branch=main)](https://github.com/thebigcrafter/KygekEasyGamemode/actions/workflows/build.yml)
[![Latest release](https://img.shields.io/github/v/release/thebigcrafter/KygekEasyGamemode)](https://github.com/thebigcrafter/KygekEasyGamemode/releases)
[![Downloads](https://img.shields.io/github/downloads/thebigcrafter/KygekEasyGamemode/total)](https://github.com/thebigcrafter/KygekEasyGamemode/releases)
[![License](https://img.shields.io/github/license/thebigcrafter/KygekEasyGamemode)](LICENSE)
[![Discord](https://img.shields.io/discord/1087729577004122112?label=Discord&color=5865F2&logo=discord)](https://discord.gg/PykBfE2TZ9)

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
- Customizable message.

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
