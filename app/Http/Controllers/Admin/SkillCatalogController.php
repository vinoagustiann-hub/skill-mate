<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;
use App\Exports\SkillExport;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SkillCatalogController extends Controller
{
    public function categoriesIndex(): View
    {
        return view('admin.categories.index');
    }

    public function categoriesData(): JsonResponse
    {
        $categories = SkillCategory::select('skill_categories.*');

        return DataTables::of($categories)
            ->addIndexColumn()
            ->addColumn('action', function (SkillCategory $category): string {
                return view('admin.partials.datatable-actions', [
                    'showUrl' => route('admin.categories.show', $category->id),
                    'editUrl' => route('admin.categories.edit', $category->id),
                    'deleteUrl' => route('admin.categories.destroy', $category->id),
                    'confirmMessage' => 'Yakin ingin menghapus kategori ini?',
                ])->render();
            })
            ->rawColumns(['action'])
            ->toJson();
    }

    public function createCategory(): View
    {
        return view('admin.categories.create');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $this->validateCategory($request);
        SkillCategory::create($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori skill berhasil ditambahkan.');
    }

    public function showCategory(int|string $id): View
    {
        $category = SkillCategory::findOrFail($id);

        return view('admin.categories.show', compact('category'));
    }

    public function editCategory(int|string $id): View
    {
        $category = SkillCategory::findOrFail($id);

        return view('admin.categories.edit', compact('category'));
    }

    public function updateCategory(Request $request, int|string $id): RedirectResponse
    {
        $category = SkillCategory::findOrFail($id);
        $category->update($this->validateCategory($request, $category->id));

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori skill berhasil diperbarui.');
    }

    public function destroyCategory(int|string $id): RedirectResponse
    {
        $category = SkillCategory::findOrFail($id);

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

    public function skillsIndex(): View
    {
        return view('admin.skills.index');
    }

    public function skillsData(): JsonResponse
    {
        $skills = Skill::with('skillCategory')->select('skills.*');

        return DataTables::eloquent($skills)
            ->addIndexColumn()
            ->addColumn('category_name', fn (Skill $skill): string => $skill->skillCategory->name ?? '-')
            ->addColumn('action', function (Skill $skill): string {
                return view('admin.partials.datatable-actions', [
                    'showUrl' => route('admin.skills.show', $skill->id),
                    'editUrl' => route('admin.skills.edit', $skill->id),
                    'deleteUrl' => route('admin.skills.destroy', $skill->id),
                    'confirmMessage' => 'Yakin ingin menghapus skill ini?',
                ])->render();
            })
            ->rawColumns(['action'])
            ->toJson();
    }

    public function exportSkills(): BinaryFileResponse
    {
        return Excel::download(
            new SkillExport(),
            'data-skill.xlsx'
        );
    }

    public function createSkill(): View
    {
        $categories = SkillCategory::orderBy('name')->get();

        return view('admin.skills.create', compact('categories'));
    }

    public function storeSkill(Request $request): RedirectResponse
    {
        Skill::create($this->validateSkill($request));

        return redirect()
            ->route('admin.skills.index')
            ->with('success', 'Skill berhasil ditambahkan.');
    }

    public function showSkill(int|string $id): View
    {
        $skill = Skill::with('skillCategory')->findOrFail($id);

        return view('admin.skills.show', compact('skill'));
    }

    public function editSkill(int|string $id): View
    {
        $skill = Skill::findOrFail($id);
        $categories = SkillCategory::orderBy('name')->get();

        return view('admin.skills.edit', compact('skill', 'categories'));
    }

    public function updateSkill(Request $request, int|string $id): RedirectResponse
    {
        $skill = Skill::findOrFail($id);
        $skill->update($this->validateSkill($request, $skill->id));

        return redirect()
            ->route('admin.skills.index')
            ->with('success', 'Skill berhasil diperbarui.');
    }

    public function destroySkill(int|string $id): RedirectResponse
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

    /**
     * @return array<string, mixed>
     */
    private function validateCategory(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = $ignoreId
            ? 'unique:skill_categories,name,'.$ignoreId
            : 'unique:skill_categories,name';

        return $request->validate([
            'name' => ['required', 'string', 'max:255', $uniqueRule],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah tersedia.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateSkill(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = $ignoreId
            ? 'unique:skills,name,'.$ignoreId
            : 'unique:skills,name';

        return $request->validate([
            'name' => ['required', 'string', 'max:255', $uniqueRule],
            'skill_category_id' => ['required', 'exists:skill_categories,id'],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama skill wajib diisi.',
            'name.unique' => 'Nama skill sudah tersedia.',
            'skill_category_id.required' => 'Kategori skill wajib dipilih.',
            'skill_category_id.exists' => 'Kategori skill tidak valid.',
        ]);
    }
}
