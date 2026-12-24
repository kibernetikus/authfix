<?php

namespace Azuriom\Plugin\AuthFix\Support;

use Illuminate\Support\Facades\DB;

class OfflineUuid
{
    /**
     * Format a 32-character hex UUID with dashes, or return null for any other value.
     */
    public static function toDashed(?string $uuid): ?string
    {
        if ($uuid === null || preg_match('/^[0-9a-f]{32}$/i', $uuid) !== 1) {
            return null;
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

    /**
     * Convert existing 32-character offline UUIDs to the dashed format.
     *
     * @return int The number of converted users.
     */
    public static function migrateExistingToDashed(): int
    {
        if (config('azuriom.game') !== 'mc-offline') {
            return 0;
        }

        $converted = 0;

        DB::table('users')
            ->whereNotNull('game_id')
            ->chunkById(200, function ($users) use (&$converted): void {
                foreach ($users as $user) {
                    $dashed = self::toDashed((string) $user->game_id);

                    if ($dashed === null) {
                        continue;
                    }

                    DB::table('users')->where('id', $user->id)->update(['game_id' => $dashed]);
                    $converted++;
                }
            });

        return $converted;
    }
}
