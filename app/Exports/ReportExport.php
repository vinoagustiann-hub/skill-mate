<?php

namespace App\Exports;

use App\Models\User;
use App\Models\Skill;
use App\Models\MentoringSession;
use App\Models\LearningRequest;
use App\Models\SessionParticipant;
use App\Models\SessionReview;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class ReportExport implements FromCollection, WithEvents, WithTitle
{
    protected $tahun;

    public function __construct($tahun)
    {
        $this->tahun = $tahun;
    }

    public function collection(): Collection
    {
        $tahun = $this->tahun;

        // Ringkasan Data
        $totalPengguna = User::whereHas('role', function ($query) {
            $query->where('name', 'Siswa');
        })->whereYear('created_at', $tahun)->count();

        $totalSkill = Skill::whereYear('created_at', $tahun)->count();

        $totalSesi = MentoringSession::whereYear('created_at', $tahun)->count();

        $totalPermintaan = LearningRequest::whereYear('created_at', $tahun)->count();

        // Status Permintaan
        $requestStatuses = LearningRequest::selectRaw('status, COUNT(*) as total')
            ->whereYear('created_at', $tahun)
            ->groupBy('status')
            ->pluck('total', 'status');

        // Kehadiran Peserta
        $attendanceStatuses = SessionParticipant::selectRaw(
            'attendance_status, COUNT(*) as total'
        )
            ->whereHas('mentoringSession', function ($query) use ($tahun) {
                $query->whereYear('starts_at', $tahun);
            })
            ->groupBy('attendance_status')
            ->pluck('total', 'attendance_status');

        // Rekap Ulasan
        $totalReviews = SessionReview::whereYear('created_at', $tahun)->count();

        $averageRating = SessionReview::whereYear('created_at', $tahun)
            ->avg('rating') ?? 0;

        $ratingCounts = SessionReview::selectRaw('rating, COUNT(*) as total')
            ->whereYear('created_at', $tahun)
            ->groupBy('rating')
            ->pluck('total', 'rating');

        // Data Bulanan
        $monthlySessions = MentoringSession::selectRaw(
            'MONTH(created_at) as month, COUNT(*) as total'
        )
            ->whereYear('created_at', $tahun)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month');

        $monthlyRequests = LearningRequest::selectRaw(
            'MONTH(created_at) as month, COUNT(*) as total'
        )
            ->whereYear('created_at', $tahun)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month');

        $bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        // Susunan Data Excel
        $data = [
            ['LAPORAN SKILLMATE'],
            ['Tahun', $tahun],
            [],
            ['RINGKASAN DATA'],
            ['Total Pengguna', $totalPengguna],
            ['Total Skill', $totalSkill],
            ['Total Sesi Mentoring', $totalSesi],
            ['Total Permintaan Belajar', $totalPermintaan],
            [],
            ['REKAP STATUS PERMINTAAN'],
            ['Menunggu', $requestStatuses['pending'] ?? 0],
            ['Diterima', $requestStatuses['accepted'] ?? 0],
            ['Ditolak', $requestStatuses['rejected'] ?? 0],
            ['Dibatalkan', $requestStatuses['cancelled'] ?? 0],
            [],
            ['REKAP KEHADIRAN PESERTA'],
            ['Terdaftar', $attendanceStatuses['registered'] ?? 0],
            ['Hadir', $attendanceStatuses['present'] ?? 0],
            ['Tidak Hadir', $attendanceStatuses['absent'] ?? 0],
            [],
            ['REKAP ULASAN DAN RATING'],
            ['Total Ulasan', $totalReviews],
            ['Rata-rata Rating', round($averageRating, 2)],
        ];

        // Jumlah Rating
        for ($rating = 5; $rating >= 1; $rating--) {
            $data[] = [
                "Rating {$rating} Bintang",
                $ratingCounts[$rating] ?? 0,
            ];
        }

        $data[] = [];
        $data[] = ['REKAP BULANAN'];
        $data[] = ['Bulan', 'Jumlah Sesi Mentoring', 'Jumlah Permintaan Belajar'];

        foreach ($bulan as $nomor => $nama) {
            $data[] = [
                $nama,
                $monthlySessions[$nomor] ?? 0,
                $monthlyRequests[$nomor] ?? 0,
            ];
        }

        return collect($data);
    }

    public function title(): string
    {
        return 'Laporan SkillMate';
    }


    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();

                // Lebar kolom
                $sheet->getColumnDimension('A')->setWidth(34);
                $sheet->getColumnDimension('B')->setWidth(25);
                $sheet->getColumnDimension('C')->setWidth(32);

                // Font dasar
                $sheet->getStyle("A1:B{$lastRow}")->applyFromArray([
                    'font' => [
                        'name' => 'Arial',
                        'size' => 11,
                        'color' => ['rgb' => '333333'],
                    ],
                    'alignment' => [
                        'vertical' => 'center',
                    ],
                ]);

                // Judul laporan
                $sheet->mergeCells('A1:B1');

                $sheet->getStyle('A1:B1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 16,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => ['rgb' => '087F70'],
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                    ],
                ]);

                $sheet->getRowDimension(1)->setRowHeight(32);

                // Tahun laporan
                $sheet->getStyle('A2:B2')->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => [
                        'vertical' => 'center',
                    ],
                ]);

                // Daftar bagian laporan
                $sections = [
                    [3, 7],   // Ringkasan Data
                    [8, 12],  // Status Permintaan
                    [13, 16], // Kehadiran Peserta
                    [17, 24], // Ulasan dan Rating
                    [25, $lastRow], // Rekap Bulanan
                ];

                foreach ($sections as [$start, $end]) {

                    $range = $start === 25
                        ? "A{$start}:C{$end}"
                        : "A{$start}:B{$end}";

                    // Border tabel
                    $sheet->getStyle($range)->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => 'medium',
                                'color' => ['rgb' => '64748B'],
                            ],
                        ],
                    ]);
                }

                // Tampilan judul setiap bagian
                $sectionRows = [3, 8, 13, 17, 25];

                foreach ($sectionRows as $row) {

                    $sheet->mergeCells("A{$row}:B{$row}");

                    $sheet->getStyle("A{$row}:B{$row}")->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'color' => ['rgb' => 'FFFFFF'],
                            'size' => 11,
                        ],
                        'fill' => [
                            'fillType' => 'solid',
                            'startColor' => ['rgb' => '087F70'],
                        ],
                        'alignment' => [
                            'vertical' => 'center',
                        ],
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => 'medium',
                                'color' => ['rgb' => '475569'],
                            ],
                        ],
                    ]);

                    $sheet->getRowDimension($row)->setRowHeight(25);
                }

                // Header rekap bulanan
                $sheet->getStyle('A26:C26')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => ['rgb' => '475569'],
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'medium',
                            'color' => ['rgb' => '334155'],
                        ],
                    ],
                ]);

                $sheet->getRowDimension(26)->setRowHeight(30);

                // Rata tengah angka
                $sheet->getStyle("B4:C{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal('center');

                // Tinggi baris
                for ($row = 2; $row <= $lastRow; $row++) {
                    if (!in_array($row, $sectionRows) && $row !== 26) {
                        $sheet->getRowDimension($row)->setRowHeight(23);
                    }
                }

                // Filter rekap bulanan
                $sheet->setAutoFilter("A26:C{$lastRow}");

                // Pengaturan cetak
                $sheet->getPageSetup()->setOrientation(
                    \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
                );

                $sheet->getPageSetup()->setFitToPage(true);
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
            },
        ];
    }
}
