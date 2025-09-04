<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 tracking-wide">
                🚀 Dashboard
            </h2>
            <span class="text-sm text-gray-500 dark:text-gray-400">
                {{ now()->format('l, d M Y') }}
            </span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Notif -->
            @if(session('success'))
                <div class="bg-green-500 text-white p-3 rounded-lg shadow">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Welcome -->
            <div class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 rounded-2xl shadow-lg p-8 text-white">
                <h3 class="text-2xl font-semibold">Selamat datang</h3>
                <p class="mt-2 text-sm">Halo, {{ Auth::user()->name }}! Kamu berhasil login.</p>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 flex flex-col items-center">
                    <div class="text-indigo-500 text-3xl mb-2">📂</div>
                    <p class="text-gray-600 dark:text-gray-300 text-sm">Total Projects</p>
                    <span class="text-xl font-bold">{{ $totalProjects }}</span>
                </div>
            </div>

            <!-- Shortcut -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 text-center">
                <p class="text-gray-700 dark:text-gray-300">Kelola project kamu di menu <strong>📂 Project</strong></p>
                <a href="{{ route('projects.index') }}" 
                   class="inline-block mt-3 px-4 py-2 bg-indigo-500 text-white rounded-lg shadow hover:bg-indigo-600">
                   Lihat Project
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
