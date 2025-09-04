<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    /**
     * Tampilkan daftar project
     */
    public function index()
    {
        $projects = Project::all();
        $totalProjects = $projects->count();

        // Pakai view "resources/views/index.blade.php"
        return view('index', compact('projects', 'totalProjects'));
    }

    /**
     * Simpan project baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'file' => 'nullable|mimes:pdf,doc,docx,mp3,mp4,txt,jpg,png|max:20480',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('projects', 'public');
        }

        Project::create([
            'name' => $request->name,
            'file' => $filePath,
        ]);

        return redirect()->route('dashboard')->with('success', 'Project berhasil ditambahkan!');
    }

    /**
     * Hapus project
     */
    public function destroy(Project $project)
    {
        if ($project->file) {
            Storage::disk('public')->delete($project->file);
        }

        $project->delete();

        return redirect()->route('dashboard')->with('success', 'Project berhasil dihapus!');
    }
}
