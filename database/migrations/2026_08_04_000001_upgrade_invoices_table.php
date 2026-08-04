<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // STEP 1: Normalize existing status values safely BEFORE altering enum column
        DB::statement("ALTER TABLE `invoices` MODIFY `status` VARCHAR(20) NOT NULL DEFAULT 'Draft'");
        DB::table('invoices')->where('status', 'paid')->update(['status' => 'Paid']);
        DB::table('invoices')->where('status', 'unpaid')->update(['status' => 'Unpaid']);
        DB::table('invoices')->where('status', 'pending')->update(['status' => 'Draft']);
        DB::table('invoices')->where('status', 'cancelled')->update(['status' => 'Cancelled']);

        // STEP 2: Convert status to capitalized ENUM ['Draft', 'Unpaid', 'Paid', 'Cancelled']
        DB::statement("ALTER TABLE `invoices` MODIFY `status` ENUM('Draft', 'Unpaid', 'Paid', 'Cancelled') NOT NULL DEFAULT 'Draft'");

        // STEP 3: Add new required columns additively
        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'contract_id')) {
                $table->foreignId('contract_id')
                      ->nullable()
                      ->after('composer_id')
                      ->constrained('contracts')
                      ->onDelete('set null');
            }

            if (!Schema::hasColumn('invoices', 'ppn')) {
                $table->decimal('ppn', 15, 2)->default(0)->after('amount');
            }

            if (!Schema::hasColumn('invoices', 'pph')) {
                $table->decimal('pph', 15, 2)->default(0)->after('ppn');
            }

            if (!Schema::hasColumn('invoices', 'grand_total')) {
                $table->decimal('grand_total', 15, 2)->default(0)->after('pph');
            }

            if (!Schema::hasColumn('invoices', 'notes')) {
                $table->text('notes')->nullable()->after('status');
            }

            if (!Schema::hasColumn('invoices', 'created_by')) {
                $table->string('created_by')->nullable()->after('notes');
            }

            if (!Schema::hasColumn('invoices', 'updated_by')) {
                $table->string('updated_by')->nullable()->after('created_by');
            }

            if (!Schema::hasColumn('invoices', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'contract_id')) {
                $table->dropForeign(['contract_id']);
                $table->dropColumn('contract_id');
            }
            if (Schema::hasColumn('invoices', 'ppn')) {
                $table->dropColumn(['ppn', 'pph', 'grand_total', 'notes', 'created_by', 'updated_by', 'deleted_at']);
            }
        });
    }
};
