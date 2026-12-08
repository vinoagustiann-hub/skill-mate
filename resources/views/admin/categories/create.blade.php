
@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page-heading', 'Tambah Kategori')

@section('content')

    <div style="margin-bottom:25px;">
        <h2 style="font-size:22px; margin-bottom:8px;">
            Tambah Kategori Skill
        </h2>

        <p style="font-size:14px; color:#849191;">
            Tambahkan kategori skill baru ke dalam SkillMate.
        </p>
    </div>

    <div style="
        background:white;
        padding:25px;
        border:1px solid #e5eaea;
        border-radius:10px;
        max-width:750px;
    ">

        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <div style="margin-bottom:20px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:9px;">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama kategori"
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px;"
                >

                @error('name')
                    <small style="color:#dc2626;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom:25px;">
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:9px;">
                    Deskripsi
                </label>

                <textarea
                    name="description"
                    rows="5"
                    placeholder="Masukkan deskripsi kategori"
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; resize:vertical;"
                >{{ old('description') }}</textarea>

                @error('description')
                    <small style="color:#dc2626;">{{ $message }}</small>
                @enderror
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" style="
                    background:#087f70;
                    color:white;
                    border:none;
                    padding:11px 18px;
                    border-radius:7px;
                    cursor:pointer;
                ">
                    Simpan Kategori
                </button>

                <a href="{{ route('admin.categories.index') }}" style="
                    background:#f1f5f5;
                    color:#526262;
                    padding:11px 18px;
                    border-radius:7px;
                    text-decoration:none;
                    font-size:13px;
                ">
                    Batal
                </a>
            </div>

        </form>

    </div>

@endsection
