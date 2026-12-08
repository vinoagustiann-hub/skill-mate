<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Skill;
use App\Models\MentoringSession;
use App\Models\LearningRequest;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalPengguna = User::whereHas('role', function ($query) {
            $query->where('name', 'Siswa');
        })->count();

        $totalSkill = Skill::count();
        $totalSesi = MentoringSession::count();
        $totalPermintaan = LearningRequest::count();

        // Aktivitas sesi mentoring terbaru
        $recentSessions = MentoringSession::with([
            'userSkill.user',
            'userSkill.skill'
        ])
            ->latest()
            ->take(3)
            ->get();

        // Permintaan belajar terbaru
        $recentRequests = LearningRequest::with([
            'requester',
            'userSkill.skill'
        ])
            ->latest()
            ->take(3)
            ->get();

        // Grafik sesi mentoring 6 bulan terakhir
        $monthlySessions = collect();

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);

            $monthlySessions->push([
                'month' => $month->translatedFormat('M'),
                'total' => MentoringSession::whereYear(
                    'created_at',
                    $month->year
                )->whereMonth(
                    'created_at',
                    $month->month
                )->count(),
            ]);
        }

        // Ringkasan status permintaan belajar
        $requestStatuses = [
            'pending' => LearningRequest::where('status', 'pending')->count(),
            'accepted' => LearningRequest::where('status', 'accepted')->count(),
            'rejected' => LearningRequest::where('status', 'rejected')->count(),
        ];

        // Aktivitas sesi mentoring
        $sessionActivities = MentoringSession::latest()
            ->take(4)
            ->get()
            ->map(function ($session) {
                return [
                    'title' => 'Sesi mentoring baru dibuat',
                    'description' => $session->title,
                    'created_at' => $session->created_at,
                ];
            });

        // Aktivitas permintaan belajar
        $requestActivities = LearningRequest::with('userSkill.skill')
            ->latest()
            ->take(4)
            ->get()
            ->map(function ($request) {
                return [
                    'title' => 'Permintaan belajar baru',
                    'description' => $request->userSkill?->skill?->name
                        ?? 'Skill tidak tersedia',
                    'created_at' => $request->created_at,
                ];
            });

        // Gabungkan aktivitas terbaru
        $recentActivities = $sessionActivities
            ->concat($requestActivities)
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        return view('admin.dashboard', compact(
            'totalPengguna',
            'totalSkill',
            'totalSesi',
            'totalPermintaan',
            'recentSessions',
            'recentRequests',
            'monthlySessions',
            'requestStatuses',
            'recentActivities'
        ));
    }
}
