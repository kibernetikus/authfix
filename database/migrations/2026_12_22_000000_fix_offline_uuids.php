<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Offline UUID conversion is now opt-in and performed from the plugin settings.
     */
    public function up(): void
    {
        //
    }

    /**
     * The dashed UUID is the canonical format for the launcher; nothing to revert.
     */
    public function down(): void
    {
        //
    }
};
