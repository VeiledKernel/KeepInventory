<?php

declare(strict_types=1);

/*
 * KeepInventory
 * Copyright (C) Dvaelin
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

namespace Dvaelin\KeepInventory;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerDeathEvent;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\TextFormat;

final class KeepInventory extends PluginBase implements Listener{
	private const PERMISSION_KEEP_INVENTORY = "keepinventory.true";

	protected function onEnable() : void{
		$this->getServer()->getPluginManager()->registerEvents($this, $this);
	}

	public function onPlayerDeath(PlayerDeathEvent $event) : void{
		$player = $event->getPlayer();
		$keepInventory = $player->hasPermission(self::PERMISSION_KEEP_INVENTORY);

		$event->setKeepInventory($keepInventory);
		$player->sendMessage($keepInventory
			? TextFormat::BOLD . TextFormat::GRAY . "> " . TextFormat::RESET . TextFormat::GREEN . "Your inventory has been kept."
			: TextFormat::BOLD . TextFormat::GRAY . "> " . TextFormat::RESET . TextFormat::RED . "Your inventory has been lost."
		);
	}
}
