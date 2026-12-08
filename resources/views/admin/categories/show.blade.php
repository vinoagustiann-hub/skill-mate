
@extends('layouts.admin')

@section('title', 'Detail Kategori')
@section('page-heading', 'Detail Kategori')

@section('content')

    <div style="margin-bottom:25px;">
        <h2 style="font-size:22px; margin-bottom:8px;">
            Detail Kategori Skill
        </h2>
        <p style="font-size:14px; color:#849191;">
            Informasi lengkap kategori skill.
        </p>
    </div>

    <div style="background:white; padding:25px; border:1px solid #e5eaea; border-radius:10px; max-width:750px;">

        <div style="margin-bottom:22px;">
            <label style="font-size:12px; color:#849191;">Nama Kategori</label>
            <p style="font-size:15px; font-weight:600; margin-top:7px;">
                {{ $category->name }}
            </p>
        </div>

        <div style="margin-bottom:25px;">
            <label style="font-size:12px; color:#849191;">Deskripsi</label>
            <p style="font-size:14px; margin-top:7px; color:#405050;">
                {{ $category->description ?: 'Belum ada deskripsi.' }}
            </p>
        </div>

        <a href="{{ route('admin.categories.index') }}"
            style="background:#f1f5f5; color:#526262; padding:11px 18px; border-radius:7px; text-decoration:none; font-size:13px;">
            Kembali
        </a>

    </div>

@endsection
