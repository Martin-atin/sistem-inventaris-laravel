<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Catat Barang Keluar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('stock-outs.store') }}" method="POST">
                    @csrf

                    <div>
                        <x-input-label for="item_id" value="Barang" />
                        <select id="item_id" name="item_id" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">-- Pilih Barang --</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}" @selected(old('item_id') == $item->id)>
                                    {{ $item->kode_barang }} - {{ $item->nama }} (stok: {{ $item->stok }} {{ $item->satuan }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('item_id')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="tanggal" value="Tanggal Keluar" />
                        <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full"
                                      :value="old('tanggal', date('Y-m-d'))" required />
                        <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="jumlah" value="Jumlah" />
                        <x-text-input id="jumlah" name="jumlah" type="number" min="1" class="mt-1 block w-full"
                                      :value="old('jumlah')" required />
                        <x-input-error :messages="$errors->get('jumlah')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="tujuan" value="Tujuan / Penerima" />
                        <x-text-input id="tujuan" name="tujuan" type="text" class="mt-1 block w-full"
                                      :value="old('tujuan')" />
                        <x-input-error :messages="$errors->get('tujuan')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="keterangan" value="Keterangan" />
                        <textarea id="keterangan" name="keterangan" rows="3"
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('keterangan') }}</textarea>
                        <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                    </div>

                    <div class="mt-6 flex gap-3">
                        <x-primary-button>Simpan</x-primary-button>
                        <a href="{{ route('stock-outs.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 text-xs uppercase font-semibold rounded-md">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>