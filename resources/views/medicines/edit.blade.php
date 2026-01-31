<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-3xl text-gray-800">✏️ Edit Obat</h2>
            <a href="{{ route('obat.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-4 py-2 rounded-lg font-semibold transition transform hover:scale-105">← Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($errors->any())
                        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('obat.update', $obat) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label for="nama" class="block text-gray-700 font-bold mb-2">Nama Obat</label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama', $obat->nama) }}" class="w-full px-3 py-2 border border-gray-300 rounded @error('nama') border-red-500 @enderror" required>
                            @error('nama') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="jenis" class="block text-gray-700 font-bold mb-2">Jenis</label>
                            <input type="text" name="jenis" id="jenis" value="{{ old('jenis', $obat->jenis) }}" class="w-full px-3 py-2 border border-gray-300 rounded @error('jenis') border-red-500 @enderror" required>
                            @error('jenis') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="harga" class="block text-gray-700 font-bold mb-2">Harga</label>
                            <input type="number" name="harga" id="harga" value="{{ old('harga', $obat->harga) }}" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded @error('harga') border-red-500 @enderror" required>
                            @error('harga') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="stok" class="block text-gray-700 font-bold mb-2">Stok</label>
                            <input type="number" name="stok" id="stok" value="{{ old('stok', $obat->stok) }}" class="w-full px-3 py-2 border border-gray-300 rounded @error('stok') border-red-500 @enderror" required>
                            @error('stok') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105">💾 Simpan</button>
                            <a href="{{ route('obat.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105">❌ Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
