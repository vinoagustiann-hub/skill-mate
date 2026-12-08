<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\SessionParticipant;
use Illuminate\Support\Facades\Auth;

class LearningHistoryController extends Controller
{

    public function index()
    {
        // Tandai peserta sebagai tidak hadir jika sesi sudah berakhir
    SessionParticipant::where('student_id', Auth::id())
        ->where('attendance_status', 'registered')
        ->whereHas('mentoringSession', function ($query) {
            $query->where('ends_at', '<', now());
        })
        ->update([
            'attendance_status' => 'absent',
    ]);

        $participants = SessionParticipant::with([
            'mentoringSession.userSkill.skill',
            'mentoringSession.userSkill.user',
            'mentoringSession.reviews' => function ($query) {
                $query->where('reviewer_id', Auth::id());
            },
        ])
            ->where('student_id', Auth::id())
            ->latest('registered_at')
            ->get();

        $totalSessions = $participants->count();

        $totalAttended = $participants
            ->where('attendance_status', 'present')
            ->count();

        $totalNotCheckedIn = $participants
            ->where('attendance_status', 'registered')
            ->count();

        $totalReviews = $participants
            ->filter(function ($participant) {
                return $participant->mentoringSession
                    && $participant->mentoringSession->reviews->isNotEmpty();
            })
            ->count();

        return view('student.learning-history.index', compact(
            'participants',
            'totalSessions',
            'totalAttended',
            'totalNotCheckedIn',
            'totalReviews'
        ));
    }

}
