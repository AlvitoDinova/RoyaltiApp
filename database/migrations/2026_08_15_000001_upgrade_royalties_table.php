<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Sprint 6 – Additive upgrade for royalties table.
     * Adds new columns, expands status enum, backfills existing records.
     * Does NOT drop or recreate the table.
     */
    public function up(): void
    {
        // 1. Add new columns
        Schema::table('royalties', function (Blueprint $table) {
            $table->string('royalty_number', 50)->nullable()->unique()->after('id');
            $table->foreignId('contract_id')->nullable()->constrained('contracts')->nullOnDelete()->after('invoice_id');
            $table->decimal('platform_fee', 15, 2)->default(0)->after('net_amount');
            $table->decimal('royalty_percentage', 5, 2)->default(0)->after('platform_fee');
            $table->decimal('royalty_amount', 15, 2)->default(0)->after('royalty_percentage');
            $table->date('period_start')->nullable()->after('earned_date');
            $table->date('period_end')->nullable()->after('period_start');
            $table->text('notes')->nullable()->after('status');
            $table->softDeletes()->after('updated_at');
        });

        // 2. Expand status enum: processed,pending → Pending,Waiting Approval,Paid,Cancelled
        DB::statement("ALTER TABLE royalties MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'Pending'");

        // 3. Map existing status values
        DB::table('royalties')->where('status', 'processed')->update(['status' => 'Paid']);
        DB::table('royalties')->where('status', 'pending')->update(['status' => 'Pending']);

        // 4. Backfill royalty_number for existing records (ROY-YYYY-XXXX)
        $year = date('Y');
        $royalties = DB::table('royalties')->orderBy('id')->get(['id']);
        foreach ($royalties as $index => $r) {
            $number = sprintf('ROY-%d-%04d', $year, $index + 1);
            DB::table('royalties')->where('id', $r->id)->update([
                'royalty_number'    => $number,
                'royalty_amount'    => DB::raw('net_amount'),
                'platform_fee'     => 0,
                'royalty_percentage'=> 0,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore original status values
        DB::table('royalties')->where('status', 'Paid')->update(['status' => 'processed']);
        DB::table('royalties')->where('status', 'Pending')->update(['status' => 'pending']);
        DB::table('royalties')->where('status', 'Waiting Approval')->update(['status' => 'pending']);
        DB::table('royalties')->where('status', 'Cancelled')->update(['status' => 'pending']);

        DB::statement("ALTER TABLE royalties MODIFY COLUMN status ENUM('processed','pending') NOT NULL DEFAULT 'processed'");

        Schema::table('royalties', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn([
                'royalty_number', 'contract_id', 'platform_fee',
                'royalty_percentage', 'royalty_amount',
                'period_start', 'period_end', 'notes',
            ]);
        });
    }
};
