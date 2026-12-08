<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockOut;

class DashboardController extends Controller
{
    public function index()
    {
        $totalJenis = Item::count();
        $totalStok = Item::sum('stok');
        $stokMenipis = Item::with('category')->where('stok', '<=', 5)->orderBy('stok')->get();
        $barangRusak = Item::with('category')->whereIn('kondisi', ['rusak_ringan', 'rusak_berat'])->get();

        $masukBulanIni = StockIn::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)->sum('jumlah');
        $keluarBulanIni = StockOut::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)->sum('jumlah');

        $kondisiList = ItemController::KONDISI;

        return view('dashboard', compact(
            'totalJenis', 'totalStok', 'stokMenipis', 'barangRusak',
            'masukBulanIni', 'keluarBulanIni', 'kondisiList'
        ));
    }
}