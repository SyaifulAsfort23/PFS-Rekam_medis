<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="font-sans antialiased bg-gray-50">
        <!-- Navigation -->
        <nav class="bg-gradient-to-r from-indigo-600 to-purple-600 shadow-md">
            <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">🏥</span>
                    <h1 class="text-xl font-bold text-white">Rekam Medis</h1>
                </div>
                
                @if (Route::has('login'))
                    <div class="flex gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-white text-indigo-600 font-semibold rounded-lg hover:bg-gray-100 transition">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 text-white hover:bg-indigo-700 rounded-lg transition">
                                Masuk
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 bg-white text-indigo-600 font-semibold rounded-lg hover:bg-gray-100 transition">
                                    Daftar
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-1">
            <div class="max-w-7xl mx-auto px-6 py-20">
                <!-- Hero Section -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-20">
                    <!-- Text -->
                    <div>
                        <h2 class="text-5xl md:text-6xl font-bold text-gray-900 mb-4">
                            Sistem Manajemen <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">Rekam Medis</span>
                        </h2>
                        <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                            Platform modern untuk mengelola data pasien, dokter, obat-obatan, dan rekam medis dengan aman dan efisien.
                        </p>
                        @guest
                            <div class="flex flex-col sm:flex-row gap-4">
                                <a href="{{ route('login') }}" class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-md text-center">
                                    Mulai Sekarang
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-8 py-3 border-2 border-indigo-600 text-indigo-600 font-semibold rounded-lg hover:bg-indigo-50 transition text-center">
                                        Daftar Gratis
                                    </a>
                                @endif
                            </div>
                        @endguest
                    </div>

                    <!-- Illustration -->
                    <div class="flex justify-center">
                        <svg class="w-full max-w-md" viewBox="0 0 400 300" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0" y="0" width="400" height="300" rx="12" fill="#F3F4F6" />
                            <circle cx="200" cy="100" r="40" fill="#E0E7FF" stroke="#4F46E5" stroke-width="2" />
                            <rect x="80" y="150" width="240" height="100" rx="8" fill="#E0E7FF" stroke="#4F46E5" stroke-width="2" />
                            <path d="M100 170 Q200 180 300 170" stroke="#9333EA" stroke-width="3" stroke-linecap="round" />
                            <circle cx="150" cy="210" r="6" fill="#4F46E5" />
                            <circle cx="200" cy="210" r="6" fill="#4F46E5" />
                            <circle cx="250" cy="210" r="6" fill="#4F46E5" />
                        </svg>
                    </div>
                </div>

                <!-- Features -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-lg p-6 shadow-sm border-l-4 border-blue-500 hover:shadow-md transition">
                        <div class="text-3xl mb-3">👥</div>
                        <h3 class="font-semibold text-gray-900 mb-2">Manajemen Data</h3>
                        <p class="text-sm text-gray-600">Kelola pasien, dokter, obat, dan rekam medis dengan mudah.</p>
                    </div>
                    <div class="bg-white rounded-lg p-6 shadow-sm border-l-4 border-green-500 hover:shadow-md transition">
                        <div class="text-3xl mb-3">🔐</div>
                        <h3 class="font-semibold text-gray-900 mb-2">Keamanan Data</h3>
                        <p class="text-sm text-gray-600">Autentikasi dan otorisasi berbasis peran untuk perlindungan maksimal.</p>
                    </div>
                    <div class="bg-white rounded-lg p-6 shadow-sm border-l-4 border-purple-500 hover:shadow-md transition">
                        <div class="text-3xl mb-3">📊</div>
                        <h3 class="font-semibold text-gray-900 mb-2">Responsif</h3>
                        <p class="text-sm text-gray-600">Interface modern yang bekerja sempurna di semua perangkat.</p>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200">
            <div class="max-w-7xl mx-auto px-6 py-8 text-center text-gray-600 text-sm">
                <p>© 2026 Sistem Manajemen Rekam Medis. Dibangun dengan Laravel & Tailwind CSS.</p>
            </div>
        </footer>
    </body>
</html>
