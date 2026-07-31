<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('song_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('composer_id')->constrained('composers')->onDelete('cascade');
            $table->string('title');
            $table->string('isrc')->unique();
            $table->string('genre')->default('Pop');
            $table->date('release_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('song_assets');
    }
};
