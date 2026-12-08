@extends('layouts.admin')

@section('title', 'Role & Akses')
@section('page-heading', 'Role & Akses')

@section('content')

    <div style="margin-bottom: 25px;">
        <h2 style="font-size: 22px; margin-bottom: 8px;">
            Manajemen Role
        </h2>

        <p style="font-size: 14px; color: #849191;">
            Informasi peran dan hak akses pengguna SkillMate.
        </p>
    </div>

    <div style="
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    ">

        <!-- Role Admin -->
        <div style="
            background: white;
            padding: 25px;
            border: 1px solid #e5eaea;
            border-radius: 10px;
        ">
            <div style="
                width: 45px;
                height: 45px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #e8f5f2;
                color: #087f70;
                border-radius: 9px;
                font-size: 20px;
                margin-bottom: 18px;
            ">
                A
            </div>

            <h3 style="font-size: 17px; margin-bottom: 8px;">
                Administrator
            </h3>

            <p style="
                font-size: 13px;
                color: #849191;
                line-height: 1.7;
                margin-bottom: 18px;
            ">
                Memiliki akses untuk mengelola pengguna, kategori skill,
                data skill, permintaan belajar, sesi mentoring, dan
                pengelolaan platform.
            </p>

            <span style="
                display: inline-block;
                padding: 6px 11px;
                background: #e8f5f2;
                color: #087f70;
                border-radius: 20px;
                font-size: 11px;
            ">
                Akses Administrator
            </span>
        </div>

        <!-- Role Siswa -->
        <div style="
            background: white;
            padding: 25px;
            border: 1px solid #e5eaea;
            border-radius: 10px;
        ">
            <div style="
                width: 45px;
                height: 45px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #edf2fa;
                color: #5578a8;
                border-radius: 9px;
                font-size: 20px;
                margin-bottom: 18px;
            ">
                S
            </div>

            <h3 style="font-size: 17px; margin-bottom: 8px;">
                Siswa
            </h3>

            <p style="
                font-size: 13px;
                color: #849191;
                line-height: 1.7;
                margin-bottom: 18px;
            ">
                Dapat membagikan skill, mengikuti sesi mentoring,
                mengajukan permintaan belajar, dan memberikan ulasan
                terhadap sesi yang diikuti.
            </p>

            <span style="
                display: inline-block;
                padding: 6px 11px;
                background: #edf2fa;
                color: #5578a8;
                border-radius: 20px;
                font-size: 11px;
            ">
                Akses Siswa
            </span>
        </div>

    </div>

    <div style="
        background: white;
        padding: 22px;
        border: 1px solid #e5eaea;
        border-radius: 10px;
        margin-top: 25px;
    ">
        <h3 style="font-size: 16px; margin-bottom: 10px;">
            Informasi Role
        </h3>

        <p style="
            font-size: 13px;
            color: #849191;
            line-height: 1.7;
        ">
            Setiap akun SkillMate memiliki satu role yang menentukan
            halaman dan fitur yang dapat diakses. Pengaturan role
            dilakukan melalui data pengguna.
        </p>
    </div>

@endsection
