<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-3xl text-gray-800">✏️ Edit Pasien</h2>
            <a href="{{ route('pasien.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-4 py-2 rounded-lg font-semibold transition transform hover:scale-105">← Kembali</a>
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

                    <form action="{{ route('pasien.update', $pasien) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label for="nama" class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama', $pasien->nama) }}" class="w-full px-3 py-2 border border-gray-300 rounded @error('nama') border-red-500 @enderror" required>
                            @error('nama') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="usia" class="block text-gray-700 font-bold mb-2">Usia (tahun)</label>
                            <input type="number" name="usia" id="usia" value="{{ old('usia', $pasien->usia) }}" class="w-full px-3 py-2 border border-gray-300 rounded @error('usia') border-red-500 @enderror" required>
                            @error('usia') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="jenis_kelamin" class="block text-gray-700 font-bold mb-2">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="jenis_kelamin" class="w-full px-3 py-2 border border-gray-300 rounded @error('jenis_kelamin') border-red-500 @enderror" required>
                                <option value="Laki-laki" {{ old('jenis_kelamin', $pasien->jenis_kelamin) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $pasien->jenis_kelamin) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="alamat" class="block text-gray-700 font-bold mb-2">Alamat</label>
                            <textarea name="alamat" id="alamat" class="w-full px-3 py-2 border border-gray-300 rounded @error('alamat') border-red-500 @enderror" required>{{ old('alamat', $pasien->alamat) }}</textarea>
                            @error('alamat') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="nomor_telepon" class="block text-gray-700 font-bold mb-2">Nomor Telepon</label>
                            <input type="text" name="nomor_telepon" id="nomor_telepon" value="{{ old('nomor_telepon', $pasien->nomor_telepon) }}" class="w-full px-3 py-2 border border-gray-300 rounded @error('nomor_telepon') border-red-500 @enderror" required>
                            @error('nomor_telepon') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105">💾 Simpan</button>
                            <a href="{{ route('pasien.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105">❌ Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
