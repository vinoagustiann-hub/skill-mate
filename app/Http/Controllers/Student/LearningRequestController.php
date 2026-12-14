<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LearningRequest;
use App\Models\MentoringSession;
use App\Models\SessionParticipant;
use App\Models\UserSkill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LearningRequestController extends Controller
{
    public function create(int|string $userSkillId): View
    {
        $userSkill = $this->findActiveMentorSkill((int) $userSkillId, true);

        $sessions = MentoringSession::where('user_skill_id', $userSkill->id)
            ->where('status', 'upcoming')
            ->where('starts_at', '>', now())
            ->orderBy('starts_at')
            ->get();

        return view('student.learning-requests.create', compact('userSkill', 'sessions'));
    }

    public function store(Request $request, int|string $userSkillId): RedirectResponse
    {
        $userSkill = $this->findActiveMentorSkill((int) $userSkillId);

        $validated = $request->validate([
            'mentoring_session_id' => 'required|integer|exists:mentoring_sessions,id',
            'learning_objective' => 'required|string|max:2000',
        ]);

        $error = DB::transaction(function () use ($validated, $userSkill): ?string {
            $session = MentoringSession::where('id', $validated['mentoring_session_id'])
                ->where('user_skill_id', $userSkill->id)
                ->where('status', 'upcoming')
                ->where('starts_at', '>', now())
                ->lockForUpdate()
                ->firstOrFail();

            $existingRequest = LearningRequest::where('requester_id', Auth::id())
                ->where('mentoring_session_id', $session->id)
                ->whereIn('status', ['pending', 'accepted'])
                ->exists();

            if ($existingRequest) {
                return 'Kamu sudah memiliki permintaan aktif untuk sesi ini.';
            }

            LearningRequest::create([
                'requester_id' => Auth::id(),
                'user_skill_id' => $userSkill->id,
                'mentoring_session_id' => $session->id,
                'learning_objective' => $validated['learning_objective'],
                'preferred_at' => $session->starts_at,
                'status' => 'pending',
            ]);

            return null;
        });

        if ($error !== null) {
            return back()->with('error', $error);
        }

        return redirect()
            ->route('student.learning-requests.my-requests')
            ->with('success', 'Permintaan belajar berhasil dikirim.');
    }

    public function incoming(): View
    {
        $requests = LearningRequest::with([
            'requester',
            'userSkill.skill',
            'mentoringSession',
        ])
            ->whereHas('userSkill', function ($query): void {
                $query->where('user_id', Auth::id());
            })
            ->where(function ($query): void {
                $query->where('status', 'pending')
                    ->orWhere(function ($subQuery): void {
                        $subQuery->whereIn('status', ['accepted', 'rejected', 'cancelled'])
                            ->where('updated_at', '>=', now()->subDay());
                    });
            })
            ->latest()
            ->get();

        return view('student.learning-requests.incoming', compact('requests'));
    }

    public function updateStatus(Request $request, int|string $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:accepted,rejected',
        ]);

        $error = DB::transaction(function () use ($id, $validated): ?string {
            $learningRequest = LearningRequest::whereHas('userSkill', function ($query): void {
                $query->where('user_id', Auth::id());
            })
                ->lockForUpdate()
                ->findOrFail($id);

            if ($learningRequest->status !== 'pending') {
                return 'Permintaan ini sudah diproses.';
            }

            if ($validated['status'] === 'accepted') {
                $session = MentoringSession::whereKey($learningRequest->mentoring_session_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($session->status !== 'upcoming' || $session->starts_at->lte(now())) {
                    return 'Sesi mentoring sudah dimulai atau tidak tersedia.';
                }

                $alreadyRegistered = SessionParticipant::where('session_id', $session->id)
                    ->where('student_id', $learningRequest->requester_id)
                    ->exists();

                if (! $alreadyRegistered) {
                    $participantCount = SessionParticipant::where('session_id', $session->id)
                        ->whereIn('attendance_status', ['registered', 'present'])
                        ->count();

                    if ($participantCount >= $session->quota) {
                        return 'Maaf, kuota sesi mentoring sudah penuh.';
                    }
                }

                SessionParticipant::firstOrCreate(
                    [
                        'session_id' => $session->id,
                        'student_id' => $learningRequest->requester_id,
                    ],
                    [
                        'registered_at' => now(),
                        'attendance_status' => 'registered',
                    ]
                );
            }

            $learningRequest->update(['status' => $validated['status']]);

            return null;
        });

        if ($error !== null) {
            return back()->with('error', $error);
        }

        return back()->with('success', 'Status permintaan belajar berhasil diperbarui.');
    }

    public function myRequests(Request $request): View
{
    $request->validate([
        'date' => ['nullable', 'date_format:Y-m-d'],
    ]);

    $requests = LearningRequest::with([
        'userSkill.skill',
        'userSkill.user',
        'mentoringSession',
    ])
        ->where('requester_id', Auth::id());

    // Jika tanggal pencarian diisi, tampilkan semua permintaan
    // yang dibuat pada tanggal tersebut.
    if ($request->filled('date')) {
        $requests->whereDate('created_at', $request->date);
    } else {
        // Tampilan awal tetap menggunakan aturan sebelumnya.
        $requests->where(function ($query): void {
            $query->where('status', 'pending')
                ->orWhere(function ($subQuery): void {
                    $subQuery->whereIn('status', ['rejected', 'cancelled'])
                        ->where('updated_at', '>=', now()->subHours(24));
                })
                ->orWhere(function ($subQuery): void {
                    $subQuery->where('status', 'accepted')
                        ->whereHas('mentoringSession', function ($sessionQuery): void {
                            $sessionQuery->where('ends_at', '>=', now()->subHours(24));
                        });
                });
        });
    }

    $requests = $requests->latest()->get();

    return view('student.learning-requests.my-requests', compact('requests'));
}

    public function openMeetingLink(int|string $id): RedirectResponse
    {
        $learningRequest = LearningRequest::with('mentoringSession')
            ->where('requester_id', Auth::id())
            ->findOrFail($id);

        if ($learningRequest->status !== 'accepted') {
            abort(403, 'Permintaan belajar belum diterima mentor.');
        }

        $session = $learningRequest->mentoringSession;

        if (! $session || $session->meeting_type !== 'online') {
            abort(403, 'Link meeting tidak tersedia.');
        }

        $url = (string) $session->location;
        $host = parse_url($url, PHP_URL_HOST);

        if (
            ! $url ||
            parse_url($url, PHP_URL_SCHEME) !== 'https' ||
            $host !== 'meet.google.com'
        ) {
            abort(403, 'Link Google Meet tidak valid.');
        }

        return redirect()->away($url);
    }

    private function findActiveMentorSkill(int $userSkillId, bool $withRelations = false): UserSkill
    {
        $query = UserSkill::query()
            ->where('status', 'active')
            ->where('user_id', '!=', Auth::id())
            ->whereHas('user', function ($q): void {
                $q->where('status', 'active');
            });

        if ($withRelations) {
            $query->with(['user', 'skill']);
        }

        return $query->findOrFail($userSkillId);
    }
}
