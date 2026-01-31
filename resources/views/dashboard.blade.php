<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-3xl text-gray-800 leading-tight">
                📊 Dashboard
            </h2>
            <span class="text-gray-600 text-sm">
                Welcome, <span class="font-semibold text-indigo-600">{{ Auth::user()->name }}</span> 
                <span class="text-xs bg-blue-100 text-blue-800 px-3 py-1 rounded-full ml-2">{{ ucfirst(Auth::user()->role) }}</span>
            </span>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Greeting Card -->
            <div class="mb-8 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-lg overflow-hidden text-white">
                <div class="px-8 py-12">
                    <h1 class="text-4xl font-bold mb-2">Selamat Datang! 👋</h1>
                    <p class="text-indigo-100 text-lg">Sistem Informasi Rekam Medis Terintegrasi</p>
                    <p class="text-indigo-200 text-sm mt-3">Kelola data kesehatan pasien dengan efisien dan aman</p>
                </div>
            </div>

            @if(Auth::user()->role === 'superadmin')
                <!-- Dashboard untuk SUPERADMIN -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Card Users -->
                    <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6 border-l-4 border-blue-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-gray-600 text-sm font-semibold mb-1">👥 Manajemen User</h3>
                                <p class="text-2xl font-bold text-gray-800">{{ \App\Models\User::count() }}</p>
                                <p class="text-xs text-gray-500 mt-2">Total pengguna sistem</p>
                            </div>
                            <div class="text-4xl text-blue-100">👤</div>
                        </div>
                    </div>

                    <!-- Superadmin Info -->
                    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-gray-600 text-sm font-semibold mb-1">🔐 Role Anda</h3>
                                <p class="text-2xl font-bold text-gray-800">SUPERADMIN</p>
                                <p class="text-xs text-gray-500 mt-2">Akses penuh untuk mengelola user</p>
                            </div>
                            <div class="text-4xl text-purple-100">🔒</div>
                        </div>
                    </div>

                    <!-- Permissions Card -->
                    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                        <h3 class="text-gray-600 text-sm font-semibold mb-3">✅ Akses Anda</h3>
                        <ul class="space-y-2">
                            <li class="flex items-center text-sm text-gray-700">
                                <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                Tambah User
                            </li>
                            <li class="flex items-center text-sm text-gray-700">
                                <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                Edit User
                            </li>
                            <li class="flex items-center text-sm text-gray-700">
                                <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                Hapus User
                            </li>
                            <li class="flex items-center text-sm text-gray-700 opacity-50">
                                <span class="w-2 h-2 bg-red-300 rounded-full mr-2"></span>
                                Data Medis (Tidak ada akses)
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">🚀 Mulai</h3>
                    <a href="{{ route('users.index') }}" class="inline-block bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition transform hover:scale-105">
                        ➜ Kelola User
                    </a>
                </div>

            @else
                <!-- Dashboard untuk USER (Petugas Medis) -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Card Pasien -->
                    <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6 border-l-4 border-green-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-gray-600 text-sm font-semibold mb-1">👥 Pasien</h3>
                                <p class="text-3xl font-bold text-gray-800">{{ \App\Models\Patient::count() }}</p>
                                <p class="text-xs text-gray-500 mt-2">Total pasien terdaftar</p>
                            </div>
                            <div class="text-5xl text-green-100">👤</div>
                        </div>
                    </div>

                    <!-- Card Dokter -->
                    <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6 border-l-4 border-blue-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-gray-600 text-sm font-semibold mb-1">👨‍⚕️ Dokter</h3>
                                <p class="text-3xl font-bold text-gray-800">{{ \App\Models\Doctor::count() }}</p>
                                <p class="text-xs text-gray-500 mt-2">Total dokter tersedia</p>
                            </div>
                            <div class="text-5xl text-blue-100">⚕️</div>
                        </div>
                    </div>

                    <!-- Card Obat -->
                    <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6 border-l-4 border-orange-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-gray-600 text-sm font-semibold mb-1">💊 Obat</h3>
                                <p class="text-3xl font-bold text-gray-800">{{ \App\Models\Medicine::count() }}</p>
                                <p class="text-xs text-gray-500 mt-2">Total obat tersedia</p>
                            </div>
                            <div class="text-5xl text-orange-100">💊</div>
                        </div>
                    </div>

                    <!-- Card Rekam Medis -->
                    <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-6 border-l-4 border-purple-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-gray-600 text-sm font-semibold mb-1">📋 Rekam Medis</h3>
                                <p class="text-3xl font-bold text-gray-800">{{ \App\Models\MedicalRecord::count() }}</p>
                                <p class="text-xs text-gray-500 mt-2">Total pemeriksaan</p>
                            </div>
                            <div class="text-5xl text-purple-100">📋</div>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">🔗 Akses Cepat</h3>
                        <div class="space-y-3">
                            <a href="{{ route('pasien.index') }}" class="block text-indigo-600 hover:text-indigo-700 font-semibold transition">
                                ➜ Lihat Data Pasien
                            </a>
                            <a href="{{ route('pasien.create') }}" class="block text-indigo-600 hover:text-indigo-700 font-semibold transition">
                                ➜ Tambah Pasien Baru
                            </a>
                            <a href="{{ route('rekam-medis.index') }}" class="block text-indigo-600 hover:text-indigo-700 font-semibold transition">
                                ➜ Lihat Rekam Medis
                            </a>
                            <a href="{{ route('rekam-medis.create') }}" class="block text-indigo-600 hover:text-indigo-700 font-semibold transition">
                                ➜ Buat Rekam Medis Baru
                            </a>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">📝 Informasi</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li class="flex items-start">
                                <span class="text-indigo-600 mr-2">•</span>
                                <span><strong>Role Anda:</strong> Petugas Medis</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-indigo-600 mr-2">•</span>
                                <span><strong>Akses:</strong> Kelola semua data medis</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-indigo-600 mr-2">•</span>
                                <span><strong>Fitur:</strong> CRUD lengkap untuk semua data</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-indigo-600 mr-2">•</span>
                                <span><strong>Catatan:</strong> Verifikasi data sebelum simpan</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Recent Records (jika ada data) -->
                @if(\App\Models\MedicalRecord::count() > 0)
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">📋 Rekam Medis Terbaru</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-gray-700">
                                <thead class="border-b-2 border-gray-300">
                                    <tr>
                                        <th class="text-left py-2">Pasien</th>
                                        <th class="text-left py-2">Dokter</th>
                                        <th class="text-left py-2">Keluhan</th>
                                        <th class="text-left py-2">Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(\App\Models\MedicalRecord::latest()->take(5)->get() as $record)
                                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                                            <td class="py-2">{{ $record->patient->nama }}</td>
                                            <td class="py-2">{{ $record->doctor->nama }}</td>
                                            <td class="py-2 truncate">{{ $record->keluhan }}</td>
                                            <td class="py-2 text-gray-500 text-xs">{{ $record->tgl_pemeriksaan->format('d-m-Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
