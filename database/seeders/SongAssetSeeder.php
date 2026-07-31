<?php

namespace Database\Seeders;

use App\Models\Composer;
use App\Models\SongAsset;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class SongAssetSeeder extends Seeder
{
    /**
     * Seed 50 realistic song assets linked to existing composers.
     */
    public function run(): void
    {
        $composerIds = Composer::pluck('id')->toArray();

        if (empty($composerIds)) {
            $this->command->warn('No composers found. Please seed composers first.');
            return;
        }

        $songs = [
            ['title' => 'Cinta Tak Harus Memiliki', 'genre' => 'Pop',      'duration' => '4:32', 'release_date' => '2010-05-15'],
            ['title' => 'Manusia Biasa',             'genre' => 'Pop',      'duration' => '3:58', 'release_date' => '2011-03-20'],
            ['title' => 'Separuh Aku',               'genre' => 'Pop',      'duration' => '4:11', 'release_date' => '2009-08-10'],
            ['title' => 'Melukis Senja',             'genre' => 'Pop',      'duration' => '3:45', 'release_date' => '2018-11-22'],
            ['title' => 'Seberkas Sinar',            'genre' => 'Pop',      'duration' => '4:05', 'release_date' => '2012-06-30'],
            ['title' => 'Kamu Adalah',               'genre' => 'Pop',      'duration' => '3:30', 'release_date' => '2020-01-14'],
            ['title' => 'Batas',                     'genre' => 'Pop',      'duration' => '3:52', 'release_date' => '2019-07-08'],
            ['title' => 'Ruang Sendiri',             'genre' => 'Pop',      'duration' => '4:18', 'release_date' => '2021-03-03'],
            ['title' => 'Hidup Adalah Perjuangan',   'genre' => 'Rock',     'duration' => '5:10', 'release_date' => '2005-04-17'],
            ['title' => 'Garuda Di Dadaku',          'genre' => 'Rock',     'duration' => '4:47', 'release_date' => '2009-06-05'],
            ['title' => 'Laskar Pelangi',            'genre' => 'Rock',     'duration' => '4:22', 'release_date' => '2008-10-01'],
            ['title' => 'Badai Pasti Berlalu',       'genre' => 'Rock',     'duration' => '4:55', 'release_date' => '1977-01-01'],
            ['title' => 'Senja di Batas Kota',       'genre' => 'Jazz',     'duration' => '5:38', 'release_date' => '2015-09-12'],
            ['title' => 'Hujan di Kaca Jendela',     'genre' => 'Jazz',     'duration' => '6:14', 'release_date' => '2017-02-14'],
            ['title' => 'Kota Tua',                  'genre' => 'Jazz',     'duration' => '5:02', 'release_date' => '2014-08-08'],
            ['title' => 'Jalan Terjal',              'genre' => 'Hip Hop',  'duration' => '3:22', 'release_date' => '2022-05-10'],
            ['title' => 'Kota Metropolitan',         'genre' => 'Hip Hop',  'duration' => '3:48', 'release_date' => '2021-11-25'],
            ['title' => 'Mimpi Besar',               'genre' => 'Hip Hop',  'duration' => '3:15', 'release_date' => '2023-01-18'],
            ['title' => 'Cinta Pertama',             'genre' => 'R&B',      'duration' => '4:07', 'release_date' => '2013-02-14'],
            ['title' => 'Malam Ini',                 'genre' => 'R&B',      'duration' => '3:55', 'release_date' => '2016-12-24'],
            ['title' => 'Bintang Di Surga',          'genre' => 'R&B',      'duration' => '4:30', 'release_date' => '2003-06-15'],
            ['title' => 'Bunga Mawar Merah',         'genre' => 'Dangdut',  'duration' => '4:15', 'release_date' => '2010-03-08'],
            ['title' => 'Rindu Kampung Halaman',     'genre' => 'Dangdut',  'duration' => '3:50', 'release_date' => '2008-07-17'],
            ['title' => 'Oplosan',                   'genre' => 'Dangdut',  'duration' => '4:20', 'release_date' => '2012-09-15'],
            ['title' => 'Jangan Salah Menilai',      'genre' => 'Dangdut',  'duration' => '3:40', 'release_date' => '2015-04-01'],
            ['title' => 'Tanah Airku',               'genre' => 'Classical','duration' => '3:28', 'release_date' => '1927-01-01'],
            ['title' => 'Indonesia Pusaka',          'genre' => 'Classical','duration' => '3:12', 'release_date' => '1949-01-01'],
            ['title' => 'Rayuan Pulau Kelapa',       'genre' => 'Classical','duration' => '2:58', 'release_date' => '1944-01-01'],
            ['title' => 'Kebangkitan',               'genre' => 'Other',    'duration' => '4:02', 'release_date' => '2020-05-20'],
            ['title' => 'Harapan Terakhir',          'genre' => 'Other',    'duration' => '3:37', 'release_date' => '2022-08-30'],
            ['title' => 'Langit dan Bumi',           'genre' => 'Pop',      'duration' => '4:45', 'release_date' => '2023-03-10'],
            ['title' => 'Terbang Tinggi',            'genre' => 'Pop',      'duration' => '3:20', 'release_date' => '2024-01-08'],
            ['title' => 'Hati yang Luka',            'genre' => 'R&B',      'duration' => '4:00', 'release_date' => '2019-09-09'],
            ['title' => 'Cakrawala',                 'genre' => 'Jazz',     'duration' => '5:52', 'release_date' => '2018-05-05'],
            ['title' => 'Warna Warni Dunia',         'genre' => 'Pop',      'duration' => '3:42', 'release_date' => '2022-11-11'],
            ['title' => 'Rindu Setengah Mati',       'genre' => 'Pop',      'duration' => '4:12', 'release_date' => '2023-07-15'],
            ['title' => 'Satu Nama Tetap Di Hati',   'genre' => 'Pop',      'duration' => '4:28', 'release_date' => '2012-10-24'],
            ['title' => 'Sendiri',                   'genre' => 'Rock',     'duration' => '4:50', 'release_date' => '2000-02-20'],
            ['title' => 'Dua Insan',                 'genre' => 'Pop',      'duration' => '3:35', 'release_date' => '2024-04-14'],
            ['title' => 'Kenangan Manis',            'genre' => 'Dangdut',  'duration' => '3:55', 'release_date' => '2016-06-01'],
            ['title' => 'Pesisir Pantai',            'genre' => 'Classical','duration' => '4:08', 'release_date' => '2011-08-17'],
            ['title' => 'Negeri Di Awan',            'genre' => 'Pop',      'duration' => '4:22', 'release_date' => '2003-08-12'],
            ['title' => 'Semua Tentang Kita',        'genre' => 'Rock',     'duration' => '5:05', 'release_date' => '2007-04-23'],
            ['title' => 'Luka Lama',                 'genre' => 'R&B',      'duration' => '3:48', 'release_date' => '2025-01-10'],
            ['title' => 'Bukit Tinggi',              'genre' => 'Jazz',     'duration' => '6:01', 'release_date' => '2020-10-15'],
            ['title' => 'Derap Langkah',             'genre' => 'Hip Hop',  'duration' => '3:28', 'release_date' => '2024-08-08'],
            ['title' => 'Pulang',                    'genre' => 'Pop',      'duration' => '4:18', 'release_date' => '2023-12-25'],
            ['title' => 'Teman Hidup',               'genre' => 'Pop',      'duration' => '3:57', 'release_date' => '2025-02-14'],
            ['title' => 'Kangen',                    'genre' => 'Pop',      'duration' => '4:02', 'release_date' => '2006-09-01'],
            ['title' => 'Takut',                     'genre' => 'Other',    'duration' => '3:45', 'release_date' => '2024-06-20'],
        ];

        foreach ($songs as $index => $song) {
            $assetNumber = $index + 1;

            SongAsset::create([
                'asset_code'   => sprintf('AST-%05d', $assetNumber),
                'composer_id'  => $composerIds[array_rand($composerIds)],
                'title'        => $song['title'],
                'genre'        => $song['genre'],
                'duration'     => $song['duration'],
                'release_date' => $song['release_date'],
                'status'       => ($assetNumber % 7 === 0) ? 'Inactive' : 'Active',
                'isrc'         => null,
                'description'  => null,
                'created_by'   => 'Seeder',
                'updated_by'   => 'Seeder',
                'created_at'   => Carbon::now()->subDays(rand(30, 400)),
                'updated_at'   => Carbon::now()->subDays(rand(0, 30)),
            ]);
        }

        $this->command->info('✅  SongAssetSeeder: ' . count($songs) . ' song assets seeded.');
    }
}
