<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-3xl text-gray-800 leading-tight">
                📋 Daftar Rekam Medis
            </h2>
            <a href="{{ route('rekam-medis.create') }}" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-6 py-2 rounded-lg font-semibold transition transform hover:scale-105">
                + Tambah Rekam Medis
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
                                <th class="px-6 py-3 text-left font-semibold">Pasien</th>
                                <th class="px-6 py-3 text-left font-semibold">Dokter</th>
                                <th class="px-6 py-3 text-left font-semibold">Tanggal</th>
                                <th class="px-6 py-3 text-left font-semibold">Keluhan</th>
                                <th class="px-6 py-3 text-left font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($medicalRecords as $record)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 font-medium">{{ $record->patient->nama }}</td>
                                    <td class="px-6 py-4">{{ $record->doctor->nama }}</td>
                                    <td class="px-6 py-4">{{ $record->tgl_pemeriksaan->format('d-m-Y') }}</td>
                                    <td class="px-6 py-4">{{ Str::limit($record->keluhan, 30) }}</td>
                                    <td class="px-6 py-4 space-x-2">
                                        <a href="{{ route('rekam-medis.show', $record) }}" class="text-blue-600 hover:text-blue-900 font-semibold">👁️ Lihat</a>
                                        <a href="{{ route('rekam-medis.edit', $record) }}" class="text-yellow-600 hover:text-yellow-900 font-semibold">✏️ Edit</a>
                                        <form method="POST" action="{{ route('rekam-medis.destroy', $record) }}" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-semibold" onclick="return confirm('Yakin ingin menghapus rekam medis ini?')">🗑️ Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">📋 Tidak ada rekam medis</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
