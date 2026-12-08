<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-start flex-wrap gap-3">
                    <div>
                        <p class="text-sm text-gray-500">{{ $item->kode_barang }}</p>
                        <h3 class="text-2xl font-bold">{{ $item->nama }}</h3>
                        <p class="text-sm text-gray-600">Kategori: {{ $item->category->nama }}</p>
                        <p class="text-sm text-gray-600">Lokasi: {{ $item->lokasi ?? '-' }}</p>
                        @if ($item->keterangan)
                            <p class="text-sm text-gray-600 mt-1">{{ $item->keterangan }}</p>
                        @endif
                    </div>
                    <a href="{{ route('items.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-800 text-sm rounded">&larr; Kembali</a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                    <div class="border rounded p-4">
                        <p class="text-sm text-gray-500">Stok Saat Ini</p>
                        <p class="text-2xl font-bold">{{ $item->stok }} {{ $item->satuan }}</p>
                    </div>
                    <div class="border rounded p-4">
                        <p class="text-sm text-gray-500">Kondisi</p>
                        <p class="text-lg font-semibold">{{ $kondisiList[$item->kondisi] }}</p>
                    </div>
                    <div class="border rounded p-4">
                        <p class="text-sm text-gray-500">Total Masuk</p>
                        <p class="text-2xl font-bold text-green-600">+{{ $totalMasuk }}</p>
                    </div>
                    <div class="border rounded p-4">
                        <p class="text-sm text-gray-500">Total Keluar</p>
                        <p class="text-2xl font-bold text-red-600">-{{ $totalKeluar }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">Riwayat Mutasi</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="p-3">Tanggal</th>
                                <th class="p-3">Jenis</th>
                                <th class="p-3">Jumlah</th>
                                <th class="p-3">Supplier / Tujuan</th>
                                <th class="p-3">Petugas</th>
                                <th class="p-3">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayat as $r)
                                <tr class="border-b">
                                    <td class="p-3">{{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y') }}</td>
                                    <td class="p-3">
                                        <span class="px-2 py-1 rounded text-xs
                                            {{ $r->jenis === 'Masuk' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $r->jenis }}
                                        </span>
                                    </td>
                                    <td class="p-3">{{ $r->jenis === 'Masuk' ? '+' : '-' }}{{ $r->jumlah }}</td>
                                    <td class="p-3">{{ $r->pihak ?? '-' }}</td>
                                    <td class="p-3">{{ $r->petugas }}</td>
                                    <td class="p-3">{{ $r->keterangan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-3 text-center text-gray-500">Belum ada riwayat mutasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>