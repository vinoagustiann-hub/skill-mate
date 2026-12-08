
@extends('layouts.student')

@section('title', 'Sesi Mentoring')
@section('page-heading', 'Sesi Mentoring')

@section('content')

@php
    $totalSesi = $sessions->count();

    $sesiMendatang = $sessions->where('display_status', 'upcoming')->count();
    $sesiBerlangsung = $sessions->where('display_status', 'ongoing')->count();
    $sesiSelesai = $sessions->where('display_status', 'completed')->count();
@endphp

<style>
    .session-intro {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .session-intro h2 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .session-intro p {
        color: #7b8989;
        font-size: 14px;
        margin: 0;
    }

    .btn-teal {
        background: #087f70;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 10px 16px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-teal:hover {
        background: #066b5e;
        color: white;
    }

    .session-stat {
        background: white;
        border: 1px solid #edf0f0;
        border-radius: 10px;
        padding: 18px;
        height: 100%;
    }

    .session-stat small {
        color: #829090;
        font-size: 12px;
    }

    .session-stat h3 {
        font-size: 25px;
        font-weight: 700;
        margin: 9px 0 3px;
    }

    .session-toolbar {
        background: white;
        padding: 16px;
        border-radius: 10px;
        margin: 25px 0 20px;
        border: 1px solid #edf0f0;
    }

    .session-toolbar input,
    .session-toolbar select {
        border: 1px solid #e5ebeb;
        border-radius: 7px;
        padding: 10px 12px;
        font-size: 13px;
    }

    .session-card {
        background: white;
        border: 1px solid #edf0f0;
        border-radius: 11px;
        padding: 20px;
        height: 100%;
        transition: .2s;
    }

    .session-card:hover {
        border-color: #b8dcd5;
        box-shadow: 0 5px 18px rgba(0,0,0,.04);
    }

    .session-card h5 {
        font-size: 16px;
        font-weight: 700;
        margin: 14px 0 10px;
        line-height: 1.5;
    }

    .session-skill {
        display: inline-block;
        background: #e8f5f2;
        color: #087f70;
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
    }

    .meeting-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
    }

    .meeting-online {
        background: #e8f5f2;
        color: #087f70;
    }

    .meeting-offline {
        background: #edf0f0;
        color: #657373;
    }

    .session-description {
        color: #7b8989;
        font-size: 13px;
        line-height: 1.6;
        margin: 12px 0;
    }

    .session-info {
        border-top: 1px solid #edf0f0;
        padding-top: 13px;
        margin-top: 13px;
        font-size: 12px;
        color: #657373;
        line-height: 2;
    }

    .session-info a {
        color: #087f70;
        text-decoration: none;
        overflow-wrap: anywhere;
    }

    .session-info a:hover {
        text-decoration: underline;
    }

    .session-actions {
        display: flex;
        gap: 8px;
        margin-top: 17px;
    }

    .btn-detail {
        flex: 1;
        text-align: center;
        border: 1px solid #dce5e3;
        color: #526363;
        padding: 9px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 12px;
    }

    .btn-detail:hover {
        background: #f4f8f7;
        color: #087f70;
    }

    .status-badge {
        font-size: 11px;
        padding: 6px 9px;
        border-radius: 20px;
    }

    .status-upcoming {
        background: #eaf1ff;
        color: #4169a8;
    }

    .status-ongoing {
        background: #e3f6ee;
        color: #16835b;
    }

    .status-completed {
        background: #edf0f0;
        color: #657373;
    }

    .status-cancelled {
        background: #fdeaea;
        color: #c34d4d;
    }

    .empty-session {
        background: white;
        border: 1px dashed #cbd8d5;
        border-radius: 10px;
        padding: 55px 20px;
        text-align: center;
    }

    @media(max-width: 768px) {
        .session-intro {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="session-intro">
    <div>
        <h2>Sesi Mentoring</h2>
        <p>Kelola dan pantau sesi mentoring yang kamu selenggarakan.</p>
    </div>

    <a href="{{ route('student.sessions.create') }}" class="btn-teal">
        + Buat Sesi Baru
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- Statistik Sesi --}}
<div class="row g-3">

    <div class="col-md-3 col-6">
        <div class="session-stat">
            <small>Total Sesi</small>
            <h3>{{ $totalSesi }}</h3>
            <small>Seluruh sesi dibuat</small>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="session-stat">
            <small>Sesi Mendatang</small>
            <h3>{{ $sesiMendatang }}</h3>
            <small>Belum dimulai</small>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="session-stat">
            <small>Sedang Berlangsung</small>
            <h3>{{ $sesiBerlangsung }}</h3>
            <small>Aktif saat ini</small>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="session-stat">
            <small>Sesi Selesai</small>
            <h3>{{ $sesiSelesai }}</h3>
            <small>Telah diselesaikan</small>
        </div>
    </div>

