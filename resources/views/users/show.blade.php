<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-3xl text-gray-800">👁️ Detail User</h2>
            <a href="{{ route('users.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-4 py-2 rounded-lg font-semibold transition transform hover:scale-105">← Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nama</label>
                        <p class="text-gray-700">{{ $user->name }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Email</label>
                        <p class="text-gray-700">{{ $user->email }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Role</label>
                        <p class="text-gray-700">
                            @if($user->role === 'superadmin')
                                <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full font-semibold">👑 Superadmin</span>
                            @else
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-semibold">👤 User</span>
                            @endif
                        </p>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('users.edit', $user) }}" class="bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105">✏️ Edit</a>
                        <a href="{{ route('users.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105">← Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
