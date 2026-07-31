<?php

namespace Database\Seeders;

use App\Models\Composer;
use Illuminate\Database\Seeder;

class ComposerSeeder extends Seeder
{
    public function run(): void
    {
        $composers = [
            ['full_name' => 'Ahmad Dhani Prasetyo', 'stage_name' => 'Ahmad Dhani', 'email' => 'dhani@dewa19.id', 'phone' => '081234567001', 'city' => 'Jakarta Selatan', 'country' => 'Indonesia', 'bank_name' => 'BCA', 'bank_account_number' => '1234567890', 'bank_account_holder' => 'Ahmad Dhani P.', 'status' => 'Active'],
            ['full_name' => 'Melliana Cessy Goeslaw', 'stage_name' => 'Melly Goeslaw', 'email' => 'melly@potret.id', 'phone' => '081234567002', 'city' => 'Bandung', 'country' => 'Indonesia', 'bank_name' => 'Mandiri', 'bank_account_number' => '9876543210', 'bank_account_holder' => 'Melliana C Goeslaw', 'status' => 'Active'],
            ['full_name' => 'Eross Candra', 'stage_name' => 'Eross Sheila On 7', 'email' => 'eross@sheilaon7.com', 'phone' => '081234567003', 'city' => 'Yogyakarta', 'country' => 'Indonesia', 'bank_name' => 'BNI', 'bank_account_number' => '5544332211', 'bank_account_holder' => 'Eross Candra', 'status' => 'Active'],
            ['full_name' => 'Yovie Widianto', 'stage_name' => 'Yovie Widianto', 'email' => 'yovie@kahitna.com', 'phone' => '081234567004', 'city' => 'Jakarta Pusat', 'country' => 'Indonesia', 'bank_name' => 'BCA', 'bank_account_number' => '1122334455', 'bank_account_holder' => 'Yovie Widianto', 'status' => 'Active'],
            ['full_name' => 'Bebi Romeo (Virdy Megan)', 'stage_name' => 'Bebi Romeo', 'email' => 'bebi@romeo.id', 'phone' => '081234567005', 'city' => 'Jakarta Barat', 'country' => 'Indonesia', 'bank_name' => 'BRI', 'bank_account_number' => '6677889900', 'bank_account_holder' => 'Virdy Megan', 'status' => 'Active'],
            ['full_name' => 'Andra Junaidi Ramadhan', 'stage_name' => 'Andra Ramadhan', 'email' => 'andra@dewa19.id', 'phone' => '081234567006', 'city' => 'Surabaya', 'country' => 'Indonesia', 'bank_name' => 'BCA', 'bank_account_number' => '2233445566', 'bank_account_holder' => 'Andra Junaidi', 'status' => 'Active'],
            ['full_name' => 'Giring Ganesha Djumaryo', 'stage_name' => 'Giring Ganesha', 'email' => 'giring@nidji.id', 'phone' => '081234567007', 'city' => 'Jakarta Timur', 'country' => 'Indonesia', 'bank_name' => 'CIMB Niaga', 'bank_account_number' => '7788990011', 'bank_account_holder' => 'Giring Ganesha D', 'status' => 'Active'],
            ['full_name' => 'Nazril Irham', 'stage_name' => 'Ariel Noah', 'email' => 'ariel@noah.id', 'phone' => '081234567008', 'city' => 'Bandung', 'country' => 'Indonesia', 'bank_name' => 'BCA', 'bank_account_number' => '3344556677', 'bank_account_holder' => 'Nazril Irham', 'status' => 'Active'],
            ['full_name' => 'Satriyo Yudi Wahono', 'stage_name' => 'Piyu Padi', 'email' => 'piyu@padi.id', 'phone' => '081234567009', 'city' => 'Surabaya', 'country' => 'Indonesia', 'bank_name' => 'Mandiri', 'bank_account_number' => '4455667788', 'bank_account_holder' => 'Satriyo Yudi W', 'status' => 'Active'],
            ['full_name' => 'Muhammad Tulus', 'stage_name' => 'Tulus', 'email' => 'management@situlus.com', 'phone' => '081234567010', 'city' => 'Bandung', 'country' => 'Indonesia', 'bank_name' => 'BCA', 'bank_account_number' => '5566778899', 'bank_account_holder' => 'Muhammad Tulus', 'status' => 'Active'],
            ['full_name' => 'Raisa Andriana', 'stage_name' => 'Raisa', 'email' => 'contact@raisa.id', 'phone' => '081234567011', 'city' => 'Jakarta Selatan', 'country' => 'Indonesia', 'bank_name' => 'BCA', 'bank_account_number' => '6677889900', 'bank_account_holder' => 'Raisa Andriana', 'status' => 'Active'],
            ['full_name' => 'Isyana Sarasvati', 'stage_name' => 'Isyana Sarasvati', 'email' => 'isyana@redrose.id', 'phone' => '081234567012', 'city' => 'Bandung', 'country' => 'Indonesia', 'bank_name' => 'BSI', 'bank_account_number' => '7788990011', 'bank_account_holder' => 'Isyana Sarasvati', 'status' => 'Active'],
            ['full_name' => 'Judika Nalon Abadi Sihotang', 'stage_name' => 'Judika', 'email' => 'management@judika.com', 'phone' => '081234567013', 'city' => 'Medan', 'country' => 'Indonesia', 'bank_name' => 'Mandiri', 'bank_account_number' => '8899001122', 'bank_account_holder' => 'Judika NA Sihotang', 'status' => 'Active'],
            ['full_name' => 'Afgansyah Reza', 'stage_name' => 'Afgan', 'email' => 'contact@afgan.id', 'phone' => '081234567014', 'city' => 'Jakarta Selatan', 'country' => 'Indonesia', 'bank_name' => 'BCA', 'bank_account_number' => '9900112233', 'bank_account_holder' => 'Afgansyah Reza', 'status' => 'Active'],
            ['full_name' => 'Rizki Rahmahadian Pamungkas', 'stage_name' => 'Pamungkas', 'email' => 'maspam@parapam.com', 'phone' => '081234567015', 'city' => 'Jakarta Selatan', 'country' => 'Indonesia', 'bank_name' => 'BCA', 'bank_account_number' => '1011121314', 'bank_account_holder' => 'Rizki Rahmahadian', 'status' => 'Active'],
            ['full_name' => 'Daniel Baskara Putra', 'stage_name' => 'Hindia', 'email' => 'baskara@hindia.id', 'phone' => '081234567016', 'city' => 'Jakarta Selatan', 'country' => 'Indonesia', 'bank_name' => 'Bank Jago', 'bank_account_number' => '2021222324', 'bank_account_holder' => 'Daniel Baskara P', 'status' => 'Active'],
            ['full_name' => 'Nadin Amizah', 'stage_name' => 'Nadin Amizah', 'email' => 'nadin@cakecaine.id', 'phone' => '081234567017', 'city' => 'Bandung', 'country' => 'Indonesia', 'bank_name' => 'BCA', 'bank_account_number' => '3031323334', 'bank_account_holder' => 'Nadin Amizah', 'status' => 'Active'],
            ['full_name' => 'Salmantyo Ashrizky Priadi', 'stage_name' => 'Sal Priadi', 'email' => 'sal@salpriadi.com', 'phone' => '081234567018', 'city' => 'Malang', 'country' => 'Indonesia', 'bank_name' => 'Permata', 'bank_account_number' => '4041424344', 'bank_account_holder' => 'Salmantyo Ashrizky', 'status' => 'Active'],
            ['full_name' => 'Kunto Aji Wibisono', 'stage_name' => 'Kunto Aji', 'email' => 'kunto@aji.id', 'phone' => '081234567019', 'city' => 'Yogyakarta', 'country' => 'Indonesia', 'bank_name' => 'BCA', 'bank_account_number' => '5051525354', 'bank_account_holder' => 'Kunto Aji W', 'status' => 'Inactive'],
            ['full_name' => 'Deni Setiawan', 'stage_name' => 'Denny Caknan', 'email' => 'denny@caknan.com', 'phone' => '081234567020', 'city' => 'Ngawi', 'country' => 'Indonesia', 'bank_name' => 'BRI', 'bank_account_number' => '6061626364', 'bank_account_holder' => 'Deni Setiawan', 'status' => 'Inactive'],
        ];

        foreach ($composers as $data) {
            Composer::create($data);
        }
    }
}
