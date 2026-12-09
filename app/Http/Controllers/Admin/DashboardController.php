<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ReportExport;
use App\Http\Controllers\Controller;
use App\Models\LearningRequest;
use App\Models\MentoringSession;
use App\Models\SessionParticipant;
use App\Models\SessionReview;
use App\Models\Skill;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPengguna = User::whereHas('role', function ($query): void {
            $query->where('name', 'Siswa');
        })->count();

        $totalSkill = Skill::count();
        $totalSesi = MentoringSession::count();
        $totalPermintaan = LearningRequest::count();

        $recentSessions = MentoringSession::with(['userSkill.user', 'userSkill.skill'])
            ->latest()
            ->take(3)
            ->get();

        $recentRequests = LearningRequest::with(['requester', 'userSkill.skill'])
            ->latest()
            ->take(3)
            ->get();

        $monthlySessions = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthlySessions->push([
                'month' => $month->translatedFormat('M'),
                'total' => MentoringSession::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
            ]);
        }

        $requestStatuses = [
            'pending' => LearningRequest::where('status', 'pending')->count(),
            'accepted' => LearningRequest::where('status', 'accepted')->count(),
            'rejected' => LearningRequest::where('status', 'rejected')->count(),
        ];

        $sessionActivities = MentoringSession::latest()
            ->take(4)
            ->get()
            ->map(fn (MentoringSession $session): array => [
                'title' => 'Sesi mentoring baru dibuat',
                'description' => $session->title,
                'created_at' => $session->created_at,
            ]);

        $requestActivities = LearningRequest::with('userSkill.skill')
            ->latest()
            ->take(4)
            ->get()
            ->map(fn (LearningRequest $item): array => [
                'title' => 'Permintaan belajar baru',
                'description' => $item->userSkill?->skill?->name ?? 'Skill tidak tersedia',
                'created_at' => $item->created_at,
            ]);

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

    public function reports(Request $request): View
    {
        $validated = $request->validate([
            'tahun' => 'nullable|integer|min:2020|max:'.date('Y'),
        ]);

        $tahun = (int) ($validated['tahun'] ?? date('Y'));

        $totalPengguna = User::whereHas('role', function ($query): void {
            $query->where('name', 'Siswa');
        })->whereYear('created_at', $tahun)->count();

        $totalSkill = Skill::whereYear('created_at', $tahun)->count();
        $totalSesi = MentoringSession::whereYear('created_at', $tahun)->count();
        $totalPermintaan = LearningRequest::whereYear('created_at', $tahun)->count();

        $requestStatuses = LearningRequest::select('status', DB::raw('COUNT(*) as total'))
            ->whereYear('created_at', $tahun)
            ->groupBy('status')
            ->pluck('total', 'status');

        $monthlySessions = MentoringSession::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('created_at', $tahun)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('month')
            ->get();

        $monthlyRequests = LearningRequest::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('created_at', $tahun)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('month')
            ->get();

        $attendanceStatuses = SessionParticipant::select('attendance_status', DB::raw('COUNT(*) as total'))
            ->whereHas('mentoringSession', function ($query) use ($tahun): void {
                $query->whereYear('starts_at', $tahun);
            })
            ->groupBy('attendance_status')
            ->pluck('total', 'attendance_status');

        $totalReviews = SessionReview::whereYear('created_at', $tahun)->count();
        $averageRating = SessionReview::whereYear('created_at', $tahun)->avg('rating') ?? 0;

        $ratingCounts = SessionReview::select('rating', DB::raw('COUNT(*) as total'))
            ->whereYear('created_at', $tahun)
            ->groupBy('rating')
            ->pluck('total', 'rating');

        return view('admin.reports.index', compact(
            'tahun',
            'totalPengguna',
            'totalSkill',
            'totalSesi',
            'totalPermintaan',
            'requestStatuses',
            'monthlySessions',
            'monthlyRequests',
            'attendanceStatuses',
            'totalReviews',
            'averageRating',
            'ratingCounts'
        ));
    }

    public function exportReport(Request $request): BinaryFileResponse
    {
        $validated = $request->validate([
            'tahun' => 'required|integer|min:2020|max:'.date('Y'),
        ]);

        $tahun = (int) $validated['tahun'];

        return Excel::download(
            new ReportExport($tahun),
            'Laporan-SkillMate-'.$tahun.'.xlsx'
        );
    }

    public function settings(): View
    {
        $settings = $this->getSettings();

        return view('admin.settings.index', compact('settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'platform_name' => 'required|string|max:100',
            'description' => 'required|string|max:500',
            'platform_email' => 'required|email|max:100',
            'default_quota' => 'required|integer|min:1',
            'qr_expiry' => 'required|in:5,10,15,30',
        ]);

        File::ensureDirectoryExists(storage_path('app'));
        File::put(
            $this->settingsPath(),
            json_encode($validated, JSON_PRETTY_PRINT)
        );

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }

    private function settingsPath(): string
    {
        return storage_path('app/skillmate-settings.json');
    }

    /**
     * @return array<string, mixed>
     */
    private function getSettings(): array
    {
        $defaults = [
            'platform_name' => 'SkillMate',
            'description' => 'Platform berbagi keterampilan dan belajar bersama antar siswa.',
            'platform_email' => 'admin@skillmate.com',
            'default_quota' => 15,
            'qr_expiry' => 10,
        ];

        $path = $this->settingsPath();

        if (! File::exists($path)) {
            return $defaults;
        }

        $saved = json_decode(File::get($path), true);

        return array_merge($defaults, is_array($saved) ? $saved : []);
    }
}
