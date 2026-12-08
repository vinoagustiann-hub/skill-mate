
@extends('layouts.student')

@section('title', 'Check-in Mentoring')
@section('page-heading', 'Check-in Mentoring')

@section('content')

<div style="max-width: 650px; margin: 30px auto;">
    <div style="background: white; border: 1px solid #e5eaea; border-radius: 14px; padding: 30px; text-align: center;">

        <div style="font-size: 48px; color: #087f70; margin-bottom: 15px;">
            <i class="fas fa-qrcode"></i>
        </div>

        <h2 style="font-size: 22px; font-weight: 700; margin-bottom: 8px;">
            Konfirmasi Kehadiran
        </h2>

        <p style="color: #718096; margin-bottom: 25px;">
            Pastikan informasi sesi mentoring berikut sudah benar.
        </p>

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

        <div style="background: #f8fafb; border-radius: 10px; padding: 20px; text-align: left; margin-bottom: 25px;">
            <div style="margin-bottom: 15px;">
                <small style="color: #718096;">Nama Sesi</small>
                <div style="font-weight: 600;">
                    {{ $session->title }}
                </div>
            </div>

            <div style="margin-bottom: 15px;">
                <small style="color: #718096;">Tanggal</small>
                <div style="font-weight: 600;">
                    {{ $session->starts_at->format('d M Y') }}
                </div>
            </div>

            <div style="margin-bottom: 15px;">
                <small style="color: #718096;">Waktu</small>
                <div style="font-weight: 600;">
                    {{ $session->starts_at->format('H:i') }}
                    - {{ $session->ends_at->format('H:i') }}
                </div>
            </div>

            <div>
                <small style="color: #718096;">Mentor</small>
                <div style="font-weight: 600;">
                    {{ $session->userSkill->user->name ?? '-' }}
                </div>
            </div>
        </div>

        <form action="{{ route('student.check-in.store', $session->qr_token) }}" method="POST">
            @csrf

            <button type="submit"
                style="background: #087f70; color: white; border: none; padding: 13px 25px; border-radius: 8px; font-weight: 600; width: 100%; cursor: pointer;">
                <i class="fas fa-check-circle"></i>
                Konfirmasi Check-in
            </button>
        </form>

        <p style="font-size: 12px; color: #9ca3af; margin-top: 15px;">
            Kehadiran akan dicatat setelah kamu menekan tombol konfirmasi.
        </p>

    </div>
</div>

@endsection
