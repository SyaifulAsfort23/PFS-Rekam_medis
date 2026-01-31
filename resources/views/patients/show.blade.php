<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-3xl text-gray-800">👁️ Detail Pasien</h2>
            <a href="{{ route('pasien.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-4 py-2 rounded-lg font-semibold transition transform hover:scale-105">← Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                        <p class="text-gray-700">{{ $pasien->nama }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Usia</label>
                        <p class="text-gray-700">{{ $pasien->usia }} tahun</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Jenis Kelamin</label>
                        <p class="text-gray-700">{{ $pasien->jenis_kelamin }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Alamat</label>
                        <p class="text-gray-700">{{ $pasien->alamat }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nomor Telepon</label>
                        <p class="text-gray-700">{{ $pasien->nomor_telepon }}</p>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('pasien.edit', $pasien) }}" class="bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105">✏️ Edit</a>
                        <a href="{{ route('pasien.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105">← Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
