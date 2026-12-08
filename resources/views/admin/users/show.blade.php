
@extends('layouts.admin')

@section('title', 'Detail Pengguna')
@section('page-heading', 'Detail Pengguna')

@section('content')

    <div style="margin-bottom:25px;">
        <h2 style="font-size:22px; margin-bottom:8px;">
            Detail Pengguna
        </h2>
        <p style="font-size:14px; color:#849191;">
            Informasi lengkap akun pengguna SkillMate.
        </p>
    </div>

    <div style="
        background:white;
        padding:25px;
        border:1px solid #e5eaea;
        border-radius:10px;
        max-width:850px;
    ">

        <div style="
            display:flex;
            align-items:center;
            gap:18px;
            padding-bottom:22px;
            border-bottom:1px solid #edf0f0;
            margin-bottom:22px;
        ">

            <div style="
                width:65px;
                height:65px;
                border-radius:50%;
                background:#e8f5f2;
                color:#087f70;
                display:flex;
                align-items:center;
                justify-content:center;
                font-size:24px;
                font-weight:bold;
            ">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <div>
                <h3 style="font-size:19px; margin-bottom:6px;">
                    {{ $user->name }}
                </h3>

                <p style="font-size:13px; color:#849191;">
                    {{ $user->role?->name ?? '-' }}
                </p>
            </div>

            <div style="margin-left:auto;">
                @if ($user->status === 'active')
                    <span style="
                        background:#e8f5f2;
                        color:#087f70;
                        padding:6px 12px;
                        border-radius:20px;
                        font-size:12px;
                    ">
                        Aktif
                    </span>
                @else
                    <span style="
                        background:#fff5e5;
                        color:#c18a2d;
                        padding:6px 12px;
                        border-radius:20px;
                        font-size:12px;
                    ">
                        Tidak Aktif
                    </span>
                @endif
            </div>

        </div>

        <h3 style="font-size:15px; margin-bottom:18px;">
            Informasi Akun
        </h3>

        <div style="
            display:grid;
            grid-template-columns:repeat(2, minmax(0, 1fr));
            gap:22px;
        ">

            <div>
                <p style="font-size:12px; color:#849191; margin-bottom:7px;">
                    Nama Lengkap
                </p>
                <p style="font-size:14px;">
                    {{ $user->name }}
                </p>
            </div>

            <div>
                <p style="font-size:12px; color:#849191; margin-bottom:7px;">
                    Email
                </p>
                <p style="font-size:14px;">
                    {{ $user->email }}
                </p>
            </div>

            <div>
                <p style="font-size:12px; color:#849191; margin-bottom:7px;">
                    NIS
                </p>
                <p style="font-size:14px;">
                    {{ $user->nis ?? '-' }}
                </p>
            </div>

            <div>
                <p style="font-size:12px; color:#849191; margin-bottom:7px;">
                    Kelas
                </p>
                <p style="font-size:14px;">
                    {{ $user->class_name ?? '-' }}
                </p>
            </div>

            <div>
                <p style="font-size:12px; color:#849191; margin-bottom:7px;">
                    Role
                </p>
                <p style="font-size:14px;">
                    {{ $user->role?->name ?? '-' }}
                </p>
            </div>

            <div>
                <p style="font-size:12px; color:#849191; margin-bottom:7px;">
                    Tanggal Dibuat
                </p>
                <p style="font-size:14px;">
                    {{ $user->created_at?->format('d M Y, H:i') ?? '-' }}
                </p>
            </div>

            <div style="grid-column:1 / -1;">
                <p style="font-size:12px; color:#849191; margin-bottom:7px;">
                    Bio
                </p>
                <p style="font-size:14px; line-height:1.6;">
                    {{ $user->bio ?: 'Belum ada bio.' }}
                </p>
            </div>

        </div>

        <div style="
            margin-top:30px;
            padding-top:20px;
            border-top:1px solid #edf0f0;
        ">
            <a href="{{ route('admin.users.index') }}" style="
                display:inline-block;
                padding:11px 18px;
                border:1px solid #dce4e4;
                border-radius:7px;
                text-decoration:none;
                color:#657373;
                font-size:13px;
            ">
                Kembali
            </a>
        </div>

    </div>

@endsection
