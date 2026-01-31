<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-3xl text-gray-800">👁️ Detail Rekam Medis</h2>
            <a href="{{ route('rekam-medis.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-4 py-2 rounded-lg font-semibold transition transform hover:scale-105">← Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(!$medicalRecord)
                        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                            <p class="font-bold">⚠️ Error!</p>
                            <p>Rekam medis tidak ditemukan.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Nama Pasien</label>
                                <p class="text-gray-700">
                                    @if($medicalRecord->patient)
                                        {{ $medicalRecord->patient->nama }}
                                    @else
                                        <span class="text-red-500">Pasien tidak ditemukan</span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Dokter</label>
                                <p class="text-gray-700">
                                    @if($medicalRecord->doctor)
                                        {{ $medicalRecord->doctor->nama }} ({{ $medicalRecord->doctor->spesialisasi }})
                                    @else
                                        <span class="text-red-500">Dokter tidak ditemukan</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Tanggal Pemeriksaan</label>
                                <p class="text-gray-700">
                                    @if($medicalRecord->tgl_pemeriksaan)
                                        {{ $medicalRecord->tgl_pemeriksaan->format('d-m-Y') }}
                                    @else
                                        <span class="text-red-500">-</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Keluhan</label>
                            <p class="text-gray-700 bg-gray-50 p-3 rounded">{{ $medicalRecord->keluhan ?? '-' }}</p>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Diagnosa</label>
                            <p class="text-gray-700 bg-gray-50 p-3 rounded">{{ $medicalRecord->diagnosa ?? '-' }}</p>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Obat-obatan yang Diberikan</label>
                            @if($medicalRecord->medicines && $medicalRecord->medicines->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="w-full border-collapse">
                                        <thead class="bg-gradient-to-r from-purple-100 to-purple-50 border-b-2 border-purple-300">
                                            <tr>
                                                <th class="border border-gray-300 px-4 py-2 text-left">No</th>
                                                <th class="border border-gray-300 px-4 py-2 text-left">Nama Obat</th>
                                                <th class="border border-gray-300 px-4 py-2 text-left">Jenis</th>
                                                <th class="border border-gray-300 px-4 py-2 text-left">Dosis</th>
                                                <th class="border border-gray-300 px-4 py-2 text-left">Harga</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200">
                                            @foreach($medicalRecord->medicines as $medicine)
                                                <tr class="hover:bg-gray-50 transition">
                                                    <td class="border border-gray-300 px-4 py-2">{{ $loop->iteration }}</td>
                                                    <td class="border border-gray-300 px-4 py-2">{{ $medicine->nama }}</td>
                                                    <td class="border border-gray-300 px-4 py-2">{{ $medicine->jenis }}</td>
                                                    <td class="border border-gray-300 px-4 py-2">{{ $medicine->pivot->dosis ?? '-' }}</td>
                                                    <td class="border border-gray-300 px-4 py-2">Rp{{ number_format($medicine->harga, 2, ',', '.') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-gray-700 italic">Tidak ada obat yang diberikan</p>
                            @endif
                        </div>

                        <div class="flex gap-2">
                            @if($medicalRecord->id)
                                <a href="{{ route('rekam-medis.edit', $medicalRecord) }}" class="bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105">✏️ Edit</a>
                            @else
                                <button disabled class="bg-gradient-to-r from-yellow-300 to-yellow-400 text-white font-bold py-2 px-4 rounded cursor-not-allowed opacity-50">✏️ Edit</button>
                            @endif
                            <a href="{{ route('rekam-medis.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105">← Kembali</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
