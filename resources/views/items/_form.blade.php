<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    <div>
        <x-input-label for="kode_barang" value="Kode Barang" />
        <x-text-input id="kode_barang" name="kode_barang" type="text" class="mt-1 block w-full"
                      :value="old('kode_barang', $item->kode_barang ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('kode_barang')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="nama" value="Nama Barang" />
        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full"
                      :value="old('nama', $item->nama ?? '')" required />
        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="category_id" value="Kategori" />
        <select id="category_id" name="category_id" required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $item->category_id ?? '') == $category->id)>
                    {{ $category->nama }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="kondisi" value="Kondisi" />
        <select id="kondisi" name="kondisi" required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            @foreach ($kondisiList as $value => $label)
                <option value="{{ $value }}"
                    @selected(old('kondisi', $item->kondisi ?? 'baik') == $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('kondisi')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="stok" value="Stok Awal" />
        <x-text-input id="stok" name="stok" type="number" min="0" class="mt-1 block w-full"
                      :value="old('stok', $item->stok ?? 0)" required />
        <x-input-error :messages="$errors->get('stok')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="satuan" value="Satuan" />
        <x-text-input id="satuan" name="satuan" type="text" class="mt-1 block w-full"
                      :value="old('satuan', $item->satuan ?? 'pcs')" required />
        <x-input-error :messages="$errors->get('satuan')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <x-input-label for="lokasi" value="Lokasi Penyimpanan" />
        <x-text-input id="lokasi" name="lokasi" type="text" class="mt-1 block w-full"
                      :value="old('lokasi', $item->lokasi ?? '')" />
        <x-input-error :messages="$errors->get('lokasi')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <x-input-label for="keterangan" value="Keterangan" />
        <textarea id="keterangan" name="keterangan" rows="3"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('keterangan', $item->keterangan ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
    </div>
</div>