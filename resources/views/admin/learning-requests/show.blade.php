
@extends('layouts.admin')

@section('title', 'Detail Permintaan Belajar')
@section('page-heading', 'Detail Permintaan Belajar')

@section('content')

@php
    $statuses = [
        'pending' => ['Menunggu', 'pending'],
        'accepted' => ['Diterima', 'accepted'],
        'rejected' => ['Ditolak', 'rejected'],
        'cancelled' => ['Dibatalkan', 'cancelled'],
    ];

    $status = $statuses[$learningRequest->status]
        ?? ['Tidak diketahui', 'pending'];
@endphp

<style>
    .detail-header {
        margin-bottom: 25px;
    }

    .detail-header h2 {
        font-size: 22px;
        margin-bottom: 8px;
        color: #263b38;
    }

    .detail-header p {
        font-size: 14px;
        color: #849191;
    }

    .detail-card {
        background: white;
        padding: 25px;
        border: 1px solid #e5eaea;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .detail-card h3 {
        font-size: 16px;
        color: #263b38;
        margin: 0 0 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #edf0f0;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 22px;
    }

    .detail-item label {
        display: block;
        font-size: 12px;
        color: #849191;
        margin-bottom: 7px;
    }

    .detail-item p {
        font-size: 14px;
        color: #354747;
        margin: 0;
        font-weight: 500;
    }

    .detail-objective {
        background: #f7f9f9;
        padding: 15px;
        border-radius: 7px;
        color: #354747;
        font-size: 14px;
        line-height: 1.6;
    }

    .request-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .pending {
        background: #fff5df;
        color: #b98522;
    }

    .accepted {
        background: #e5f6ed;
        color: #29945d;
    }

    .rejected {
        background: #fdeaea;
        color: #d35d5d;
    }

    .cancelled {
        background: #edf0f2;
        color: #687780;
    }

    .btn-back {
        display: inline-block;
        padding: 10px 17px;
        background: #087f70;
        color: white;
        text-decoration: none;
        border-radius: 7px;
        font-size: 13px;
    }

    @media (max-width: 650px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="detail-header">
    <h2>Detail Permintaan Belajar</h2>
    <p>Informasi lengkap permintaan mentoring yang diajukan oleh siswa.</p>
</div>

<div class="detail-card">
    <h3>Informasi Permintaan</h3>

    <div class="detail-grid">
        <div class="detail-item">
            <label>Tanggal Pengajuan</label>
            <p>
                {{ $learningRequest->created_at
                    ? $learningRequest->created_at->format('d M Y, H:i')
                    : '-' }}
            </p>
        </div>

        <div class="detail-item">
            <label>Status Permintaan</label>
            <p>
                <span class="request-status {{ $status[1] }}">
                    {{ $status[0] }}
                </span>
            </p>
        </div>

        <div class="detail-item">
            <label>Waktu yang Diinginkan</label>
            <p>
                {{ $learningRequest->preferred_at
                    ? $learningRequest->preferred_at->format('d M Y, H:i')
                    : 'Belum ditentukan' }}
            </p>
        </div>

        <div class="detail-item">
            <label>Sesi Mentoring</label>
            <p>
                {{ $learningRequest->mentoringSession->title ?? 'Belum terhubung dengan sesi' }}
            </p>
        </div>
    </div>
</div>

<div class="detail-card">
    <h3>Informasi Siswa dan Mentor</h3>

    <div class="detail-grid">
        <div class="detail-item">
            <label>Siswa yang Mengajukan</label>
            <p>{{ $learningRequest->requester->name ?? '-' }}</p>
            <small>{{ $learningRequest->requester->email ?? '-' }}</small>
        </div>

        <div class="detail-item">
            <label>Mentor yang Dipilih</label>
            <p>{{ $learningRequest->userSkill->user->name ?? '-' }}</p>
            <small>{{ $learningRequest->userSkill->user->email ?? '-' }}</small>
        </div>

        <div class="detail-item">
            <label>Skill yang Diminta</label>
            <p>{{ $learningRequest->userSkill->skill->name ?? '-' }}</p>
        </div>

        <div class="detail-item">
            <label>Tingkat Kemampuan Mentor</label>
            <p>{{ ucfirst($learningRequest->userSkill->proficiency ?? '-') }}</p>
        </div>
    </div>
</div>

<div class="detail-card">
    <h3>Tujuan Pembelajaran</h3>

    <div class="detail-objective">
        {{ $learningRequest->learning_objective ?? 'Tidak ada tujuan pembelajaran.' }}
    </div>
</div>

<a href="{{ route('admin.learning-requests.index') }}" class="btn-back">
    Kembali ke Daftar Permintaan
</a>

@endsection
