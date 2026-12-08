<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Models\SessionParticipant;
use App\Models\MentoringSession;

class MarkAbsentParticipants extends Command
{
    protected $signature = 'skillmate:mark-absent';

    protected $description = 'Mengubah status peserta menjadi tidak hadir jika sesi sudah berakhir';

    public function handle()
{
    Log::info('SkillMate Scheduler berjalan pada ' . now());

    // 1. Mengubah peserta yang belum check-in menjadi absent
    $updated = SessionParticipant::where('attendance_status', 'registered')
        ->whereHas('mentoringSession', function ($query) {
            $query->where('ends_at', '<=', now());
        })
        ->update([
            'attendance_status' => 'absent',
        ]);

    $this->info("Berhasil memperbarui {$updated} peserta menjadi Tidak Hadir.");

    // 2. Mengubah sesi yang sudah berakhir menjadi completed
    $completed = MentoringSession::whereIn('status', ['upcoming', 'ongoing'])
        ->where('ends_at', '<=', now())
        ->update([
            'status' => 'completed',
        ]);

    $this->info("Berhasil memperbarui {$completed} sesi menjadi selesai.");

    return Command::SUCCESS;
}
}
