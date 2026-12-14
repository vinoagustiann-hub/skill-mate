
@extends('layouts.student')

@section('title', 'Permintaan Saya')
@section('page-heading', 'Permintaan Saya')

@section('content')

<style>
    .request-card {
        background: #fff;
        border: 1px solid #e5eaea;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 16px;
    }

    .request-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .request-title {
        font-size: 18px;
        font-weight: 700;
        color: #263238;
        margin: 0;
    }

    .request-info {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .request-objective {
        background: #f8fafc;
        padding: 14px;
        border-radius: 8px;
        margin-top: 14px;
        color: #475569;
    }

    .meeting-link {
        display: inline-block;
        background: #087f70;
        color: white;
        padding: 9px 14px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        margin-top: 5px;
    }

    .meeting-link:hover {
        background: #06685d;
        color: white;
    }

    .meeting-locked {
        display: inline-block;
        background: #f1f5f9;
        color: #64748b;
        padding: 9px 14px;
        border-radius: 7px;
        font-size: 13px;
        margin-top: 5px;
    }

    .status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff4d6;
        color: #9a6700;
    }

    .status-accepted {
        background: #dcfce7;
        color: #15803d;
    }

    .status-rejected {
        background: #fee2e2;
        color: #b91c1c;
    }

    .status-cancelled {
        background: #e2e8f0;
        color: #475569;
    }

    .empty-state {
        background: #fff;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        padding: 45px 20px;
        text-align: center;
        color: #64748b;
    }

    .date-search {
        display: flex;
        align-items: end;
        gap: 12px;
        padding: 16px;
        margin-bottom: 20px;
        background: #fff;
        border: 1px solid #e5ece9;
        border-radius: 10px;
    }

    .date-search-input {
        flex: 1;
    }

    .date-search-input label {
        display: block;
        margin-bottom: 7px;
        font-size: 13px;
        color: #53615e;
    }

    .date-search-input input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e9e7;
        border-radius: 7px;
        font-size: 13px;
    }

    .btn-search,
    .btn-reset {
        padding: 10px 18px;
        border-radius: 7px;
        font-size: 13px;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-search {
        border: none;
        background: #087f70;
        color: white;
    }

    .btn-reset {
        background: #f1f4f3;
        color: #53615e;
    }

    @media (max-width: 600px) {
        .date-search {
            flex-wrap: wrap;
        }

        .date-search-input {
            flex-basis: 100%;
        }
    }
</style>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="mb-4">
    <h4>Daftar Permintaan Belajar</h4>
    <p class="text-muted">
        Pantau permintaan mentoring yang sudah kamu kirim kepada mentor.
    </p>
</div>

<form action="{{ route('student.learning-requests.my-requests') }}"
    method="GET"
    class="date-search">

    <div class="date-search-input">
        <label for="date">Cari berdasarkan tanggal permintaan</label>

        <input
            type="date"
            id="date"
            name="date"
            value="{{ request('date') }}"
        >
    </div>

    <button type="submit" class="btn-search">
        Cari
    </button>

    @if(request()->filled('date'))
        <a href="{{ route('student.learning-requests.my-requests') }}"
            class="btn-reset">
            Reset
        </a>
    @endif
</form>

@forelse ($requests as $item)
    <div class="request-card">

        <div class="request-header">
            <h5 class="request-title">
                {{ $item->userSkill->skill->name }}
            </h5>

            <span class="status status-{{ $item->status }}">
                @switch($item->status)
                    @case('pending')
                        Menunggu
                        @break
                    @case('accepted')
                        Diterima
                        @break
                    @case('rejected')
                        Ditolak
                        @break
                    @case('cancelled')
                        Dibatalkan
                        @break
                @endswitch
            </span>
        </div>

        <div class="request-info">
            <i class="fas fa-user"></i>
            Mentor: {{ $item->userSkill->user->name }}
        </div>

        <div class="request-info">
            <i class="fas fa-calendar"></i>
            Sesi: {{ $item->mentoringSession->title }}
        </div>

        <div class="request-info">
            <i class="fas fa-clock"></i>
            Jadwal sesi:
            {{ $item->mentoringSession->starts_at->format('d M Y, H:i') }}
            -
            {{ $item->mentoringSession->ends_at->format('H:i') }}
        </div>

        <div class="request-info">
            <i class="fas fa-video"></i>
            Metode:
            {{ $item->mentoringSession->meeting_type === 'online' ? 'Online' : 'Offline' }}
        </div>

        @if ($item->mentoringSession->meeting_type === 'online')

            <div class="mt-3">
                <strong class="d-block mb-2">
                    <i class="fas fa-link"></i>
                    Link Google Meet
                </strong>

                @if ($item->status === 'accepted' && $item->mentoringSession->location)
                    <a href="{{ route('student.learning-requests.meeting', $item->id) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="meeting-link">
                        <i class="fas fa-video"></i>
                        Buka Google Meet
                    </a>
                @elseif ($item->status === 'accepted')
                    <span class="meeting-locked">
                        Link belum ditambahkan oleh mentor.
                    </span>
                @else
                    <span class="meeting-locked">
                        <i class="fas fa-lock"></i>
                        Link akan tersedia setelah permintaan diterima.
                    </span>
                @endif
            </div>

        @else

            <div class="request-info mt-3">
                <i class="fas fa-map-marker-alt"></i>
                Lokasi: {{ $item->mentoringSession->location }}
            </div>

        @endif

        @if ($item->status === 'accepted')
        <div class="mt-3">
            <a href="{{ route('student.check-in.show', $item->mentoringSession->qr_token) }}"
                class="meeting-link">
                <i class="fas fa-qrcode"></i>
                Check-in Sesi
            </a>
        </div>
        @endif

        @if (
            $item->status === 'accepted' &&
            $item->mentoringSession &&
            $item->mentoringSession->participants
                ->where('student_id', auth()->id())
                ->where('attendance_status', 'present')
                ->isNotEmpty()
        )
            <div class="mt-3">
                <a href="{{ route('student.reviews.create', $item->mentoring_session_id) }}"
                class="meeting-link">
                    <i class="fas fa-star"></i>
                    Beri Ulasan
                </a>
            </div>
        @endif

        <div class="request-objective">
            <strong>Tujuan Belajar</strong>
            <p class="mb-0 mt-2">
                {{ $item->learning_objective }}
            </p>
        </div>

        <div class="request-info mt-3 mb-0">
            Dikirim pada:
            {{ $item->created_at->format('d M Y, H:i') }}
        </div>

    </div>
@empty
    <div class="empty-state">
        <i class="fas fa-inbox fa-3x mb-3"></i>
        <h5>Belum Ada Permintaan</h5>
        <p class="mb-3">
            Kamu belum mengirim permintaan belajar kepada mentor.
        </p>
        <a href="{{ route('student.explore-skills.index') }}"
           class="btn btn-primary">
            Jelajahi Keahlian
        </a>
    </div>
@endforelse

@endsection
