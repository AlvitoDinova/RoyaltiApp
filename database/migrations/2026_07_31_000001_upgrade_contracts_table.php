<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Upgrade the contracts table for Sprint 4.
     * ADDITIVE only — does not drop any existing columns.
     */
    public function up(): void
    {
        // STEP 1: Normalize existing status values BEFORE touching the enum column
        // Change to VARCHAR first to safely migrate data
        DB::statement("ALTER TABLE `contracts` MODIFY `status` VARCHAR(20) NOT NULL DEFAULT 'Draft'");
        DB::table('contracts')->where('status', 'active')->update(['status' => 'Active']);
        DB::table('contracts')->where('status', 'pending')->update(['status' => 'Draft']);
        DB::table('contracts')->where('status', 'expired')->update(['status' => 'Expired']);

        // STEP 2: Now safely convert to the new enum
        DB::statement("ALTER TABLE `contracts` MODIFY `status` ENUM('Draft','Active','Expired','Terminated') NOT NULL DEFAULT 'Draft'");

        // STEP 3: Add new columns
        Schema::table('contracts', function (Blueprint $table) {
            if (!Schema::hasColumn('contracts', 'asset_id')) {
                $table->foreignId('asset_id')
                      ->nullable()
                      ->after('composer_id')
                      ->constrained('song_assets')
                      ->onDelete('set null');
            }
            if (!Schema::hasColumn('contracts', 'contract_type')) {
                $table->string('contract_type')->default('Exclusive')->after('contract_number');
            }
            if (!Schema::hasColumn('contracts', 'royalty_percentage')) {
                $table->decimal('royalty_percentage', 5, 2)->default(0)->after('contract_type');
            }
            if (!Schema::hasColumn('contracts', 'minimum_guarantee')) {
                $table->decimal('minimum_guarantee', 15, 2)->nullable()->after('royalty_percentage');
            }
            if (!Schema::hasColumn('contracts', 'notes')) {
                $table->text('notes')->nullable()->after('minimum_guarantee');
            }
            if (!Schema::hasColumn('contracts', 'created_by')) {
                $table->string('created_by')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('contracts', 'updated_by')) {
                $table->string('updated_by')->nullable()->after('created_by');
            }
            if (!Schema::hasColumn('contracts', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $cols = ['asset_id', 'contract_type', 'royalty_percentage', 'minimum_guarantee',
                     'notes', 'created_by', 'updated_by'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('contracts', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
        DB::statement("ALTER TABLE `contracts` MODIFY `status` ENUM('active','pending','expired') NOT NULL DEFAULT 'active'");
    }
};
