<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\MentoringSession;
use App\Models\UserSkill;
use App\Models\SessionParticipant;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MentoringSessionController extends Controller
{

    public function index()
    {
        $sessions = MentoringSession::with([
            'userSkill.skill'
        ])
            ->where('created_by', Auth::id())
            // Sembunyikan sesi yang sudah berakhir lebih dari 24 jam
            ->where('ends_at', '>', now()->subDay())
            ->latest()
            ->get();

        // Tentukan status berdasarkan waktu aktual
        foreach ($sessions as $session) {
            if ($session->status === 'cancelled') {
                $session->display_status = 'cancelled';
            } elseif ($session->ends_at <= now()) {
                $session->display_status = 'completed';
            } elseif ($session->starts_at <= now()) {
                $session->display_status = 'ongoing';
            } else {
                $session->display_status = 'upcoming';
            }
        }

        return view('student.sessions.index', compact('sessions'));
    }


    public function create()
    {
        $userSkills = UserSkill::with('skill')
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->get();

        return view('student.sessions.create', compact('userSkills'));
    }

    public function store(Request $request, QrCodeService $qrCodeService)
    {
        $validated = $request->validate([
    'user_skill_id' => 'required|integer',
    'title' => 'required|string|max:255',
    'description' => 'required|string',
    'starts_at' => 'required|date|after:now',
    'ends_at' => 'required|date|after:starts_at',
    'meeting_type' => 'required|in:offline,online',
    'location' => [
        'required',
        'string',
        'max:500',
        function ($attribute, $value, $fail) use ($request) {
            if (
                $request->meeting_type === 'online' &&
                !preg_match('/^https:\/\/meet\.google\.com\//i', $value)
            ) {
                $fail('Link mentoring online harus menggunakan Google Meet.');
            }
        },
    ],
], [
    'meeting_type.required' => 'Silakan pilih metode mentoring.',
    'location.required' => 'Lokasi atau link meeting wajib diisi.',
]);

        // Pastikan skill benar-benar milik siswa yang login
        $userSkill = UserSkill::where('id', $validated['user_skill_id'])
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->firstOrFail();

        // Ambil pengaturan platform
        $settingsPath = storage_path('app/skillmate-settings.json');

        $settings = File::exists($settingsPath)
            ? json_decode(File::get($settingsPath), true) ?? []
            : [];

        $quota = (int) ($settings['default_quota'] ?? 15);
        $qrExpiry = (int) ($settings['qr_expiry'] ?? 10);

        // Tentukan waktu presensi
        $startsAt = \Carbon\Carbon::parse($validated['starts_at']);
        $endsAt = \Carbon\Carbon::parse($validated['ends_at']);

        // Tentukan masa berlaku QR Code dari pengaturan Admin
        $qrExpiresAt = $startsAt->copy()->addMinutes($qrExpiry);

        // QR Code tidak boleh berlaku melebihi waktu berakhir sesi
        if ($qrExpiresAt->gt($endsAt)) {
            $qrExpiresAt = $endsAt->copy();
        }

        // Buat sesi mentoring
        $session = MentoringSession::create([
            'user_skill_id' => $userSkill->id,
            'created_by' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'location' => $validated['location'],
            'meeting_type' => $validated['meeting_type'],
            'quota' => $quota,
            'qr_token' => Str::random(64),
            'qr_expires_at' => $qrExpiresAt,
            'checkin_opens_at' => $startsAt,
            'checkin_closes_at' => $endsAt,
            'status' => 'upcoming',
        ]);

        // Hasilkan gambar QR Code
        $qrCodeService->generate(
            url('/student/check-in/' . $session->qr_token),
            'session-' . $session->id
        );

        return redirect()
            ->route('student.sessions.show', $session->id)
            ->with('success', 'Sesi mentoring berhasil dibuat dan QR Code telah dihasilkan.');
    }

    public function show($id)
    {
        $session = MentoringSession::with([
            'userSkill.skill',
            'participants.student',
            'reviews.reviewer',
        ])
            ->where('created_by', Auth::id())
            ->findOrFail($id);

        return view('student.sessions.show', compact('session'));
    }

    public function edit($id)
    {
        $session = MentoringSession::with('userSkill.skill')
            ->where('created_by', Auth::id())
            ->findOrFail($id);

        if (
            $session->status === 'cancelled' ||
            $session->starts_at <= now() ||
            $session->ends_at <= now()
        ) {
            return redirect()
                ->route('student.sessions.show', $session->id)
                ->with('error', 'Sesi yang sudah berlangsung atau dibatalkan tidak dapat diedit.');
        }

        $userSkills = UserSkill::with('skill')
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->get();

        return view('student.sessions.edit', compact(
            'session',
            'userSkills'
        ));
    }


    public function update(Request $request, $id, QrCodeService $qrCodeService)
    {
        $session = MentoringSession::where('created_by', Auth::id())
            ->findOrFail($id);

        if (
            in_array($session->status, ['cancelled', 'completed']) ||
            $session->starts_at <= now() ||
            $session->ends_at <= now()
        ) {
            return redirect()
                ->route('student.sessions.show', $session->id)
                ->with('error', 'Sesi yang sudah berlangsung atau dibatalkan tidak dapat diedit.');
        }

        $validated = $request->validate([
            'user_skill_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'starts_at' => 'required|date|after:now',
            'ends_at' => 'required|date|after:starts_at',
            'meeting_type' => 'required|in:offline,online',
            'location' => [
                'required',
                'string',
                'max:500',
                function ($attribute, $value, $fail) use ($request) {
                    if (
                        $request->meeting_type === 'online' &&
                        !preg_match('/^https:\/\/meet\.google\.com\//i', $value)
                    ) {
                        $fail('Link mentoring online harus menggunakan Google Meet.');
                    }
                },
            ],
            'quota' => 'required|integer|min:1',
        ]);

        $userSkill = UserSkill::where('id', $validated['user_skill_id'])
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->firstOrFail();

        $registeredParticipants = SessionParticipant::where('session_id', $session->id)
            ->whereIn('attendance_status', ['registered', 'present'])
            ->count();

        if ($validated['quota'] < $registeredParticipants) {
            return back()
                ->withInput()
                ->with('error', 'Kuota tidak boleh lebih kecil dari jumlah peserta yang sudah terdaftar.');
        }

        $startsAt = Carbon::parse($validated['starts_at']);
        $endsAt = Carbon::parse($validated['ends_at']);

        // Ambil pengaturan masa berlaku QR Code
        $settingsPath = storage_path('app/skillmate-settings.json');

        $settings = File::exists($settingsPath)
            ? json_decode(File::get($settingsPath), true)
            : [];

        $qrExpiry = (int) ($settings['qr_expiry'] ?? 10);

        $qrExpiresAt = $startsAt->copy()->addMinutes($qrExpiry);

        if ($qrExpiresAt->gt($endsAt)) {
            $qrExpiresAt = $endsAt->copy();
        }

        $scheduleChanged = $session->starts_at->ne($startsAt) ||
            $session->ends_at->ne($endsAt);

        $session->update([
            'user_skill_id' => $userSkill->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'meeting_type' => $validated['meeting_type'],
            'location' => $validated['location'],
            'quota' => $validated['quota'],
            'checkin_opens_at' => $startsAt,
            'checkin_closes_at' => $endsAt,
            'qr_expires_at' => $qrExpiresAt,
            'qr_token' => $scheduleChanged
                ? Str::random(64)
                : $session->qr_token,
        ]);

        // Perbarui waktu pada permintaan belajar jika jadwal berubah
        if ($scheduleChanged) {
            $session->learningRequests()
                ->whereIn('status', ['pending', 'accepted'])
                ->update([
                    'preferred_at' => $startsAt,
                ]);

            // Buat ulang QR Code dengan token terbaru
            $qrCodeService->generate(
                url('/student/check-in/' . $session->qr_token),
                'session-' . $session->id
            );
        }

        return redirect()
            ->route('student.sessions.show', $session->id)
            ->with('success', 'Sesi mentoring berhasil diperbarui.');
    }


    public function showCheckIn($token)
{
    $session = MentoringSession::where('qr_token', $token)
        ->firstOrFail();

    if ($session->status === 'cancelled') {
        return back()->with(
            'error',
            'Sesi mentoring ini sudah dibatalkan. Check-in tidak dapat dilakukan.'
        );
    }

    $participant = SessionParticipant::where('session_id', $session->id)
        ->where('student_id', Auth::id())
        ->first();

    if (!$participant) {
        abort(403, 'Kamu tidak terdaftar sebagai peserta sesi ini.');
    }

    return view('student.sessions.check-in', compact('session'));
}

public function checkIn($token)
{
    $session = MentoringSession::where('qr_token', $token)
        ->firstOrFail();

    $participant = SessionParticipant::where('session_id', $session->id)
        ->where('student_id', Auth::id())
        ->first();

    if (!$participant) {
        abort(403, 'Kamu tidak terdaftar sebagai peserta sesi ini.');
    }

    if ($participant->attendance_status === 'present') {
        return back()->with('error', 'Kehadiran kamu sudah tercatat.');
    }

    if (
        !$session->checkin_opens_at ||
        !$session->checkin_closes_at ||
        now()->lt($session->checkin_opens_at) ||
        now()->gt($session->checkin_closes_at)
    ) {
        return back()->with('error', 'Check-in belum dibuka atau sudah ditutup.');
    }

    if (!$session->qr_expires_at || now()->gt($session->qr_expires_at)) {
        return back()->with('error', 'QR Code sudah kedaluwarsa.');
    }

    $participant->update([
        'attended_at' => now(),
        'attendance_status' => 'present',
    ]);

    return redirect()
        ->route('student.learning-requests.my-requests')
        ->with('success', 'Check-in berhasil! Kehadiran kamu sudah tercatat.');
}
}
