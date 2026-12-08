<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockOutController extends Controller
{
    public function index(Request $request)
    {
        $stockOuts = StockOut::with(['item', 'user'])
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

        return view('stock_outs.index', compact('stockOuts'));
    }

    public function create()
    {
        $items = Item::where('stok', '>', 0)->orderBy('nama')->get();

        return view('stock_outs.create', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:items,id',
            'tanggal' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'tujuan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($data, $request) {
            $item = Item::whereKey($data['item_id'])->lockForUpdate()->first();

            if ($data['jumlah'] > $item->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => "Jumlah melebihi stok. Stok {$item->nama} saat ini: {$item->stok} {$item->satuan}.",
                ]);
            }

            StockOut::create($data + ['user_id' => $request->user()->id]);

            $item->decrement('stok', $data['jumlah']);
        });

        return redirect()->route('stock-outs.index')
            ->with('success', 'Barang keluar berhasil dicatat, stok berkurang.');
    }

    public function destroy(StockOut $stockOut)
    {
        DB::transaction(function () use ($stockOut) {
            $stockOut->item->increment('stok', $stockOut->jumlah);
            $stockOut->delete();
        });

        return redirect()->route('stock-outs.index')
            ->with('success', 'Catatan barang keluar dihapus, stok dikembalikan.');
    }
}