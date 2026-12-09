<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\UserSkill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function mySkills(): View
    {
        $userSkills = UserSkill::with('skill')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('student.my-skills.index', compact('userSkills'));
    }

    public function createMySkill(): View
    {
        $skills = Skill::orderBy('name')->get();

        return view('student.my-skills.create', compact('skills'));
    }

    public function storeMySkill(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'skill_id' => [
                'required',
                'exists:skills,id',
                Rule::unique('user_skills', 'skill_id')->where('user_id', Auth::id()),
            ],
            'description' => 'required|string|max:1000',
            'proficiency' => 'required|in:beginner,intermediate,advanced',
        ], [
            'skill_id.unique' => 'Kamu sudah menambahkan keahlian tersebut.',
        ]);

        UserSkill::create([
            'user_id' => Auth::id(),
            'skill_id' => $validated['skill_id'],
            'description' => $validated['description'],
            'proficiency' => $validated['proficiency'],
            'status' => 'active',
        ]);

        return redirect()
            ->route('student.my-skills.index')
            ->with('success', 'Keahlian berhasil ditambahkan.');
    }

    public function toggleMySkillStatus(int|string $id): RedirectResponse
    {
        $userSkill = UserSkill::where('user_id', Auth::id())->findOrFail($id);

        $userSkill->update([
            'status' => $userSkill->status === 'active' ? 'inactive' : 'active',
        ]);

        return redirect()
            ->route('student.my-skills.index')
            ->with('success', 'Status keahlian berhasil diperbarui.');
    }

    public function explore(Request $request): View
    {
        $query = $this->baseExploreQuery(['user', 'skill.skillCategory', 'mentoringSessions.reviews']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search): void {
                $q->whereHas('skill', fn ($skillQuery) => $skillQuery->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('skill', function ($skillQuery) use ($request): void {
                $skillQuery->where('skill_category_id', $request->category);
            });
        }

        $userSkills = $query->latest()->paginate(9)->withQueryString();

        $userSkills->getCollection()->transform(function (UserSkill $userSkill): UserSkill {
            $reviews = $userSkill->mentoringSessions->flatMap->reviews;
            $userSkill->average_rating = $reviews->avg('rating') ?? 0;
            $userSkill->total_reviews = $reviews->count();

            return $userSkill;
        });

        $categories = SkillCategory::orderBy('name')->get();

        return view('student.explore-skills.index', compact('userSkills', 'categories'));
    }

    public function showExplore(int|string $id): View
    {
        $userSkill = $this->baseExploreQuery(['user', 'skill.skillCategory', 'mentoringSessions.reviews.reviewer'])
            ->findOrFail($id);

        $reviews = $userSkill->mentoringSessions
            ->flatMap->reviews
            ->sortByDesc('created_at')
            ->values();

        $averageRating = $reviews->avg('rating') ?? 0;
        $totalReviews = $reviews->count();

        return view('student.explore-skills.show', compact(
            'userSkill',
            'reviews',
            'averageRating',
            'totalReviews'
        ));
    }

    /**
     * @param  array<int, string>  $relations
     */
    private function baseExploreQuery(array $relations)
    {
        return UserSkill::with($relations)
            ->where('status', 'active')
            ->where('user_id', '!=', Auth::id())
            ->whereHas('user', function ($query): void {
                $query->where('status', 'active');
            });
    }
}
