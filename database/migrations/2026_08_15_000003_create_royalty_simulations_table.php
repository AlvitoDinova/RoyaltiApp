<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for royalty_simulations table.
     */
    public function up(): void
    {
        Schema::create('royalty_simulations', function (Blueprint $table) {
            $table->id();
            $table->string('simulation_number', 50)->unique();
            $table->foreignId('composer_id')->constrained('composers')->cascadeOnDelete();
            $table->foreignId('song_asset_id')->constrained('song_assets')->cascadeOnDelete();
            $table->foreignId('contract_id')->nullable()->constrained('contracts')->nullOnDelete();
            $table->string('platform', 100)->default('Spotify');
            $table->decimal('gross_amount', 15, 2)->default(0);
            $table->decimal('platform_fee_percentage', 5, 2)->default(0);
            $table->decimal('platform_fee_amount', 15, 2)->default(0);
            $table->decimal('net_amount', 15, 2)->default(0);
            $table->decimal('royalty_percentage', 5, 2)->default(0);
            $table->decimal('estimated_royalty', 15, 2)->default(0);
            $table->date('simulation_date');
            $table->text('notes')->nullable();
            $table->string('created_by')->nullable()->default('Admin');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('royalty_simulations');
    }
};
