<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    public function index(Request $request)
    {
        $stockIns = StockIn::with(['item', 'user'])
            ->when($request->search, function ($query, $search) {
                $query->whereHas('item', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('kode_barang', 'like', "%{$search}%");
                });
            })
            ->latest('tanggal')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('stock_ins.index', compact('stockIns'));
    }

    public function create()
    {
        $items = Item::orderBy('nama')->get();

        return view('stock_ins.create', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:items,id',
            'tanggal' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'supplier' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($data, $request) {
            StockIn::create($data + ['user_id' => $request->user()->id]);

            Item::whereKey($data['item_id'])->increment('stok', $data['jumlah']);
        });

        return redirect()->route('stock-ins.index')
            ->with('success', 'Barang masuk berhasil dicatat, stok bertambah.');
    }

    public function destroy(StockIn $stockIn)
    {
        $item = $stockIn->item;

        if ($item->stok < $stockIn->jumlah) {
            return redirect()->route('stock-ins.index')
                ->with('error', 'Tidak bisa dihapus: stok saat ini lebih kecil dari jumlah yang masuk (barang sudah keluar).');
        }

        DB::transaction(function () use ($stockIn, $item) {
            $item->decrement('stok', $stockIn->jumlah);
            $stockIn->delete();
        });

        return redirect()->route('stock-ins.index')
            ->with('success', 'Catatan barang masuk dihapus, stok dikembalikan.');
    }
}