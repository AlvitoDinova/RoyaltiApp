<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ComposerSeeder::class,
            SongAssetSeeder::class,
            ContractSeeder::class,
            InvoiceSeeder::class,
            RoyaltySeeder::class,
        ]);
    }
}
