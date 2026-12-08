<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('items.store') }}" method="POST">
                    @csrf

                    @include('items._form')

                    <div class="mt-6 flex gap-3">
                        <x-primary-button>Simpan</x-primary-button>
                        <a href="{{ route('items.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 text-xs uppercase font-semibold rounded-md">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>