<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LearningRequest;
use App\Models\SessionParticipant;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudyPartnerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $selectedSkill = $request->integer('skill_id') ?: null;

        // Mengambil keahlian yang sedang diminati siswa login
        $mySkillIds = LearningRequest::with('userSkill:id,skill_id')
            ->where('requester_id', Auth::id())
            ->whereIn('status', ['pending', 'accepted'])
            ->get()
            ->pluck('userSkill.skill_id')
            ->filter()
            ->unique()
            ->values();

        // 1. Teman berdasarkan minat belajar

        $learningRequests = LearningRequest::query()
            ->join('user_skills as current_user_skills', 'learning_requests.user_skill_id', '=', 'current_user_skills.id')
            ->select('learning_requests.*')
            ->with([
                'requester',
                'userSkill.skill',
            ])
            ->where('learning_requests.requester_id', '!=', Auth::id())
            ->whereIn('learning_requests.status', ['pending', 'accepted'])
            ->whereHas('requester', function ($query) {
                $query->where('status', 'active');
            })
            ->where('current_user_skills.status', 'active')
            ->whereIn('current_user_skills.skill_id', $mySkillIds)

            // Menghindari siswa dan keahlian yang sama muncul berulang
            ->whereNotExists(function ($subquery) {
                $subquery->selectRaw('1')
                    ->from('learning_requests as other_requests')
                    ->join('user_skills as other_user_skills', 'other_requests.user_skill_id', '=', 'other_user_skills.id')
                    ->whereColumn('other_requests.requester_id', 'learning_requests.requester_id')
                    ->whereColumn('other_user_skills.skill_id', 'current_user_skills.skill_id')
                    ->whereIn('other_requests.status', ['pending', 'accepted'])
                    ->whereColumn('other_requests.id', '>', 'learning_requests.id');
            })

            ->when($selectedSkill, function ($query) use ($selectedSkill) {
                $query->where('current_user_skills.skill_id', $selectedSkill);
            })

            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->whereHas('requester', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('userSkill.skill', function ($skillQuery) use ($search) {
                        $skillQuery->where('name', 'like', "%{$search}%");
                    });
                });
            })

            ->latest('learning_requests.created_at')
            ->paginate(8, ['*'], 'interests_page')
            ->withQueryString();


        // 2. Mengambil sesi yang diikuti siswa saat ini
        $mySessionIds = SessionParticipant::query()
            ->select('session_id')
            ->where('student_id', Auth::id())
            ->whereIn('attendance_status', ['registered', 'present'])
            ->whereHas('mentoringSession', function ($query) {
                $query->whereIn('status', ['upcoming', 'ongoing']);
            });

        // 3. Teman yang mengikuti sesi mentoring yang sama
        $sessionParticipants = SessionParticipant::with([
            'student',
            'mentoringSession.userSkill.skill',
        ])
            ->whereIn('session_id', $mySessionIds)
            ->where('student_id', '!=', Auth::id())
            ->whereIn('attendance_status', ['registered', 'present'])
            ->whereHas('student', function ($query) {
                $query->where('status', 'active');
            })
            ->when($selectedSkill, function ($query) use ($selectedSkill) {
                $query->whereHas('mentoringSession.userSkill', function ($subQuery) use ($selectedSkill) {
                    $subQuery->where('skill_id', $selectedSkill);
                });
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->whereHas('student', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('mentoringSession', function ($sessionQuery) use ($search) {
                        $sessionQuery->where('title', 'like', "%{$search}%");
                    })
                    ->orWhereHas('mentoringSession.userSkill.skill', function ($skillQuery) use ($search) {
                        $skillQuery->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->latest('registered_at')
            ->paginate(8, ['*'], 'sessions_page')
            ->withQueryString();

        // 4. Data untuk pilihan filter keahlian
        $skills = Skill::orderBy('name')->get(['id', 'name']);

        return view('student.study-partners.index', compact(
            'learningRequests',
            'sessionParticipants',
            'skills',
            'search',
            'selectedSkill'
        ));
    }
}
