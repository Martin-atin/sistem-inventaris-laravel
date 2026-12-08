<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Stok') }}
        </h2>
    </x-slot>

    <style>
        @media print {
            nav, header, .no-print { display: none !important; }
            body { background: #fff !important; }
            .print-area { box-shadow: none !important; }
        }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 print-area">

                <form method="GET" action="{{ route('reports.stock') }}" class="no-print mb-4 flex flex-wrap gap-2">
                    <select name="category_id" class="border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                                {{ $category->nama }}
                            </option>
                        @endforeach
                    </select>

                    <select name="kondisi" class="border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">Semua Kondisi</option>
                        @foreach ($kondisiList as $value => $label)
                            <option value="{{ $value }}" @selected(request('kondisi') == $value)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <select name="stok" class="border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">Semua Stok</option>
                        <option value="menipis" @selected(request('stok') == 'menipis')>Stok Menipis (≤ 5)</option>
                    </select>

                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded">Tampilkan</button>
                    <a href="{{ route('reports.stock') }}" class="px-4 py-2 bg-gray-200 text-gray-800 text-sm rounded">Reset</a>
                    <a href="{{ route('reports.stock.csv', request()->query()) }}"
                       class="px-4 py-2 bg-green-600 text-white text-sm rounded">Ekspor CSV</a>
                    <button type="button" onclick="window.print()"
                            class="px-4 py-2 bg-gray-800 text-white text-sm rounded">Cetak / PDF</button>
                </form>

                <div class="mb-4">
                    <h3 class="text-lg font-bold">Laporan Stok Barang</h3>
                    <p class="text-sm text-gray-600">Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
                </div>

                <table class="w-full text-left text-sm border">
                    <thead>
                        <tr class="border-b bg-gray-50">
                            <th class="p-2 border">No</th>
                            <th class="p-2 border">Kode</th>
                            <th class="p-2 border">Nama</th>
                            <th class="p-2 border">Kategori</th>
                            <th class="p-2 border">Stok</th>
                            <th class="p-2 border">Kondisi</th>
                            <th class="p-2 border">Lokasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td class="p-2 border">{{ $loop->iteration }}</td>
                                <td class="p-2 border">{{ $item->kode_barang }}</td>
                                <td class="p-2 border">{{ $item->nama }}</td>
                                <td class="p-2 border">{{ $item->category->nama }}</td>
                                <td class="p-2 border">{{ $item->stok }} {{ $item->satuan }}</td>
                                <td class="p-2 border">{{ $kondisiList[$item->kondisi] }}</td>
                                <td class="p-2 border">{{ $item->lokasi ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-3 text-center text-gray-500">Tidak ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="font-bold bg-gray-50">
                            <td colspan="4" class="p-2 border text-right">Total stok</td>
                            <td colspan="3" class="p-2 border">{{ $totalStok }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>