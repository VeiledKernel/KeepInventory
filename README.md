# KeepInventory

A lightweight PocketMine-MP 5 plugin that keeps a player's inventory after death when the player has the required permission.

## Requirements

- PocketMine-MP 5.x
- PHP 8.1 or newer, as required by PocketMine-MP 5

## Installation

1. Download the plugin PHAR from Poggit.
2. Place it in the server's `plugins` directory.
3. Restart the server.

## Permission

| Permission | Default | Description |
| --- | --- | --- |
| `keepinventory.true` | Operator | Keeps the player's inventory after death. |

Players without the permission lose their inventory normally. The plugin does not change experience-point loss.

## Building

Poggit-CI is configured to build the plugin from the `main` branch.

## License

This project is licensed under the GNU General Public License v3.0 or later. See `LICENSE` for details.
