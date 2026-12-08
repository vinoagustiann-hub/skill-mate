
@extends('layouts.student')

@section('title', 'Permintaan Masuk')
@section('page-heading', 'Permintaan Masuk')

@section('content')

<style>
    .request-page {
        padding: 5px 0;
    }

    .page-intro {
        margin-bottom: 24px;
    }

    .page-intro h2 {
        font-size: 23px;
        font-weight: 700;
        color: #263238;
        margin-bottom: 7px;
    }

    .page-intro p {
        color: #718096;
        margin: 0;
    }

    .alert-success-custom {
        background: #e8f5f2;
        color: #087f70;
        border: 1px solid #cce8e1;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
    }

    .alert-error-custom {
        background: #fff1f0;
        color: #b42318;
        border: 1px solid #f5c6c2;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
    }

    .request-card {
        background: white;
        border: 1px solid #e5eaea;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 18px;
    }

    .request-top {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        align-items: flex-start;
        margin-bottom: 18px;
    }

    .request-top h4 {
        color: #263238;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .request-top p {
        color: #849191;
        font-size: 13px;
        margin: 0;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff4db;
        color: #a36b00;
    }

    .status-accepted {
        background: #e3f5e9;
        color: #208447;
    }

    .status-rejected {
        background: #fde8e8;
        color: #c0392b;
    }

    .request-detail {
        background: #f7f9f9;
        padding: 16px;
        border-radius: 9px;
        margin-bottom: 18px;
    }

    .detail-item {
        margin-bottom: 13px;
    }

    .detail-item:last-child {
        margin-bottom: 0;
    }

    .detail-item label {
        display: block;
        font-size: 12px;
        color: #849191;
        margin-bottom: 4px;
    }

    .detail-item p {
        color: #344444;
        font-size: 14px;
        margin: 0;
        line-height: 1.6;
    }

    .request-actions {
        display: flex;
        gap: 10px;
    }

    .btn-accept,
    .btn-reject {
        border: none;
        padding: 10px 17px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-accept {
        background: #087f70;
        color: white;
    }

    .btn-reject {
        background: #fff0f0;
        color: #c0392b;
    }

    .empty-state {
        background: white;
        border: 1px solid #e5eaea;
        border-radius: 12px;
        padding: 55px 20px;
        text-align: center;
        color: #718096;
    }

    .empty-state h4 {
        color: #263238;
        margin-bottom: 8px;
    }

    @media (max-width: 600px) {
        .request-top {
            flex-direction: column;
        }

        .request-actions {
            flex-direction: column;
        }

        .request-actions button {
            width: 100%;
        }
    }
</style>

<div class="request-page">

    <div class="page-intro">
        <h2>Permintaan Belajar</h2>
        <p>Kelola permintaan belajar dari siswa yang ingin mempelajari keahlianmu.</p>
    </div>

    @if (session('success'))
        <div class="alert-success-custom">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert-error-custom">
            {{ session('error') }}
        </div>
    @endif

    @forelse ($requests as $item)

        <div class="request-card">

            <div class="request-top">
                <div>
                    <h4>{{ $item->requester->name }}</h4>
                    <p>
                        Mengajukan permintaan untuk belajar
                        {{ $item->userSkill->skill->name }}
                    </p>
                </div>

                <span class="status-badge status-{{ $item->status }}">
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

            <div class="request-detail">

                <div class="detail-item">
                    <label>Tujuan Belajar</label>
                    <p>{{ $item->learning_objective }}</p>
                </div>

                <div class="detail-item">
                    <label>Sesi Mentoring</label>
                    <p>{{ $item->mentoringSession->title }}</p>
                </div>

                <div class="detail-item">
                    <label>Jadwal Sesi</label>
                    <p>
                        {{ $item->mentoringSession->starts_at->format('d M Y, H:i') }}
                    </p>
                </div>

                <div class="detail-item">
                    <label>Waktu yang Diinginkan Siswa</label>
                    <p>
                        {{ $item->preferred_at->format('d M Y, H:i') }}
                    </p>
                </div>

                <div class="detail-item">
                    <label>Tanggal Pengajuan</label>
                    <p>
                        {{ $item->created_at->format('d M Y, H:i') }}
                    </p>
                </div>

            </div>

            @if ($item->status === 'pending')

                <div class="request-actions">

                    <form method="POST"
                          action="{{ route('student.learning-requests.update-status', $item->id) }}"
                          onsubmit="return confirm('Apakah kamu yakin ingin menerima permintaan ini?')">
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="accepted">

                        <button type="submit" class="btn-accept">
                            <i class="fas fa-check"></i>
                            Terima
                        </button>
                    </form>

                    <form method="POST"
                          action="{{ route('student.learning-requests.update-status', $item->id) }}"
                          onsubmit="return confirm('Apakah kamu yakin ingin menolak permintaan ini?')">
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="rejected">

                        <button type="submit" class="btn-reject">
                            <i class="fas fa-times"></i>
                            Tolak
                        </button>
                    </form>

                </div>

            @endif

        </div>

    @empty

        <div class="empty-state">
            <h4>Belum Ada Permintaan</h4>
            <p>Permintaan belajar dari siswa lain akan muncul di sini.</p>
        </div>

    @endforelse

</div>

@endsection
