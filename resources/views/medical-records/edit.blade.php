<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-3xl text-gray-800">✏️ Edit Rekam Medis</h2>
            <a href="{{ route('rekam-medis.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-4 py-2 rounded-lg font-semibold transition transform hover:scale-105">← Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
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

                    <form action="{{ route('rekam-medis.update', $medicalRecord) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label for="patient_id" class="block text-gray-700 font-bold mb-2">Pasien</label>
                            <select name="patient_id" id="patient_id" class="w-full px-3 py-2 border border-gray-300 rounded @error('patient_id') border-red-500 @enderror" required>
                                @foreach($patients as $patient)
                                    <option value="{{ $patient->id }}" {{ old('patient_id', $medicalRecord->patient_id) == $patient->id ? 'selected' : '' }}>{{ $patient->nama }}</option>
                                @endforeach
                            </select>
                            @error('patient_id') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="doctor_id" class="block text-gray-700 font-bold mb-2">Dokter</label>
                            <select name="doctor_id" id="doctor_id" class="w-full px-3 py-2 border border-gray-300 rounded @error('doctor_id') border-red-500 @enderror" required>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" {{ old('doctor_id', $medicalRecord->doctor_id) == $doctor->id ? 'selected' : '' }}>{{ $doctor->nama }} ({{ $doctor->spesialisasi }})</option>
                                @endforeach
                            </select>
                            @error('doctor_id') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="tgl_pemeriksaan" class="block text-gray-700 font-bold mb-2">Tanggal Pemeriksaan</label>
                            <input type="date" name="tgl_pemeriksaan" id="tgl_pemeriksaan" value="{{ old('tgl_pemeriksaan', $medicalRecord->tgl_pemeriksaan->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 rounded @error('tgl_pemeriksaan') border-red-500 @enderror" required>
                            @error('tgl_pemeriksaan') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="keluhan" class="block text-gray-700 font-bold mb-2">Keluhan</label>
                            <textarea name="keluhan" id="keluhan" class="w-full px-3 py-2 border border-gray-300 rounded @error('keluhan') border-red-500 @enderror" required>{{ old('keluhan', $medicalRecord->keluhan) }}</textarea>
                            @error('keluhan') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="diagnosa" class="block text-gray-700 font-bold mb-2">Diagnosa</label>
                            <textarea name="diagnosa" id="diagnosa" class="w-full px-3 py-2 border border-gray-300 rounded @error('diagnosa') border-red-500 @enderror" required>{{ old('diagnosa', $medicalRecord->diagnosa) }}</textarea>
                            @error('diagnosa') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Obat-obatan</label>
                            <div class="border border-gray-300 rounded p-4">
                                @foreach($medicines as $medicine)
                                    @php
                                        $isSelected = $medicalRecord->medicines->contains($medicine->id);
                                        $dosis = $isSelected ? $medicalRecord->medicines->find($medicine->id)->pivot->dosis : '';
                                    @endphp
                                    <div class="mb-3 flex items-start">
                                        <input type="checkbox" name="medicines[{{ $loop->index }}][id]" value="{{ $medicine->id }}" id="medicine_{{ $medicine->id }}" {{ $isSelected ? 'checked' : '' }} class="mt-1 mr-3">
                                        <div class="flex-1">
                                            <label for="medicine_{{ $medicine->id }}" class="font-medium">{{ $medicine->nama }} - Rp{{ number_format($medicine->harga, 2, ',', '.') }}</label>
                                            <input type="text" name="medicines[{{ $loop->index }}][dosis]" placeholder="Dosis (contoh: 3x1 sehari)" class="w-full px-2 py-1 border border-gray-300 rounded text-sm mt-1" value="{{ $dosis }}">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('medicines') <span class="text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105">💾 Simpan</button>
                            <a href="{{ route('rekam-medis.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105">❌ Batal</a>
                        </div>
                    </form>

                    <script>
                        document.querySelector('form').addEventListener('submit', function(e) {
                            // Bersihkan semua input medicines
                            const medicinesContainer = document.querySelectorAll('.mb-3');
                            let medicinesIndex = 0;
                            
                            medicinesContainer.forEach((container) => {
                                const checkbox = container.querySelector('input[type="checkbox"][name^="medicines"]');
                                if (checkbox) {
                                    if (!checkbox.checked) {
                                        // Hapus input yang tidak diceklis
                                        const dosisInput = container.querySelector('input[name^="medicines"][name*="dosis"]');
                                        if (dosisInput) {
                                            dosisInput.disabled = true;
                                        }
                                        checkbox.disabled = true;
                                    }
                                }
                            });
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
