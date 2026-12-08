<?php

namespace App\Http\Controllers\Admin;

use App\Models\Skill;
use App\Models\LearningRequest;
use App\Models\SkillCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class SkillController extends Controller
{
    public function index()
    {
        return view('admin.skills.index');
    }

    public function data()
    {
        $skills = Skill::with('skillCategory')
            ->select('skills.*');

        return DataTables::eloquent($skills)
            ->addIndexColumn()
            ->addColumn('category_name', function ($skill) {
                return $skill->skillCategory->name ?? '-';
            })
            ->addColumn('action', function ($skill) {
                return '
                    <a href="' . route('admin.skills.show', $skill->id) . '"
                        class="skill-action">Detail</a>

                    <a href="' . route('admin.skills.edit', $skill->id) . '"
                        class="skill-action"
                        style="background:#eaf2ff;color:#2563eb;">Edit</a>

                    <form action="' . route('admin.skills.destroy', $skill->id) . '"
                        method="POST"
                        style="display:inline-block;"
                        onsubmit="return confirm(\'Yakin ingin menghapus skill ini?\')">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit"
                            style="border:none;cursor:pointer;padding:7px 12px;border-radius:6px;background:#fff0f0;color:#c03939;font-size:12px;font-weight:600;">
                            Hapus
                        </button>
                    </form>
                ';
            })
            ->rawColumns(['action'])
            ->toJson();
    }

    public function create()
    {
        $categories = SkillCategory::orderBy('name')->get();

        return view('admin.skills.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:skills,name',
            'skill_category_id' => 'required|exists:skill_categories,id',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Nama skill wajib diisi.',
            'name.unique' => 'Nama skill sudah tersedia.',
            'skill_category_id.required' => 'Kategori skill wajib dipilih.',
            'skill_category_id.exists' => 'Kategori skill tidak valid.',
        ]);

        Skill::create($validated);

        return redirect()
            ->route('admin.skills.index')
            ->with('success', 'Skill berhasil ditambahkan.');
    }

    public function show($id)
    {
        $learningRequest = LearningRequest::with([
            'requester',
            'userSkill.user',
            'userSkill.skill',
            'mentoringSession',
        ])->findOrFail($id);

        return view('admin.skills.show', compact('skill'));
    }

    public function edit($id)
    {
        $skill = Skill::findOrFail($id);
        $categories = SkillCategory::orderBy('name')->get();

        return view('admin.skills.edit', compact('skill', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $skill = Skill::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:skills,name,' . $skill->id,
            'skill_category_id' => 'required|exists:skill_categories,id',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Nama skill wajib diisi.',
            'name.unique' => 'Nama skill sudah tersedia.',
            'skill_category_id.required' => 'Kategori skill wajib dipilih.',
            'skill_category_id.exists' => 'Kategori skill tidak valid.',
        ]);

        $skill->update($validated);

        return redirect()
            ->route('admin.skills.index')
            ->with('success', 'Skill berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $skill = Skill::findOrFail($id);

        if ($skill->userSkills()->exists()) {
            return redirect()
                ->route('admin.skills.index')
                ->with('error', 'Skill tidak dapat dihapus karena masih digunakan oleh pengguna.');
        }

        $skill->delete();

        return redirect()
            ->route('admin.skills.index')
            ->with('success', 'Skill berhasil dihapus.');
    }
}
