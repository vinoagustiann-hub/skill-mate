<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\MentoringSession;
use App\Models\SessionParticipant;
use App\Models\SessionReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionReviewController extends Controller
{
    public function index()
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

    public function store(Request $request, $sessionId)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        $session = MentoringSession::findOrFail($sessionId);

        $participant = SessionParticipant::where(
            'session_id',
            $session->id
        )
            ->where('student_id', Auth::id())
            ->where('attendance_status', 'present')
            ->first();

        if (!$participant) {
            return back()->with(
                'error',
                'Kamu harus mengikuti sesi mentoring sebelum memberikan ulasan.'
            );
        }

        $existingReview = SessionReview::where('session_id', $session->id)
            ->where('reviewer_id', Auth::id())
            ->exists();

        if ($existingReview) {
            return back()->with(
                'error',
                'Kamu sudah memberikan ulasan untuk sesi ini.'
            );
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

    public function create($sessionId)
    {
        $session = MentoringSession::with([
            'userSkill.user',
            'userSkill.skill',
        ])->findOrFail($sessionId);

        $participant = SessionParticipant::where('session_id', $session->id)
            ->where('student_id', Auth::id())
            ->where('attendance_status', 'present')
            ->first();

        if (!$participant) {
            abort(403, 'Kamu harus mengikuti sesi mentoring sebelum memberikan ulasan.');
        }

        $existingReview = SessionReview::where('session_id', $session->id)
            ->where('reviewer_id', Auth::id())
            ->exists();

        if ($existingReview) {
            return redirect()
                ->route('student.reviews.index')
                ->with('error', 'Kamu sudah memberikan ulasan untuk sesi ini.');
        }

        return view('student.reviews.create', compact('session'));
    }
}
