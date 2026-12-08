<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SkillCategory;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SkillCategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index');
    }

    public function data()
    {
        $categories = SkillCategory::select('skill_categories.*');

        return DataTables::of($categories)
            ->addIndexColumn()
            ->addColumn('action', function ($category) {
            $detailUrl = route('admin.categories.show', $category->id);
            $editUrl = route('admin.categories.edit', $category->id);
            $deleteUrl = route('admin.categories.destroy', $category->id);
                return '
    <div style="display:flex; gap:8px; align-items:center; white-space:nowrap;">
        <a href="' . $detailUrl . '" style="
            display:inline-block;
            padding:7px 12px;
            background:#e8f5f2;
            color:#087f70;
            border-radius:6px;
            text-decoration:none;
            font-size:12px;
            font-weight:600;
        ">Detail</a>

        <a href="' . $editUrl . '" style="
            display:inline-block;
            padding:7px 12px;
            background:#eaf2ff;
            color:#2563eb;
            border-radius:6px;
            text-decoration:none;
            font-size:12px;
            font-weight:600;
        ">Edit</a>

        <form action="' . $deleteUrl . '" method="POST"
            style="display:inline-block; margin:0;"
            onsubmit="return confirm(\'Yakin ingin menghapus pengguna ini?\')">
            ' . csrf_field() . '
            ' . method_field('DELETE') . '
            <button type="submit" style="
                padding:7px 12px;
                background:#fff0f0;
                color:#dc2626;
                border:none;
                border-radius:6px;
                font-size:12px;
                font-weight:600;
                cursor:pointer;
            ">Hapus</button>
        </form>
    </div>
';
            })
            ->rawColumns(['action'])
            ->toJson();
    }

    public function create()
    {
    return view('admin.categories.create');
    }

    public function store(Request $request)
    {

    $validated = $request->validate([
        'name' => 'required|string|max:255|unique:skill_categories,name',
        'description' => 'nullable|string',
    ], [
        'name.required' => 'Nama kategori wajib diisi.',
        'name.unique' => 'Nama kategori sudah tersedia.',
    ]);

    SkillCategory::create($validated);

    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'Kategori skill berhasil ditambahkan.');

    }

    public function show($id)
    {
    $category = SkillCategory::findOrFail($id);

    return view('admin.categories.show', compact('category'));
    }

    public function edit($id)
{
    $category = SkillCategory::findOrFail($id);

    return view('admin.categories.edit', compact('category'));
}

    public function update(Request $request, $id)
{
    $category = SkillCategory::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255|unique:skill_categories,name,' . $category->id,
        'description' => 'nullable|string',
    ], [
        'name.required' => 'Nama kategori wajib diisi.',
        'name.unique' => 'Nama kategori sudah tersedia.',
    ]);

    $category->update($validated);

    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'Kategori skill berhasil diperbarui.');
}

    public function destroy($id)
{
    $category = SkillCategory::findOrFail($id);

    // Cek apakah kategori masih digunakan oleh skill
    if ($category->skills()->exists()) {
        return redirect()
            ->route('admin.categories.index')
            ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data skill.');
    }

    $category->delete();

    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'Kategori skill berhasil dihapus.');
}
}
