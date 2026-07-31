<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Make the 'isrc' column nullable so Song Assets without an ISRC code can be stored.
     * The original migration created it as string NOT NULL UNIQUE.
     */
    public function up(): void
    {
        // Use raw SQL to avoid needing doctrine/dbal for ->change()
        DB::statement('ALTER TABLE `song_assets` MODIFY `isrc` VARCHAR(255) NULL DEFAULT NULL');
    }

    public function down(): void
    {
        // Revert: make not nullable again (only safe if all records have isrc values)
        DB::statement('ALTER TABLE `song_assets` MODIFY `isrc` VARCHAR(255) NOT NULL');
    }
};
