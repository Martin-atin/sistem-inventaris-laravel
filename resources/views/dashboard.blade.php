<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-indigo-600 text-white sm:rounded-lg p-6">
                <h3 class="text-xl font-bold">Selamat datang, {{ Auth::user()->name }}!</h3>
                <p class="text-sm text-indigo-100 mt-1">
                    {{ now()->translatedFormat('l, d F Y') }} &middot;
                    Anda masuk sebagai {{ Auth::user()->role === 'admin' ? 'Admin' : 'Staf' }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Jenis Barang</p>
                    <p class="text-3xl font-bold">{{ $totalJenis }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Stok</p>
                    <p class="text-3xl font-bold">{{ $totalStok }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Masuk Bulan Ini</p>
                    <p class="text-3xl font-bold text-green-600">+{{ $masukBulanIni }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Keluar Bulan Ini</p>
                    <p class="text-3xl font-bold text-red-600">-{{ $keluarBulanIni }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <h3 class="font-semibold mb-3">Stok Menipis (≤ 5)</h3>
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="p-2">Barang</th>
                                <th class="p-2">Kategori</th>
                                <th class="p-2">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($stokMenipis as $item)
                                <tr class="border-b">
                                    <td class="p-2">{{ $item->nama }}</td>
                                    <td class="p-2">{{ $item->category->nama }}</td>
                                    <td class="p-2 text-red-600 font-semibold">{{ $item->stok }} {{ $item->satuan }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="p-2 text-gray-500">Semua stok aman.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <h3 class="font-semibold mb-3">Barang Rusak</h3>
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="p-2">Barang</th>
                                <th class="p-2">Kondisi</th>
                                <th class="p-2">Lokasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($barangRusak as $item)
                                <tr class="border-b">
                                    <td class="p-2">{{ $item->nama }}</td>
                                    <td class="p-2">
                                        <span class="px-2 py-1 rounded text-xs
                                            {{ $item->kondisi === 'rusak_berat' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ $kondisiList[$item->kondisi] }}
                                        </span>
                                    </td>
                                    <td class="p-2">{{ $item->lokasi ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="p-2 text-gray-500">Tidak ada barang rusak.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('stock-ins.create') }}" class="px-4 py-2 bg-green-600 text-white text-sm rounded">+ Barang Masuk</a>
                <a href="{{ route('stock-outs.create') }}" class="px-4 py-2 bg-red-600 text-white text-sm rounded">+ Barang Keluar</a>
                <a href="{{ route('reports.stock') }}" class="px-4 py-2 bg-gray-800 text-white text-sm rounded">Laporan Stok</a>
            </div>
        </div>
    </div>
</x-app-layout>