<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::latest()->get();
        return view('admin.materials.index', compact('materials'));
    }

    public function create()
    {
        return view('admin.materials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'file' => 'required|mimes:pdf|max:20480',
            'type' => 'required|in:worksheet,notes',
            'grade' => 'nullable'
        ]);

        $path = $request->file('file')->store('materials', 'public');

        Material::create([
            'title' => $request->title,
            'file_path' => $path,
            'type' => $request->type,
            'grade' => $request->grade
        ]);

        return redirect()->route('admin.materials.index')->with('success', 'PDF Uploaded Successfully!');
    }

    public function destroy(Material $material)
    {
        Storage::disk('public')->delete($material->file_path);
        $material->delete();
        return back()->with('success', 'PDF Deleted');
    }
}