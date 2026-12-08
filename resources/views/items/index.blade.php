<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="mb-4 flex flex-wrap gap-3 items-end justify-between">
                    @if (auth()->user()->role === 'admin')
                        <div class="flex gap-2">
                            <a href="{{ route('items.create') }}"
                               class="inline-block px-4 py-2 bg-gray-800 text-white text-sm rounded hover:bg-gray-700">
                                + Tambah Barang
                            </a>
                            <a href="{{ route('categories.create') }}"
                               class="inline-block px-4 py-2 bg-gray-600 text-white text-sm rounded hover:bg-gray-500">
                                + Tambah Kategori
                            </a>
                        </div>
                    @else
                        <span></span>
                    @endif

                    <form method="GET" action="{{ route('items.index') }}" class="flex flex-wrap gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari nama / kode..."
                               class="border-gray-300 rounded-md shadow-sm text-sm">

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
                                <option value="{{ $value }}" @selected(request('kondisi') == $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded">Filter</button>
                        <a href="{{ route('items.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 text-sm rounded">Reset</a>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="p-3">No</th>
                                <th class="p-3">Kode</th>
                                <th class="p-3">Nama</th>
                                <th class="p-3">Kategori</th>
                                <th class="p-3">Stok</th>
                                <th class="p-3">Kondisi</th>
                                <th class="p-3">Lokasi</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                                <tr class="border-b">
                                    <td class="p-3">{{ $items->firstItem() + $loop->index }}</td>
                                    <td class="p-3">{{ $item->kode_barang }}</td>
                                    <td class="p-3">{{ $item->nama }}</td>
                                    <td class="p-3">{{ $item->category->nama }}</td>
                                    <td class="p-3">{{ $item->stok }} {{ $item->satuan }}</td>
                                    <td class="p-3">
                                        @php
                                            $warna = match ($item->kondisi) {
                                                'baik' => 'bg-green-100 text-green-800',
                                                'rusak_ringan' => 'bg-yellow-100 text-yellow-800',
                                                'rusak_berat' => 'bg-red-100 text-red-800',
                                            };
                                        @endphp
                                        <span class="px-2 py-1 rounded text-xs {{ $warna }}">
                                            {{ $kondisiList[$item->kondisi] }}
                                        </span>
                                    </td>
                                    <td class="p-3">{{ $item->lokasi ?? '-' }}</td>
                                    <td class="p-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('items.show', $item) }}"
                                               class="px-3 py-1 bg-indigo-600 text-white rounded text-xs">Detail</a>

                                            @if (auth()->user()->role === 'admin')
                                                <a href="{{ route('items.edit', $item) }}"
                                                   class="px-3 py-1 bg-yellow-500 text-white rounded text-xs">Edit</a>

                                                <form action="{{ route('items.destroy', $item) }}" method="POST"
                                                      onsubmit="return confirm('Yakin hapus barang ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="px-3 py-1 bg-red-600 text-white rounded text-xs">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="p-3 text-center text-gray-500">Belum ada barang.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $items->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>