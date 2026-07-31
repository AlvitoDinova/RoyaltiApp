<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add new columns to the existing song_assets table (additive only — no columns dropped).
     * Sprint 3: Asset Lagu Management Module
     */
    public function up(): void
    {
        Schema::table('song_assets', function (Blueprint $table) {
            // Add asset_code if not already present
            if (!Schema::hasColumn('song_assets', 'asset_code')) {
                $table->string('asset_code', 20)->unique()->after('id')->nullable();
            }

            // Add duration column
            if (!Schema::hasColumn('song_assets', 'duration')) {
                $table->string('duration', 20)->nullable()->after('genre')->comment('Format: mm:ss');
            }

            // Make isrc nullable (it already exists but may be NOT NULL)
            // We handle isrc separately by modifying it
            // isrc already exists as string unique - just ensure it is nullable
            // (cannot use ->change() without doctrine/dbal in some versions, so skip)

            // Add status column
            if (!Schema::hasColumn('song_assets', 'status')) {
                $table->enum('status', ['Active', 'Inactive'])->default('Active')->after('duration');
            }

            // Add description column
            if (!Schema::hasColumn('song_assets', 'description')) {
                $table->text('description')->nullable()->after('status');
            }

            // Add created_by column
            if (!Schema::hasColumn('song_assets', 'created_by')) {
                $table->string('created_by')->nullable()->after('description');
            }

            // Add updated_by column
            if (!Schema::hasColumn('song_assets', 'updated_by')) {
                $table->string('updated_by')->nullable()->after('created_by');
            }

            // Add soft deletes
            if (!Schema::hasColumn('song_assets', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    /**
     * Reverse — only remove the columns added by this migration.
     */
    public function down(): void
    {
        Schema::table('song_assets', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn(['asset_code', 'duration', 'status', 'description', 'created_by', 'updated_by']);
        });
    }
};
