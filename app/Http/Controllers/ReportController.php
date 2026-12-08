<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function query(Request $request)
    {
        return Item::with('category')
            ->when($request->category_id, fn ($q, $id) => $q->where('category_id', $id))
            ->when($request->kondisi, fn ($q, $k) => $q->where('kondisi', $k))
            ->when($request->stok === 'menipis', fn ($q) => $q->where('stok', '<=', 5))
            ->orderBy('kode_barang');
    }

    public function stock(Request $request)
    {
        $items = $this->query($request)->get();
        $categories = Category::orderBy('nama')->get();
        $kondisiList = ItemController::KONDISI;
        $totalStok = $items->sum('stok');

        return view('reports.stock', compact('items', 'categories', 'kondisiList', 'totalStok'));
    }

    public function stockCsv(Request $request)
    {
        $items = $this->query($request)->get();
        $kondisiList = ItemController::KONDISI;

        return response()->streamDownload(function () use ($items, $kondisiList) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // agar Excel membaca UTF-8
            fputcsv($out, ['No', 'Kode', 'Nama', 'Kategori', 'Stok', 'Satuan', 'Kondisi', 'Lokasi']);

            foreach ($items as $i => $item) {
                fputcsv($out, [
                    $i + 1,
                    $item->kode_barang,
                    $item->nama,
                    $item->category->nama,
                    $item->stok,
                    $item->satuan,
                    $kondisiList[$item->kondisi],
                    $item->lokasi,
                ]);
            }

            fclose($out);
        }, 'laporan-stok-' . date('Ymd') . '.csv', ['Content-Type' => 'text/csv']);
    }
}