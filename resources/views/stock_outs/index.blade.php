<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Barang Keluar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="mb-4 flex flex-wrap gap-3 items-end justify-between">
                    <a href="{{ route('stock-outs.create') }}"
                       class="inline-block px-4 py-2 bg-gray-800 text-white text-sm rounded hover:bg-gray-700">
                        + Catat Barang Keluar
                    </a>

                    <form method="GET" action="{{ route('stock-outs.index') }}" class="flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari nama / kode barang..."
                               class="border-gray-300 rounded-md shadow-sm text-sm">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded">Cari</button>
                        <a href="{{ route('stock-outs.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 text-sm rounded">Reset</a>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="p-3">No</th>
                                <th class="p-3">Tanggal</th>
                                <th class="p-3">Barang</th>
                                <th class="p-3">Jumlah</th>
                                <th class="p-3">Tujuan</th>
                                <th class="p-3">Petugas</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($stockOuts as $row)
                                <tr class="border-b">
                                    <td class="p-3">{{ $stockOuts->firstItem() + $loop->index }}</td>
                                    <td class="p-3">{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                                    <td class="p-3">{{ $row->item->kode_barang }} - {{ $row->item->nama }}</td>
                                    <td class="p-3">-{{ $row->jumlah }} {{ $row->item->satuan }}</td>
                                    <td class="p-3">{{ $row->tujuan ?? '-' }}</td>
                                    <td class="p-3">{{ $row->user->name }}</td>
                                    <td class="p-3">
                                        @if (auth()->user()->role === 'admin')
                                            <form action="{{ route('stock-outs.destroy', $row) }}" method="POST"
                                                  onsubmit="return confirm('Hapus catatan ini? Stok akan dikembalikan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded text-xs">Hapus</button>
                                            </form>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-3 text-center text-gray-500">Belum ada catatan barang keluar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $stockOuts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>