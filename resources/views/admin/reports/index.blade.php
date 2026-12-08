@extends('layouts.admin')

@section('title', 'Laporan')
@section('page-heading', 'Laporan')

@section('content')

<div class="container-fluid">

    {{-- Filter Tahun --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">

                <form method="GET"
                    action="{{ route('admin.reports.index') }}"
                    class="d-flex flex-wrap align-items-center gap-3">

                    <label for="tahun" class="fw-semibold mb-0">
                        Pilih Tahun:
                    </label>

                    <select name="tahun" id="tahun"
                        class="form-select" style="max-width: 150px;">

                        @for ($i = date('Y'); $i >= date('Y') - 5; $i--)
                            <option value="{{ $i }}"
                                {{ $tahun == $i ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                        @endfor

                    </select>

                    <button type="submit" class="btn btn-success">
                        Tampilkan
                    </button>
                </form>

                <a href="{{ route('admin.reports.export', ['tahun' => $tahun]) }}"
                    class="btn btn-outline-success">
                    <i class="fas fa-file-excel me-1"></i>
                    Export Excel
                </a>

            </div>
        </div>
    </div>


    {{-- Ringkasan Data --}}
    <div class="row g-3 mb-4">

        @php
            $cards = [
                ['label' => 'Total Pengguna', 'value' => $totalPengguna, 'icon' => 'fa-users'],
                ['label' => 'Total Skill', 'value' => $totalSkill, 'icon' => 'fa-lightbulb'],
                ['label' => 'Total Sesi Mentoring', 'value' => $totalSesi, 'icon' => 'fa-calendar-check'],
                ['label' => 'Total Permintaan', 'value' => $totalPermintaan, 'icon' => 'fa-file-lines'],
            ];
        @endphp

        @foreach ($cards as $card)
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-3 p-3 me-3"
                            style="background: #e5f5f2; color: #087f70;">
                            <i class="fas {{ $card['icon'] }} fa-lg"></i>
                        </div>

                        <div>
                            <p class="text-muted mb-1">
                                {{ $card['label'] }}
                            </p>
                            <h4 class="fw-bold mb-0">
                                {{ number_format($card['value']) }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>

    {{-- Status Permintaan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0">Rekap Status Permintaan Belajar</h5>
        </div>

        <div class="card-body px-4">
            @php
                $statuses = [
                    'pending' => 'Menunggu',
                    'accepted' => 'Diterima',
                    'rejected' => 'Ditolak',
                    'cancelled' => 'Dibatalkan',
                ];
            @endphp

            <div class="row g-3">
                @foreach ($statuses as $key => $label)
                    <div class="col-md-3">
                        <div class="p-3 rounded-3"
                            style="background: #f8fafc;">
                            <p class="text-muted mb-1">{{ $label }}</p>
                            <h4 class="fw-bold mb-0">
                                {{ number_format($requestStatuses[$key] ?? 0) }}
                            </h4>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Rekap Kehadiran --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0">Rekap Kehadiran Peserta</h5>
            <small class="text-muted">
                Berdasarkan tahun pelaksanaan sesi {{ $tahun }}
            </small>
        </div>

        <div class="card-body px-4">
            <div class="row g-3">

                <div class="col-md-4">
                    <div class="p-3 rounded-3"
                        style="background: #f8fafc;">
                        <p class="text-muted mb-1">Terdaftar</p>
                        <h4 class="fw-bold mb-0">
                            {{ number_format($attendanceStatuses['registered'] ?? 0) }}
                        </h4>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3 rounded-3"
                        style="background: #f8fafc;">
                        <p class="text-muted mb-1">Hadir</p>
                        <h4 class="fw-bold text-success mb-0">
                            {{ number_format($attendanceStatuses['present'] ?? 0) }}
                        </h4>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-3 rounded-3"
                        style="background: #f8fafc;">
                        <p class="text-muted mb-1">Tidak Hadir</p>
                        <h4 class="fw-bold text-danger mb-0">
                            {{ number_format($attendanceStatuses['absent'] ?? 0) }}
                        </h4>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Rekap Ulasan dan Rating --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0">Rekap Ulasan dan Rating</h5>
            <small class="text-muted">
                Berdasarkan tahun {{ $tahun }}
            </small>
        </div>

        <div class="card-body px-4">

            {{-- Ringkasan Ulasan --}}
            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <div class="p-3 rounded-3" style="background: #f8fafc;">
                        <p class="text-muted mb-1">Total Ulasan</p>
                        <h4 class="fw-bold mb-0">
                            {{ number_format($totalReviews) }}
                        </h4>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 rounded-3" style="background: #f8fafc;">
                        <p class="text-muted mb-1">Rata-rata Rating</p>
                        <h4 class="fw-bold text-warning mb-0">
                            <i class="fas fa-star"></i>
                            {{ number_format($averageRating, 1) }} / 5
                        </h4>
                    </div>
                </div>

            </div>

            {{-- Jumlah Rating --}}
            <h6 class="fw-semibold mb-3">Jumlah Rating Berdasarkan Bintang</h6>

            @for ($rating = 5; $rating >= 1; $rating--)
                <div class="d-flex align-items-center gap-3 mb-3">

                    <div style="min-width: 75px;">
                        <span class="fw-semibold">{{ $rating }}</span>
                        <i class="fas fa-star text-warning"></i>
                    </div>

                    <div class="progress flex-grow-1" style="height: 12px;">
                        <div
                            class="progress-bar"
                            role="progressbar"
                            style="width: {{ $totalReviews > 0 ? (($ratingCounts[$rating] ?? 0) / $totalReviews) * 100 : 0 }}%; background-color: #087f70;"
                        ></div>
                    </div>

                    <div style="min-width: 35px; text-align: right;">
                        {{ $ratingCounts[$rating] ?? 0 }}
                    </div>

                </div>
            @endfor

        </div>
    </div>

    {{-- Rekap Bulanan --}}
    <div class="row g-3">

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">
                        Rekap Sesi Mentoring {{ $tahun }}
                    </h5>
                </div>

                <div class="card-body px-4">
                    @php
                        $bulan = [
                            1 => 'Januari', 2 => 'Februari',
                            3 => 'Maret', 4 => 'April',
                            5 => 'Mei', 6 => 'Juni',
                            7 => 'Juli', 8 => 'Agustus',
                            9 => 'September', 10 => 'Oktober',
                            11 => 'November', 12 => 'Desember',
                        ];
                    @endphp

                    @foreach ($bulan as $nomor => $nama)
                        @php
                            $jumlah = $monthlySessions->firstWhere('month', $nomor)->total ?? 0;
                        @endphp

                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span>{{ $nama }}</span>
                            <strong>{{ $jumlah }} sesi</strong>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">
                        Rekap Permintaan Belajar {{ $tahun }}
                    </h5>
                </div>

                <div class="card-body px-4">
                    @foreach ($bulan as $nomor => $nama)
                        @php
                            $jumlah = $monthlyRequests->firstWhere('month', $nomor)->total ?? 0;
                        @endphp

                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span>{{ $nama }}</span>
                            <strong>{{ $jumlah }} permintaan</strong>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    {{-- Grafik Laporan --}}
    <div class="row g-3 mt-1">

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Grafik Sesi Mentoring</h5>
                    <small class="text-muted">
                        Per bulan pada tahun {{ $tahun }}
                    </small>
                </div>

                <div class="card-body">
                    <canvas id="sessionChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Grafik Permintaan Belajar</h5>
                    <small class="text-muted">
                        Per bulan pada tahun {{ $tahun }}
                    </small>
                </div>

                <div class="card-body">
                    <canvas id="requestChart"></canvas>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const monthLabels = [
        'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
    ];

    const sessionData = @json(
        collect(range(1, 12))->map(function ($month) use ($monthlySessions) {
            return $monthlySessions->firstWhere('month', $month)->total ?? 0;
        })->values()
    );

    const requestData = @json(
        collect(range(1, 12))->map(function ($month) use ($monthlyRequests) {
            return $monthlyRequests->firstWhere('month', $month)->total ?? 0;
        })->values()
    );

    new Chart(document.getElementById('sessionChart'), {
        type: 'bar',
        data: {
            labels: monthLabels,
            datasets: [{
                label: 'Jumlah Sesi',
                data: sessionData,
                backgroundColor: '#087f70',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('requestChart'), {
        type: 'line',
        data: {
            labels: monthLabels,
            datasets: [{
                label: 'Jumlah Permintaan',
                data: requestData,
                borderColor: '#087f70',
                backgroundColor: 'rgba(8, 127, 112, 0.12)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>
@endpush
