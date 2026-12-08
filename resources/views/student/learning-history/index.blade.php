
@extends('layouts.student')

@section('title', 'Riwayat Belajar')
@section('page-heading', 'Riwayat Belajar')

@section('content')

<style>
    .history-container {
        padding: 5px 0;
    }

    .history-card {
        background: #fff;
        border: 1px solid #e5eaea;
        border-radius: 12px;
        padding: 24px;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
    }

    .history-table th,
    .history-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #edf0f0;
        text-align: left;
        vertical-align: middle;
    }

    .history-table th {
        color: #667575;
        font-size: 13px;
        font-weight: 600;
        background: #f8fafa;
    }

    .history-table td {
        color: #344444;
        font-size: 14px;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-present {
        color: #087f70;
        background: #e5f5f1;
    }

    .status-absent {
        color: #b45309;
        background: #fff4df;
    }

    .status-registered {
        color: #64748b;
        background: #f1f5f9;
    }

    .review-badge {
        color: #087f70;
        font-size: 13px;
        font-weight: 600;
    }

    .empty-history {
        text-align: center;
        padding: 55px 20px;
        color: #7b8989;
    }

    .empty-history i {
        font-size: 38px;
        margin-bottom: 12px;
        color: #aab8b8;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .history-statistics {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e5eaea;
        border-radius: 12px;
        padding: 20px;
    }

    .stat-card .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
        font-size: 17px;
    }

    .stat-card h3 {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #263238;
    }

    .stat-card p {
        font-size: 13px;
        color: #7b8989;
        margin: 0;
    }

    .stat-total .stat-icon {
        background: #e8f5f2;
        color: #087f70;
    }

    .stat-attended .stat-icon {
        background: #e5f5f1;
        color: #087f70;
    }

    .stat-pending .stat-icon {
        background: #fff4df;
        color: #b7791f;
    }

    .stat-review .stat-icon {
        background: #fff7e6;
        color: #d69e2e;
    }

    @media (max-width: 992px) {
        .history-statistics {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .history-statistics {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="history-container">
    <div class="history-statistics">

        <div class="stat-card stat-total">
            <div class="stat-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <h3>{{ $totalSessions }}</h3>
            <p>Total Sesi</p>
        </div>

        <div class="stat-card stat-attended">
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <h3>{{ $totalAttended }}</h3>
            <p>Sesi Dihadiri</p>
        </div>

        <div class="stat-card stat-pending">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <h3>{{ $totalNotCheckedIn }}</h3>
            <p>Belum Check-in</p>
        </div>

        <div class="stat-card stat-review">
            <div class="stat-icon">
                <i class="fas fa-star"></i>
            </div>
            <h3>{{ $totalReviews }}</h3>
            <p>Sesi Sudah Diulas</p>
        </div>
    </div>
    <div class="history-card">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">Riwayat Belajar Saya</h5>
            <p class="text-muted mb-0">
                Daftar sesi mentoring yang pernah kamu ikuti.
            </p>
        </div>

        @if ($participants->isEmpty())

            <div class="empty-history">
                <i class="fas fa-book-open"></i>
                <h6 class="fw-bold">Belum Ada Riwayat Belajar</h6>
                <p class="mb-0">
                    Sesi mentoring yang kamu ikuti akan muncul di sini.
                </p>
            </div>

        @else

        <div class="d-flex flex-wrap gap-2 mb-3">
            <div class="mb-3">
                <input type="text" id="historySearch" class="form-control" placeholder="Cari keahlian, mentor, atau sesi mentoring..." style="max-width: 350px;">
            </div>
            <select id="attendanceFilter" class="form-select" style="max-width: 200px;">
                <option value="">Semua Kehadiran</option>
                <option value="Hadir">Hadir</option>
                <option value="Belum Check-in">Belum Check-in</option>
                <option value="Tidak Hadir">Tidak Hadir</option>
            </select>
        </div>
            <div class="table-responsive">
                <table class="history-table" id="historyTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Keahlian</th>
                            <th>Mentor</th>
                            <th>Sesi Mentoring</th>
                            <th>Jadwal</th>
                            <th>Kehadiran</th>
                            <th>Ulasan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($participants as $index => $participant)
                            @php
                                $session = $participant->mentoringSession;
                                $review = $session->reviews->first();
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $session->userSkill->skill->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $session->userSkill->user->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $session->title }}
                                </td>

                                <td>
                                    {{ $session->starts_at
                                        ? $session->starts_at->format('d M Y, H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    @if ($participant->attendance_status === 'present')
                                        <span class="status-badge status-present">
                                            Hadir
                                        </span>
                                    @elseif ($participant->attendance_status === 'absent')
                                        <span class="status-badge status-absent">
                                            Tidak Hadir
                                        </span>
                                    @else
                                        <span class="status-badge status-registered">
                                            Belum Check-in
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if ($review)
                                        <span class="review-badge">
                                            <i class="fas fa-star"></i>
                                            {{ $review->rating }}/5
                                        </span>
                                    @elseif ($participant->attendance_status === 'present')
                                        <span class="text-muted">Belum diulas</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif

    </div>
</div>

@endsection


@push('scripts')
<script>
    $(document).ready(function () {
        let table = $('#historyTable').DataTable({
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            ordering: true,
            searching: true,
            dom: 'rt<"bottom"ip>',
            language: {
                emptyTable: "Belum ada riwayat belajar",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Selanjutnya"
                }
            }
        });

        // Search bar
        $('#historySearch').on('keyup', function () {
            table.search(this.value).draw();
        });

        // Filter status kehadiran
        $('#attendanceFilter').on('change', function () {
            table.column(5).search(this.value).draw();
        });
    });
</script>
@endpush
