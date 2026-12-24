<?php

namespace Azuriom\Plugin\AuthFix\Games;

use Azuriom\Games\Minecraft\MinecraftOfflineGame;

/**
 * Offline Minecraft game bridge returning canonical dashed UUIDs.
 *
 * The core MinecraftOfflineGame strips dashes with Str::remove('-', $uuid);
 * launchers expect the standard 8-4-4-4-12 format, so this subclass keeps
 * the UUID produced by uuid3(OfflinePlayer:<name>) intact.
 */
class FixedMinecraftOfflineGame extends MinecraftOfflineGame
{
    public function getUserUniqueId(string $name): ?string
    {
        $uuid = parent::getUserUniqueId($name);

        if ($uuid === null || preg_match('/^[0-9a-f]{32}$/i', $uuid) !== 1) {
            return $uuid;
        }

        return sprintf(
            '%s-%s-%s-%s-%s',
            substr($uuid, 0, 8),
            substr($uuid, 8, 4),
            substr($uuid, 12, 4),
            substr($uuid, 16, 4),
            substr($uuid, 20, 12)
        );
    }
}
