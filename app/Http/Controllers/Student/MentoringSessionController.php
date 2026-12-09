<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\MentoringSession;
use App\Models\SessionParticipant;
use App\Models\UserSkill;
use App\Services\QrCodeService;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MentoringSessionController extends Controller
{
    public function index(): View
    {
        $sessions = MentoringSession::with(['userSkill.skill'])
            ->where('created_by', Auth::id())
            ->where('ends_at', '>', now()->subDay())
            ->latest()
            ->get();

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

    public function create(): View
    {
        $userSkills = UserSkill::with('skill')
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->get();

        return view('student.sessions.create', compact('userSkills'));
    }

    public function store(Request $request, QrCodeService $qrCodeService): RedirectResponse
    {
        $validated = $this->validateSession($request);

        $userSkill = UserSkill::where('id', $validated['user_skill_id'])
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->firstOrFail();

        $settings = $this->getSettings();
        $quota = (int) ($settings['default_quota'] ?? 15);
        $startsAt = Carbon::parse($validated['starts_at']);
        $endsAt = Carbon::parse($validated['ends_at']);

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
            'qr_expires_at' => $this->calculateQrExpiry($startsAt, $endsAt, $settings),
            'checkin_opens_at' => $startsAt,
            'checkin_closes_at' => $endsAt,
            'status' => 'upcoming',
        ]);

        $qrCodeService->generate(
            url('/student/check-in/'.$session->qr_token),
            'session-'.$session->id
        );

        return redirect()
            ->route('student.sessions.show', $session->id)
            ->with('success', 'Sesi mentoring berhasil dibuat dan QR Code telah dihasilkan.');
    }

    public function show(int|string $id): View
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

    public function edit(int|string $id): View|RedirectResponse
    {
        $session = MentoringSession::with('userSkill.skill')
            ->where('created_by', Auth::id())
            ->findOrFail($id);

        if (! $this->isEditable($session)) {
            return redirect()
                ->route('student.sessions.show', $session->id)
                ->with('error', 'Sesi yang sudah berlangsung atau dibatalkan tidak dapat diedit.');
        }

        $userSkills = UserSkill::with('skill')
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->get();

        return view('student.sessions.edit', compact('session', 'userSkills'));
    }

    public function update(Request $request, int|string $id, QrCodeService $qrCodeService): RedirectResponse
    {
        $session = MentoringSession::where('created_by', Auth::id())->findOrFail($id);

        if (! $this->isEditable($session)) {
            return redirect()
                ->route('student.sessions.show', $session->id)
                ->with('error', 'Sesi yang sudah berlangsung atau dibatalkan tidak dapat diedit.');
        }

        $validated = $this->validateSession($request, true);

        $userSkill = UserSkill::where('id', $validated['user_skill_id'])
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->firstOrFail();

        $registeredParticipants = SessionParticipant::where('session_id', $session->id)
            ->whereIn('attendance_status', ['registered', 'present'])
            ->count();

        if ((int) $validated['quota'] < $registeredParticipants) {
            return back()
                ->withInput()
                ->with('error', 'Kuota tidak boleh lebih kecil dari jumlah peserta yang sudah terdaftar.');
        }

        $startsAt = Carbon::parse($validated['starts_at']);
        $endsAt = Carbon::parse($validated['ends_at']);
        $scheduleChanged = $session->starts_at->ne($startsAt) || $session->ends_at->ne($endsAt);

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
            'qr_expires_at' => $this->calculateQrExpiry($startsAt, $endsAt, $this->getSettings()),
            'qr_token' => $scheduleChanged ? Str::random(64) : $session->qr_token,
        ]);

        if ($scheduleChanged) {
            $session->learningRequests()
                ->whereIn('status', ['pending', 'accepted'])
                ->update(['preferred_at' => $startsAt]);

            $qrCodeService->generate(
                url('/student/check-in/'.$session->qr_token),
                'session-'.$session->id
            );
        }

        return redirect()
            ->route('student.sessions.show', $session->id)
            ->with('success', 'Sesi mentoring berhasil diperbarui.');
    }

    public function cancel(int|string $id): RedirectResponse
    {
        $session = MentoringSession::where('created_by', Auth::id())->findOrFail($id);

        if (! $this->isEditable($session)) {
            return redirect()
                ->route('student.sessions.show', $session->id)
                ->with('error', 'Sesi yang sudah berlangsung atau dibatalkan tidak dapat dibatalkan.');
        }

        $session->update(['status' => 'cancelled']);

        return redirect()
            ->route('student.sessions.show', $session->id)
            ->with('success', 'Sesi mentoring berhasil dibatalkan.');
    }

    public function showCheckIn(string $token): View|RedirectResponse
    {
        $session = MentoringSession::where('qr_token', $token)->firstOrFail();

        if ($session->status === 'cancelled') {
            return back()->with('error', 'Sesi mentoring ini sudah dibatalkan. Check-in tidak dapat dilakukan.');
        }

        $this->findRegisteredParticipant($session->id);

        return view('student.sessions.check-in', compact('session'));
    }

    public function checkIn(string $token): RedirectResponse
    {
        $session = MentoringSession::where('qr_token', $token)->firstOrFail();
        $participant = $this->findRegisteredParticipant($session->id);

        if ($participant->attendance_status === 'present') {
            return back()->with('error', 'Kehadiran kamu sudah tercatat.');
        }

        if (
            ! $session->checkin_opens_at ||
            ! $session->checkin_closes_at ||
            now()->lt($session->checkin_opens_at) ||
            now()->gt($session->checkin_closes_at)
        ) {
            return back()->with('error', 'Check-in belum dibuka atau sudah ditutup.');
        }

        if (! $session->qr_expires_at || now()->gt($session->qr_expires_at)) {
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

    /**
     * @return array<string, mixed>
     */
    private function validateSession(Request $request, bool $includeQuota = false): array
    {
        $rules = [
            'user_skill_id' => ['required', 'integer'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'meeting_type' => ['required', 'in:offline,online'],
            'location' => [
                'required',
                'string',
                'max:500',
                function (string $attribute, mixed $value, Closure $fail) use ($request): void {
                    if (
                        $request->input('meeting_type') === 'online' &&
                        ! preg_match('/^https:\/\/meet\.google\.com\//i', (string) $value)
                    ) {
                        $fail('Link mentoring online harus menggunakan Google Meet.');
                    }
                },
            ],
        ];

        if ($includeQuota) {
            $rules['quota'] = ['required', 'integer', 'min:1'];
        }

        return $request->validate($rules, [
            'meeting_type.required' => 'Silakan pilih metode mentoring.',
            'location.required' => 'Lokasi atau link meeting wajib diisi.',
        ]);
    }

    private function isEditable(MentoringSession $session): bool
    {
        return ! in_array($session->status, ['cancelled', 'completed'], true)
            && $session->starts_at > now()
            && $session->ends_at > now();
    }

    /**
     * @return array<string, mixed>
     */
    private function getSettings(): array
    {
        $path = storage_path('app/skillmate-settings.json');

        return File::exists($path)
            ? json_decode(File::get($path), true) ?? []
            : [];
    }

    /**
     * @param  array<string, mixed>  $settings
     */
    private function calculateQrExpiry(Carbon $startsAt, Carbon $endsAt, array $settings): Carbon
    {
        $qrExpiry = (int) ($settings['qr_expiry'] ?? 10);
        $qrExpiresAt = $startsAt->copy()->addMinutes($qrExpiry);

        return $qrExpiresAt->gt($endsAt) ? $endsAt->copy() : $qrExpiresAt;
    }

    private function findRegisteredParticipant(int $sessionId): SessionParticipant
    {
        $participant = SessionParticipant::where('session_id', $sessionId)
            ->where('student_id', Auth::id())
            ->first();

        if (! $participant) {
            abort(403, 'Kamu tidak terdaftar sebagai peserta sesi ini.');
        }

        return $participant;
    }
}
