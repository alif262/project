<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 tracking-wide">
            📂 Project
        </h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        
        <!-- Notif -->
        @if(session('success'))
            <div class="bg-green-500 text-white p-3 rounded-lg shadow">
                {{ session('success') }}
            </div>
        @endif

        <!-- Stats -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 flex flex-col items-center">
            <p class="text-gray-600 dark:text-gray-300 text-sm">Total Projects</p>
            <span class="text-xl font-bold">{{ $totalProjects }}</span>
        </div>

        <!-- Tambah Project -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <h4 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">➕ Tambah Project</h4>
            <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <input type="text" name="name" placeholder="Nama Project"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">

                <input type="file" name="file"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">

                <button type="submit"
                    class="px-4 py-2 bg-indigo-500 text-white rounded-lg shadow hover:bg-indigo-600 transition">
                    Simpan
                </button>
            </form>
        </div>

        <!-- Daftar Project -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <h4 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">📑 Daftar Project</h4>
            <ul class="space-y-3">
                @forelse($projects as $project)
                    <li class="p-3 border rounded-lg dark:border-gray-700 flex justify-between items-center">
                        <div>
                            <p class="font-medium">{{ $project->name }}</p>
                            <span class="text-xs text-gray-500">({{ $project->created_at->diffForHumans() }})</span>
                            @if($project->file)
                                <br>
                                <a href="{{ asset('storage/'.$project->file) }}" target="_blank" 
                                   class="text-indigo-500 text-sm underline">📥 Lihat File</a>
                            @endif
                        </div>
                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus project ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700">🗑 Hapus</button>
                        </form>
                    </li>
                @empty
                    <li class="text-gray-500 dark:text-gray-400">Belum ada project.</li>
                @endforelse
            </ul>
        </div>
    </div>
</x-app-layout>
