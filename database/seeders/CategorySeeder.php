<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Elektronik', 'deskripsi' => 'Perangkat elektronik dan aksesorisnya'],
            ['nama' => 'Alat Tulis', 'deskripsi' => 'Perlengkapan tulis dan kantor'],
            ['nama' => 'Furniture', 'deskripsi' => 'Meja, kursi, lemari, dan sejenisnya'],
            ['nama' => 'Peralatan Kebersihan', 'deskripsi' => 'Sapu, pel, pembersih, dan sejenisnya'],
        ];

        foreach ($data as $row) {
            Category::updateOrCreate(['nama' => $row['nama']], $row);
        }
    }
}