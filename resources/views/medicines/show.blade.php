<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-3xl text-gray-800">👁️ Detail Obat</h2>
            <a href="{{ route('obat.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-4 py-2 rounded-lg font-semibold transition transform hover:scale-105">← Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nama Obat</label>
                        <p class="text-gray-700">{{ $obat->nama }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Jenis</label>
                        <p class="text-gray-700">{{ $obat->jenis }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Harga</label>
                        <p class="text-gray-700">Rp{{ number_format($obat->harga, 2, ',', '.') }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Stok</label>
                        <p class="text-gray-700">
                            @if($obat->stok > 10)
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full font-semibold">✓ {{ $obat->stok }} pcs</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full font-semibold">{{ $obat->stok }} pcs</span>
                            @endif
                        </p>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('obat.edit', $obat) }}" class="bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105">✏️ Edit</a>
                        <a href="{{ route('obat.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105">← Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
