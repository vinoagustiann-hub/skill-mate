<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\UserSkill;
use App\Models\MentoringSession;
use App\Models\LearningRequest;
use App\Models\SessionParticipant;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningRequestController extends Controller
{
    public function create($userSkillId)
    {
        $userSkill = UserSkill::with([
            'user',
            'skill'
        ])
            ->where('status', 'active')
            ->where('user_id', '!=', Auth::id())
            ->whereHas('user', function ($query) {
                $query->where('status', 'active');
            })
            ->findOrFail($userSkillId);

        $sessions = MentoringSession::where('user_skill_id', $userSkill->id)
            ->where('status', 'upcoming')
            ->where('starts_at', '>', now())
            ->orderBy('starts_at')
            ->get();

        return view('student.learning-requests.create', compact(
            'userSkill',
            'sessions'
        ));
    }

    public function store(Request $request, $userSkillId)
    {
        $userSkill = UserSkill::where('status', 'active')
            ->where('user_id', '!=', Auth::id())
            ->whereHas('user', function ($query) {
                $query->where('status', 'active');
            })
            ->findOrFail($userSkillId);

        $validated = $request->validate([
            'mentoring_session_id' => 'required|integer|exists:mentoring_sessions,id',
            'learning_objective' => 'required|string|max:2000',
        ]);

        $result = DB::transaction(function () use (
            $validated,
            $userSkill
        ) {
            // Ambil sesi dan kunci selama transaksi
            $session = MentoringSession::where('id', $validated['mentoring_session_id'])
                ->where('user_skill_id', $userSkill->id)
                ->where('status', 'upcoming')
                ->where('starts_at', '>', now())
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa apakah masih ada permintaan aktif
            $existingRequest = LearningRequest::where(
                'requester_id',
                Auth::id()
            )
                ->where('mentoring_session_id', $session->id)
                ->whereIn('status', ['pending', 'accepted'])
                ->exists();

            if ($existingRequest) {
                return 'Kamu sudah memiliki permintaan aktif untuk sesi ini.';
            }

            // Simpan permintaan belajar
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

        if ($result !== null) {
            return back()->with('error', $result);
        }

        return redirect()
            ->route('student.learning-requests.my-requests')
            ->with('success', 'Permintaan belajar berhasil dikirim.');
    }



    public function incoming()
    {
        $requests = LearningRequest::with([
            'requester',
            'userSkill.skill',
            'mentoringSession'
        ])
            ->whereHas('userSkill', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->where(function ($query) {
                // Permintaan yang belum diproses tetap ditampilkan
                $query->where('status', 'pending')

                    // Permintaan yang sudah diproses hanya tampil 24 jam
                    ->orWhere(function ($subQuery) {
                        $subQuery->whereIn('status', [
                            'accepted',
                            'rejected',
                            'cancelled',
                        ])
                        ->where('updated_at', '>=', now()->subDay());
                    });
            })
            ->latest()
            ->get();

        return view('student.learning-requests.incoming', compact('requests'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:accepted,rejected',
        ]);

        $result = DB::transaction(function () use ($id, $validated) {

            // Ambil permintaan dan pastikan milik mentor yang sedang login
            $learningRequest = LearningRequest::whereHas(
                'userSkill',
                function ($query) {
                    $query->where('user_id', Auth::id());
                }
            )
                ->lockForUpdate()
                ->findOrFail($id);

            // Pastikan permintaan belum pernah diproses
            if ($learningRequest->status !== 'pending') {
                return 'Permintaan ini sudah diproses.';
            }

            // Jika mentor menerima permintaan
            if ($validated['status'] === 'accepted') {

                // Ambil sesi dan kunci selama transaksi berlangsung
                $session = MentoringSession::whereKey(
                    $learningRequest->mentoring_session_id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                // Pastikan sesi masih bisa menerima peserta
                if (
                    $session->status !== 'upcoming' ||
                    $session->starts_at->lte(now())
                ) {
                    return 'Sesi mentoring sudah dimulai atau tidak tersedia.';
                }

                // Cek apakah siswa sudah terdaftar sebelumnya
                $alreadyRegistered = SessionParticipant::where(
                    'session_id',
                    $session->id
                )
                    ->where(
                        'student_id',
                        $learningRequest->requester_id
                    )
                    ->exists();

                // Hitung peserta yang masih menempati kuota
                if (!$alreadyRegistered) {

                    $participantCount = SessionParticipant::where(
                        'session_id',
                        $session->id
                    )
                        ->whereIn('attendance_status', [
                            'registered',
                            'present',
                        ])
                        ->count();

                    // Tolak penerimaan jika kuota sudah penuh
                    if ($participantCount >= $session->quota) {
                        return 'Maaf, kuota sesi mentoring sudah penuh.';
                    }
                }

                // Daftarkan siswa sebagai peserta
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

            // Perbarui status permintaan
            $learningRequest->update([
                'status' => $validated['status'],
            ]);

            return null;
        });

        // Jika ada kendala, tampilkan pesan error
        if ($result !== null) {
            return back()->with('error', $result);
        }

        return back()->with(
            'success',
            'Status permintaan belajar berhasil diperbarui.'
        );
    }



public function myRequests()
{
    $requests = LearningRequest::with([
        'userSkill.skill',
        'userSkill.user',
        'mentoringSession'
    ])
        ->where('requester_id', Auth::id())
        ->where(function ($query) {
            // Permintaan yang masih menunggu tetap ditampilkan
            $query->where('status', 'pending')

                // Permintaan ditolak atau dibatalkan:
                // ditampilkan selama 24 jam sejak perubahan status
                ->orWhere(function ($subQuery) {
                    $subQuery->whereIn('status', ['rejected', 'cancelled'])
                        ->where('updated_at', '>=', now()->subHours(24));
                })

                // Permintaan diterima:
                // ditampilkan sampai 24 jam setelah sesi berakhir
                ->orWhere(function ($subQuery) {
                    $subQuery->where('status', 'accepted')
                        ->whereHas('mentoringSession', function ($sessionQuery) {
                            $sessionQuery->where(
                                'ends_at',
                                '>=',
                                now()->subHours(24)
                            );
                        });
                });
        })
        ->latest()
        ->get();

    return view('student.learning-requests.my-requests', compact('requests'));
}


    public function openMeetingLink($id)
{
    $learningRequest = LearningRequest::with('mentoringSession')
        ->where('requester_id', Auth::id())
        ->findOrFail($id);

    if ($learningRequest->status !== 'accepted') {
        abort(403, 'Permintaan belajar belum diterima mentor.');
    }

    $session = $learningRequest->mentoringSession;

    if (!$session || $session->meeting_type !== 'online') {
        abort(403, 'Link meeting tidak tersedia.');
    }

    $url = $session->location;

    $host = parse_url($url, PHP_URL_HOST);

    if (
        !$url ||
        parse_url($url, PHP_URL_SCHEME) !== 'https' ||
        $host !== 'meet.google.com'
    ) {
        abort(403, 'Link Google Meet tidak valid.');
    }

    return redirect()->away($url);
}


}
