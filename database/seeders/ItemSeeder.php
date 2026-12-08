<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $elektronik = Category::where('nama', 'Elektronik')->first()->id;
        $alatTulis  = Category::where('nama', 'Alat Tulis')->first()->id;
        $furniture  = Category::where('nama', 'Furniture')->first()->id;
        $kebersihan = Category::where('nama', 'Peralatan Kebersihan')->first()->id;

        $data = [
            ['category_id' => $elektronik, 'kode_barang' => 'BRG-001', 'nama' => 'Laptop Asus', 'satuan' => 'unit', 'stok' => 10, 'kondisi' => 'baik', 'lokasi' => 'Gudang A'],
            ['category_id' => $elektronik, 'kode_barang' => 'BRG-002', 'nama' => 'Proyektor Epson', 'satuan' => 'unit', 'stok' => 3, 'kondisi' => 'rusak_ringan', 'lokasi' => 'Gudang A'],
            ['category_id' => $alatTulis,  'kode_barang' => 'BRG-003', 'nama' => 'Pulpen Hitam', 'satuan' => 'pcs', 'stok' => 100, 'kondisi' => 'baik', 'lokasi' => 'Rak B1'],
            ['category_id' => $alatTulis,  'kode_barang' => 'BRG-004', 'nama' => 'Kertas HVS A4', 'satuan' => 'rim', 'stok' => 5, 'kondisi' => 'baik', 'lokasi' => 'Rak B2'],
            ['category_id' => $furniture,  'kode_barang' => 'BRG-005', 'nama' => 'Kursi Kantor', 'satuan' => 'unit', 'stok' => 20, 'kondisi' => 'baik', 'lokasi' => 'Gudang B'],
            ['category_id' => $furniture,  'kode_barang' => 'BRG-006', 'nama' => 'Meja Lipat', 'satuan' => 'unit', 'stok' => 2, 'kondisi' => 'rusak_berat', 'lokasi' => 'Gudang B'],
            ['category_id' => $kebersihan, 'kode_barang' => 'BRG-007', 'nama' => 'Sapu Lantai', 'satuan' => 'pcs', 'stok' => 15, 'kondisi' => 'baik', 'lokasi' => 'Gudang C'],
        ];

        foreach ($data as $row) {
            Item::updateOrCreate(['kode_barang' => $row['kode_barang']], $row);
        }
    }
}