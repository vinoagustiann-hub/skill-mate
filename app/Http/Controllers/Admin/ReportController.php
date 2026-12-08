<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Skill;
use App\Models\MentoringSession;
use App\Models\LearningRequest;
use App\Models\SessionReview;
use App\Models\SessionParticipant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'tahun' => 'nullable|integer|min:2020|max:' . date('Y'),
        ]);

        $tahun = $validated['tahun'] ?? date('Y');

        // TOTAL PENGGUNA SISWA
        $totalPengguna = User::whereHas('role', function ($query) {
            $query->where('name', 'Siswa');
        })
            ->whereYear('created_at', $tahun)
            ->count();

        // TOTAL SKILL
        $totalSkill = Skill::whereYear('created_at', $tahun)
            ->count();

        // TOTAL SESI MENTORING
        $totalSesi = MentoringSession::whereYear('created_at', $tahun)
            ->count();

        // TOTAL PERMINTAAN BELAJAR
        $totalPermintaan = LearningRequest::whereYear('created_at', $tahun)
            ->count();

        // REKAP STATUS PERMINTAAN
        $requestStatuses = LearningRequest::select(
            'status',
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('created_at', $tahun)
            ->groupBy('status')
            ->pluck('total', 'status');

        // REKAP SESI MENTORING PER BULAN
        $monthlySessions = MentoringSession::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('created_at', $tahun)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('month')
            ->get();

        // REKAP PERMINTAAN BELAJAR PER BULAN
        $monthlyRequests = LearningRequest::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('created_at', $tahun)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('month')
            ->get();

        $attendanceStatuses = SessionParticipant::select(
        'attendance_status',
        DB::raw('COUNT(*) as total')
    )
        ->whereHas('mentoringSession', function ($query) use ($tahun) {
            $query->whereYear('starts_at', $tahun);
        })
        ->groupBy('attendance_status')
        ->pluck('total', 'attendance_status');

        // Rekap Ulasan
        $totalReviews = SessionReview::whereYear('created_at', $tahun)
            ->count();

        $averageRating = SessionReview::whereYear('created_at', $tahun)
            ->avg('rating') ?? 0;

        $ratingCounts = SessionReview::select(
            'rating',
            DB::raw('COUNT(*) as total')
        )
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

    public function export(Request $request)
    {
        $validated = $request->validate([
            'tahun' => 'required|integer|min:2020|max:' . date('Y'),
        ]);

        $tahun = $validated['tahun'];

        return Excel::download(
            new ReportExport($tahun),
            'Laporan-SkillMate-' . $tahun . '.xlsx'
        );
    }
}
