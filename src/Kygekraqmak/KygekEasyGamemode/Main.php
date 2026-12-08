<?php

/*
 * A PocketMine-MP plugin to quickly change gamemodes
 * Copyright (C) 2020-2023 Kygekraqmak, KygekTeam
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

declare(strict_types=1);

namespace Kygekraqmak\KygekEasyGamemode;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\GameMode;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\TextFormat as TF;
use thebigcrafter\Hydrogen\Hydrogen;
use function is_null;
use function is_string;
use function str_replace;
use function strtolower;

class Main extends PluginBase {
	private const PREFIX = TF::GREEN . "[KygekEasyGamemode] ";
	private const GAMEMODE_CONFIG_KEYS = [
		"gmds" => "survival",
		"gmdc" => "creative",
		"gmda" => "adventure",
		"gmdsp" => "spectator",
	];

	protected function onEnable() : void {
		$this->saveDefaultConfig();
		Hydrogen::checkForUpdates($this);
	}

	public function onCommand(CommandSender $sender, Command $command, string $label, array $args) : bool {
		switch ($cmd = strtolower($command->getName())) {
			case "gmds":
			case "gmdc":
			case "gmda":
			case "gmdsp":
				$this->changeGamemode($sender, $cmd, $args);
		}
		return true;
	}

	/** @param array<string> $args */
	private function changeGamemode(CommandSender $sender, string $cmd, array $args) : void {
		if (!$sender->hasPermission("kygekeasygmd." . $cmd)) {
			$sender->sendMessage(self::PREFIX . $this->getMessage("NoPermissionMessage"));
			return;
		}

		if (!isset($args[0])) {
			if (!$sender instanceof Player) {
				$sender->sendMessage(self::PREFIX . TF::WHITE . "Usage: /$cmd <player>");
			} else {
				$gamemode = $this->setGamemode($sender, $cmd);
				$sender->sendMessage(self::PREFIX . str_replace("{{gamemode}}", $gamemode, $this->getMessage("SelfChangeGamemodeSuccessfully")));
			}
			return;
		}

		$target = $args[0];
		$player = $this->getServer()->getPlayerByPrefix($target);
		if (is_null($player)) {
			$sender->sendMessage(self::PREFIX . $this->getMessage("PlayerNotFound"));
			return;
		}

		$gamemode = $this->setGamemode($player, $cmd);
		$sender->sendMessage(self::PREFIX . str_replace("{{gamemode}}", $gamemode, str_replace("{{player}}", $player->getName(), $this->getMessage("PlayerChangeGamemodeSuccessfully"))));
		$player->sendMessage(self::PREFIX . str_replace("{{gamemode}}", $gamemode, str_replace("{{player}}", $sender->getName(), $this->getMessage("GamemodeChangedAlert"))));
	}

	private function getMessage(string $key) : string {
		$value = $this->getConfig()->get($key);
		return is_string($value) ? $value : "";
	}

	private function setGamemode(Player $player, string $cmd) : string {
		switch ($cmd) {
			case "gmds":
				$gamemode = GameMode::SURVIVAL();
				break;
			case "gmdc":
				$gamemode = GameMode::CREATIVE();
				break;
			case "gmda":
				$gamemode = GameMode::ADVENTURE();
				break;
			case "gmdsp":
				$gamemode = GameMode::SPECTATOR();
				break;
			default:
				return "";
		}

		$player->setGamemode($gamemode);
		$configKey = self::GAMEMODE_CONFIG_KEYS[$cmd];
		$configuredName = $this->getConfig()->getNested("gamemode-names." . $configKey);
		return is_string($configuredName) && $configuredName !== ""
			? $configuredName
			: $gamemode->getEnglishName();
	}

}