</div>

{{-- Pencarian dan Filter --}}
<div class="session-toolbar">
    <div class="row g-2">

        <div class="col-md-8">
            <input type="text"
                   id="searchSession"
                   class="form-control"
                   placeholder="Cari nama sesi atau keahlian...">
        </div>

        <div class="col-md-4">
            <select id="filterStatus" class="form-select">
                <option value="">Semua Status</option>
                <option value="upcoming">Akan Datang</option>
                <option value="ongoing">Berlangsung</option>
                <option value="completed">Selesai</option>
                <option value="cancelled">Dibatalkan</option>
            </select>
        </div>

    </div>
</div>

@if ($sessions->count() > 0)

    <div class="row g-3" id="sessionList">

        @foreach ($sessions as $session)

            @php
                $statusLabels = [
                    'upcoming' => 'Akan Datang',
                    'ongoing' => 'Berlangsung',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                ];

                $status = $session->display_status;
                $statusLabel = $statusLabels[$status] ?? $status;
                $skillName = $session->userSkill->skill->name ?? '-';
                $meetingType = $session->meeting_type ?? 'offline';
                $meetingLabel = $meetingType === 'online' ? 'Online' : 'Offline';
            @endphp

            <div class="col-lg-6 session-item"
                 data-status="{{ $status }}"
                 data-search="{{ strtolower($session->title . ' ' . $skillName . ' ' . $meetingLabel) }}">

                <div class="session-card">

                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <span class="session-skill">
                            {{ $skillName }}
                        </span>

                        <span class="status-badge status-{{ $status }}">
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <h5>{{ $session->title }}</h5>

                    <p class="session-description">
                        {{ Str::limit($session->description, 120) }}
                    </p>

                    <div class="mb-2">
                        <span class="meeting-badge meeting-{{ $meetingType }}">
                            {{ $meetingLabel }}
                        </span>
                    </div>

                    <div class="session-info">

                        <div>
                            <strong>Jadwal:</strong>
                            {{ $session->starts_at->format('d M Y, H:i') }}
                        </div>

                        <div>
                            <strong>
                                {{ $meetingType === 'online' ? 'Google Meet:' : 'Lokasi:' }}
                            </strong>

                            @if ($meetingType === 'online')
                                <a href="{{ $session->location }}"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    Buka Link Meeting
                                </a>
                            @else
                                {{ $session->location }}
                            @endif
                        </div>

                        <div>
                            <strong>Kuota:</strong>
                            {{ $session->quota }} peserta
                        </div>

                    </div>

                    <div class="session-actions">
                        <a href="{{ route('student.sessions.show', $session->id) }}"
                           class="btn-detail">
                            Lihat Detail
                        </a>
                    </div>

                </div>
            </div>

        @endforeach

    </div>

    <div id="noSessionResult" class="empty-session mt-3" style="display:none;">
        <h5>Sesi Tidak Ditemukan</h5>
        <p class="text-muted mb-0">
            Coba gunakan kata kunci atau filter status lainnya.
        </p>
    </div>

@else

    <div class="empty-session">
        <h5>Belum Ada Sesi Mentoring</h5>
        <p class="text-muted">
            Kamu belum membuat sesi mentoring.
        </p>

        <a href="{{ route('student.sessions.create') }}" class="btn-teal">
            Buat Sesi Sekarang
        </a>
    </div>

@endif

<script>
    const searchInput = document.getElementById('searchSession');
    const statusFilter = document.getElementById('filterStatus');

    function filterSessions() {
        const keyword = searchInput.value.toLowerCase();
        const status = statusFilter.value;

        const items = document.querySelectorAll('.session-item');
        let visible = 0;

        items.forEach(item => {
            const searchText = item.dataset.search;
            const itemStatus = item.dataset.status;

            const matchSearch = searchText.includes(keyword);
            const matchStatus = status === '' || itemStatus === status;

            if (matchSearch && matchStatus) {
                item.style.display = '';
                visible++;
            } else {
                item.style.display = 'none';
            }
        });

        const noResult = document.getElementById('noSessionResult');

        if (noResult) {
            noResult.style.display = visible === 0 ? 'block' : 'none';
        }
    }

    searchInput?.addEventListener('input', filterSessions);
    statusFilter?.addEventListener('change', filterSessions);
</script>

@endsection
