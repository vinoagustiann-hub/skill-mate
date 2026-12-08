
@extends('layouts.student')

@section('title', 'Detail Sesi Mentoring')
@section('page-heading', 'Detail Sesi Mentoring')

@section('content')

<style>
    .detail-card {
        background: #fff;
        border: 1px solid #e5eaea;
        border-radius: 11px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .detail-title {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .detail-label {
        color: #829090;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .detail-value {
        color: #263838;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 18px;
        overflow-wrap: anywhere;
    }

    .detail-value a {
        color: #087f70;
        text-decoration: none;
    }

    .detail-value a:hover {
        text-decoration: underline;
    }

    .qr-container {
        text-align: center;
        padding: 20px;
        border: 1px dashed #cbd8d5;
        border-radius: 10px;
    }

    .qr-container img {
        width: 230px;
        max-width: 100%;
        height: auto;
    }

    .btn-teal {
        background: #087f70;
        color: white;
        border: none;
        padding: 10px 17px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
    }

    .btn-teal:hover {
        background: #066b5e;
        color: white;
    }
</style>

<div class="mb-4">
    <a href="{{ route('student.sessions.index') }}"
       class="text-decoration-none text-secondary small">
        &larr; Kembali ke Sesi Mentoring
    </a>
</div>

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

@php
    $canManageSession =
        $session->status !== 'cancelled' &&
        $session->status !== 'completed' &&
        $session->starts_at > now() &&
        $session->ends_at > now();
@endphp

@if ($canManageSession)
    <div class="d-flex justify-content-end gap-2 mb-3">

        <a href="{{ route('student.sessions.edit', $session->id) }}"
           class="btn-teal">
            <i class="fas fa-edit me-1"></i>
            Edit Sesi
        </a>

        <form action="{{ route('student.sessions.cancel', $session->id) }}"
              method="POST"
              onsubmit="return confirm('Apakah kamu yakin ingin membatalkan sesi mentoring ini?')">

            @csrf
            @method('PATCH')

            <button type="submit"
                    class="btn btn-outline-danger"
                    style="padding: 10px 17px; border-radius: 7px; font-size: 13px;">
                <i class="fas fa-times me-1"></i>
                Batalkan Sesi
            </button>

        </form>

    </div>
@endif

<div class="row g-4">

    <div class="col-lg-8">

        {{-- Detail Utama Sesi --}}
        <div class="detail-card">

            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <span class="badge"
                          style="background:#e8f5f2;color:#087f70;">
                        {{ $session->userSkill->skill->name ?? 'Keahlian' }}
                    </span>

                    <h2 class="detail-title mt-3">
                        {{ $session->title }}
                    </h2>
                </div>

                <span class="badge bg-light text-dark">
                    {{ ucfirst($session->status) }}
                </span>
            </div>

            <p class="text-muted" style="font-size:14px;line-height:1.7;">
                {{ $session->description }}
            </p>

            <hr>

            <div class="row">

                <div class="col-md-6">
                    <div class="detail-label">Tanggal dan Waktu Mulai</div>
                    <div class="detail-value">
                        {{ $session->starts_at->format('d M Y, H:i') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Tanggal dan Waktu Selesai</div>
                    <div class="detail-value">
                        {{ $session->ends_at->format('d M Y, H:i') }}
                    </div>
                </div>

                {{-- Metode Mentoring --}}
                <div class="col-md-6">
                    <div class="detail-label">Metode Mentoring</div>
                    <div class="detail-value">
                        @if ($session->meeting_type === 'online')
                            <span class="badge"
                                  style="background:#e8f5f2;color:#087f70;">
                                Online
                            </span>
                        @else
                            <span class="badge bg-light text-dark">
                                Offline
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Lokasi atau Link Google Meet --}}
                <div class="col-md-6">
                    <div class="detail-label">
                        {{ $session->meeting_type === 'online'
                            ? 'Link Google Meet'
                            : 'Lokasi Mentoring' }}
                    </div>

                    <div class="detail-value">
                        @if ($session->meeting_type === 'online')
                            <a href="{{ $session->location }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                {{ $session->location }}
                            </a>
                        @else
                            {{ $session->location }}
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Kuota Peserta</div>
                    <div class="detail-value">
                        {{ $session->quota }} peserta
                    </div>
                </div>

            </div>
        </div>

        {{-- Informasi Presensi --}}
        <div class="detail-card">

            <h5 class="fw-bold mb-3">Informasi Presensi</h5>

            <div class="row">

                <div class="col-md-6">
                    <div class="detail-label">Presensi Dibuka</div>
                    <div class="detail-value">
                        {{ $session->checkin_opens_at->format('d M Y, H:i') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Presensi Ditutup</div>
                    <div class="detail-value">
                        {{ $session->checkin_closes_at->format('d M Y, H:i') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">QR Code Berlaku Sampai</div>
                    <div class="detail-value">
                        {{ $session->qr_expires_at->format('d M Y, H:i') }}
                    </div>
                </div>

            </div>
        </div>

    </div>

    <div class="col-lg-4">

        {{-- QR Code --}}
        <div class="detail-card">

            <h5 class="fw-bold mb-3">QR Code Presensi</h5>

            <div class="qr-container">

                <img
                    src="{{ asset('storage/qrcodes/session-' . $session->id . '.svg') }}"
                    alt="QR Code Sesi Mentoring">

                <p class="text-muted small mt-3 mb-0">
                    QR Code untuk presensi peserta sesi mentoring.
                </p>

            </div>

            <p class="text-muted small mt-3 mb-0">
                Peserta dapat melakukan check-in menggunakan QR Code
                selama waktu presensi masih dibuka dan QR Code masih berlaku.
            </p>

        </div>

        {{-- Peserta Sesi --}}
        <div class="detail-card">

            <h5 class="fw-bold mb-3">Peserta Sesi</h5>

            <h3 class="fw-bold" style="color:#087f70;">
                {{ $session->participants->count() }}

                <small class="text-muted fs-6">
                    / {{ $session->quota }} peserta
                </small>
            </h3>

            <p class="text-muted small mb-0">
                Jumlah peserta yang terdaftar pada sesi ini.
            </p>

        </div>

    </div>

</div>

@endsection
