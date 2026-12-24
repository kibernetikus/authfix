<?php

namespace Azuriom\Plugin\AuthFix\Games;

use Azuriom\Games\Minecraft\MinecraftOfflineGame;
use Azuriom\Plugin\AuthFix\Support\OfflineUuid;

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

        return OfflineUuid::toDashed($uuid) ?? $uuid;
    }
}
