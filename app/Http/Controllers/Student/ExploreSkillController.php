<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\UserSkill;
use App\Models\SkillCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExploreSkillController extends Controller
{

    public function index(Request $request)
    {
        $query = UserSkill::with([
            'user',
            'skill.skillCategory',
            'mentoringSessions.reviews',
        ])
            ->where('status', 'active')
            ->where('user_id', '!=', Auth::id())
            ->whereHas('user', function ($q) {
                $q->where('status', 'active');
            });

        // Pencarian nama keahlian atau mentor
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('skill', function ($skillQuery) use ($search) {
                    $skillQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        // Filter kategori
        if ($request->filled('category')) {
            $query->whereHas('skill', function ($skillQuery) use ($request) {
                $skillQuery->where(
                    'skill_category_id',
                    $request->category
                );
            });
        }

        $userSkills = $query->latest()
            ->paginate(9)
            ->withQueryString();

        // Menghitung rating setiap keahlian mentor
        $userSkills->getCollection()->transform(function ($userSkill) {
            $reviews = $userSkill->mentoringSessions
                ->flatMap(function ($session) {
                    return $session->reviews;
                });

            $userSkill->average_rating = $reviews->avg('rating') ?? 0;
            $userSkill->total_reviews = $reviews->count();

            return $userSkill;
        });

        $categories = SkillCategory::orderBy('name')->get();

        return view('student.explore-skills.index', compact(
            'userSkills',
            'categories'
        ));
    }

    public function show($id)
    {
        $userSkill = UserSkill::with([
            'user',
            'skill.skillCategory',
            'mentoringSessions.reviews.reviewer',
        ])
            ->where('status', 'active')
            ->where('user_id', '!=', Auth::id())
            ->whereHas('user', function ($query) {
                $query->where('status', 'active');
            })
            ->findOrFail($id);

        $reviews = $userSkill->mentoringSessions
            ->flatMap(function ($session) {
                return $session->reviews;
            })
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


}
