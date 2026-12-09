<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LearningRequest;
use App\Models\MentoringSession;
use App\Models\SessionParticipant;
use App\Models\SessionReview;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LearningActivityController extends Controller
{
    public function history(): View
    {
        $studentId = Auth::id();

        SessionParticipant::where('student_id', $studentId)
            ->where('attendance_status', 'registered')
            ->whereHas('mentoringSession', function ($query): void {
                $query->where('ends_at', '<', now());
            })
            ->update(['attendance_status' => 'absent']);

        $participants = SessionParticipant::with([
            'mentoringSession.userSkill.skill',
            'mentoringSession.userSkill.user',
            'mentoringSession.reviews' => function ($query) use ($studentId): void {
                $query->where('reviewer_id', $studentId);
            },
        ])
            ->where('student_id', $studentId)
            ->latest('registered_at')
            ->get();

        $totalSessions = $participants->count();
        $totalAttended = $participants->where('attendance_status', 'present')->count();
        $totalNotCheckedIn = $participants->where('attendance_status', 'registered')->count();
        $totalReviews = $participants
            ->filter(fn (SessionParticipant $participant): bool => $participant->mentoringSession && $participant->mentoringSession->reviews->isNotEmpty())
            ->count();

        return view('student.learning-history.index', compact(
            'participants',
            'totalSessions',
            'totalAttended',
            'totalNotCheckedIn',
            'totalReviews'
        ));
    }

    public function studyPartners(Request $request): View
    {
        $studentId = Auth::id();
        $search = $request->input('search');
        $selectedSkill = $request->integer('skill_id') ?: null;

        $mySkillIds = LearningRequest::with('userSkill:id,skill_id')
            ->where('requester_id', $studentId)
            ->whereIn('status', ['pending', 'accepted'])
            ->get()
            ->pluck('userSkill.skill_id')
            ->filter()
            ->unique()
            ->values();

        $learningRequests = LearningRequest::query()
            ->join('user_skills as current_user_skills', 'learning_requests.user_skill_id', '=', 'current_user_skills.id')
            ->select('learning_requests.*')
            ->with(['requester', 'userSkill.skill'])
            ->where('learning_requests.requester_id', '!=', $studentId)
            ->whereIn('learning_requests.status', ['pending', 'accepted'])
            ->whereHas('requester', fn ($query) => $query->where('status', 'active'))
            ->where('current_user_skills.status', 'active')
            ->whereIn('current_user_skills.skill_id', $mySkillIds)
            ->whereNotExists(function ($subquery): void {
                $subquery->selectRaw('1')
                    ->from('learning_requests as other_requests')
                    ->join('user_skills as other_user_skills', 'other_requests.user_skill_id', '=', 'other_user_skills.id')
                    ->whereColumn('other_requests.requester_id', 'learning_requests.requester_id')
                    ->whereColumn('other_user_skills.skill_id', 'current_user_skills.skill_id')
                    ->whereIn('other_requests.status', ['pending', 'accepted'])
                    ->whereColumn('other_requests.id', '>', 'learning_requests.id');
            })
            ->when($selectedSkill, fn ($query) => $query->where('current_user_skills.skill_id', $selectedSkill))
            ->when($search, function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->whereHas('requester', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('userSkill.skill', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('learning_requests.created_at')
            ->paginate(8, ['*'], 'interests_page')
            ->withQueryString();

        $mySessionIds = SessionParticipant::query()
            ->select('session_id')
            ->where('student_id', $studentId)
            ->whereIn('attendance_status', ['registered', 'present'])
            ->whereHas('mentoringSession', fn ($query) => $query->whereIn('status', ['upcoming', 'ongoing']));

        $sessionParticipants = SessionParticipant::with([
            'student',
            'mentoringSession.userSkill.skill',
        ])
            ->whereIn('session_id', $mySessionIds)
            ->where('student_id', '!=', $studentId)
            ->whereIn('attendance_status', ['registered', 'present'])
            ->whereHas('student', fn ($query) => $query->where('status', 'active'))
            ->when($selectedSkill, function ($query) use ($selectedSkill): void {
                $query->whereHas('mentoringSession.userSkill', fn ($subQuery) => $subQuery->where('skill_id', $selectedSkill));
            })
            ->when($search, function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->whereHas('student', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('mentoringSession', fn ($q) => $q->where('title', 'like', "%{$search}%"))
                        ->orWhereHas('mentoringSession.userSkill.skill', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('registered_at')
            ->paginate(8, ['*'], 'sessions_page')
            ->withQueryString();

        $skills = Skill::orderBy('name')->get(['id', 'name']);

        return view('student.study-partners.index', compact(
            'learningRequests',
            'sessionParticipants',
            'skills',
            'search',
            'selectedSkill'
        ));
    }

    public function reviews(): View
    {
        $reviews = SessionReview::with([
            'mentoringSession.userSkill.user',
            'mentoringSession.userSkill.skill',
        ])
            ->where('reviewer_id', Auth::id())
            ->latest()
            ->get();

        return view('student.reviews.index', compact('reviews'));
    }

    public function createReview(int|string $sessionId): View|RedirectResponse
    {
        $session = MentoringSession::with(['userSkill.user', 'userSkill.skill'])
            ->findOrFail($sessionId);

        if (! $this->hasAttendedSession($session->id)) {
            abort(403, 'Kamu harus mengikuti sesi mentoring sebelum memberikan ulasan.');
        }

        if ($this->hasReviewedSession($session->id)) {
            return redirect()
                ->route('student.reviews.index')
                ->with('error', 'Kamu sudah memberikan ulasan untuk sesi ini.');
        }

        return view('student.reviews.create', compact('session'));
    }

    public function storeReview(Request $request, int|string $sessionId): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        $session = MentoringSession::findOrFail($sessionId);

        if (! $this->hasAttendedSession($session->id)) {
            return back()->with('error', 'Kamu harus mengikuti sesi mentoring sebelum memberikan ulasan.');
        }

        if ($this->hasReviewedSession($session->id)) {
            return back()->with('error', 'Kamu sudah memberikan ulasan untuk sesi ini.');
        }

        SessionReview::create([
            'session_id' => $session->id,
            'reviewer_id' => Auth::id(),
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return redirect()
            ->route('student.reviews.index')
            ->with('success', 'Ulasan berhasil dikirim.');
    }

    private function hasAttendedSession(int $sessionId): bool
    {
        return SessionParticipant::where('session_id', $sessionId)
            ->where('student_id', Auth::id())
            ->where('attendance_status', 'present')
            ->exists();
    }

    private function hasReviewedSession(int $sessionId): bool
    {
        return SessionReview::where('session_id', $sessionId)
            ->where('reviewer_id', Auth::id())
            ->exists();
    }
}
