<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Convert existing 32-hex offline UUIDs to the canonical dashed format.
     */
    public function up(): void
    {
        if (config('azuriom.game') !== 'mc-offline') {
            return;
        }

        $users = DB::table('users')
            ->whereNotNull('game_id')
            ->get(['id', 'game_id']);

        foreach ($users as $user) {
            $uuid = (string) $user->game_id;

            if (preg_match('/^[0-9a-f]{32}$/i', $uuid) !== 1) {
                continue;
            }

            $formatted = sprintf(
                '%s-%s-%s-%s-%s',
                substr($uuid, 0, 8),
                substr($uuid, 8, 4),
                substr($uuid, 12, 4),
                substr($uuid, 16, 4),
                substr($uuid, 20, 12)
            );

            DB::table('users')->where('id', $user->id)->update(['game_id' => $formatted]);
        }
    }

    /**
     * The dashed UUID is the canonical format for the launcher; nothing to revert.
     */
    public function down(): void
    {
        //
    }
};
