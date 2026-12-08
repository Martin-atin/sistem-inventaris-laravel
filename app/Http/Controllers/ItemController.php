<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public const KONDISI = [
        'baik' => 'Baik',
        'rusak_ringan' => 'Rusak Ringan',
        'rusak_berat' => 'Rusak Berat',
    ];

    public function index(Request $request)
    {
        $items = Item::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('kode_barang', 'like', "%{$search}%");
                });
            })
            ->when($request->category_id, fn ($query, $id) => $query->where('category_id', $id))
            ->when($request->kondisi, fn ($query, $kondisi) => $query->where('kondisi', $kondisi))
            ->orderBy('kode_barang')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('nama')->get();
        $kondisiList = self::KONDISI;

        return view('items.index', compact('items', 'categories', 'kondisiList'));
    }

    public function show(Item $item)
    {
        $item->load('category');

        $masuk = $item->stockIns()->with('user')->get()->map(fn ($r) => (object) [
            'tanggal' => $r->tanggal,
            'jenis' => 'Masuk',
            'jumlah' => $r->jumlah,
            'pihak' => $r->supplier,
            'petugas' => $r->user->name,
            'keterangan' => $r->keterangan,
            'dibuat' => $r->created_at,
        ]);

        $keluar = $item->stockOuts()->with('user')->get()->map(fn ($r) => (object) [
            'tanggal' => $r->tanggal,
            'jenis' => 'Keluar',
            'jumlah' => $r->jumlah,
            'pihak' => $r->tujuan,
            'petugas' => $r->user->name,
            'keterangan' => $r->keterangan,
            'dibuat' => $r->created_at,
        ]);

        $riwayat = $masuk->concat($keluar)
            ->sortByDesc(fn ($r) => $r->tanggal . ' ' . $r->dibuat)
            ->values();

        $totalMasuk = $masuk->sum('jumlah');
        $totalKeluar = $keluar->sum('jumlah');
        $kondisiList = self::KONDISI;

        return view('items.show', compact('item', 'riwayat', 'totalMasuk', 'totalKeluar', 'kondisiList'));
    }

    public function create()
    {
        $categories = Category::orderBy('nama')->get();
        $kondisiList = self::KONDISI;

        return view('items.create', compact('categories', 'kondisiList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'kode_barang' => 'required|string|max:50|unique:items,kode_barang',
            'nama' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        Item::create($data);

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Item $item)
    {
        $categories = Category::orderBy('nama')->get();
        $kondisiList = self::KONDISI;

        return view('items.edit', compact('item', 'categories', 'kondisiList'));
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'kode_barang' => 'required|string|max:50|unique:items,kode_barang,' . $item->id,
            'nama' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $item->update($data);

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}