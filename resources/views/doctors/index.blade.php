<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-3xl text-gray-800 leading-tight">
                👨‍⚕️ Daftar Dokter
            </h2>
            <a href="{{ route('dokter.create') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition transform hover:scale-105">
                + Tambah Dokter
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    ✓ {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-gray-700">
                        <thead class="bg-gradient-to-r from-gray-100 to-gray-50 border-b-2 border-gray-300">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold">No</th>
                                <th class="px-6 py-3 text-left font-semibold">Nama</th>
                                <th class="px-6 py-3 text-left font-semibold">Spesialisasi</th>
                                <th class="px-6 py-3 text-left font-semibold">No SIP</th>
                                <th class="px-6 py-3 text-left font-semibold">No Telepon</th>
                                <th class="px-6 py-3 text-left font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($doctors as $doctor)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 font-medium">{{ $doctor->nama }}</td>
                                    <td class="px-6 py-4">{{ $doctor->spesialisasi }}</td>
                                    <td class="px-6 py-4">{{ $doctor->nomor_sip }}</td>
                                    <td class="px-6 py-4">{{ $doctor->nomor_telepon }}</td>
                                    <td class="px-6 py-4 space-x-2">
                                        <a href="{{ route('dokter.show', $doctor) }}" class="text-blue-600 hover:text-blue-900 font-semibold">👁️ Lihat</a>
                                        <a href="{{ route('dokter.edit', $doctor) }}" class="text-yellow-600 hover:text-yellow-900 font-semibold">✏️ Edit</a>
                                        <form method="POST" action="{{ route('dokter.destroy', $doctor) }}" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-semibold" onclick="return confirm('Yakin ingin menghapus dokter ini?')">🗑️ Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">📋 Tidak ada dokter</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
