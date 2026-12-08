
@extends('layouts.admin')

@section('title', 'Edit Skill')
@section('page-heading', 'Edit Skill')

@section('content')

    <div style="margin-bottom:25px;">
        <h2 style="font-size:22px; margin-bottom:8px;">Edit Skill</h2>
        <p style="font-size:14px; color:#849191;">
            Perbarui informasi skill yang tersedia di SkillMate.
        </p>
    </div>

    <div style="background:white; padding:25px; border:1px solid #e5eaea; border-radius:10px; max-width:750px;">

        <form action="{{ route('admin.skills.update', $skill->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom:20px;">
                <label style="display:block; font-size:13px; margin-bottom:8px; color:#405050;">
                    Nama Skill
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $skill->name) }}"
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px;"
                >

                @error('name')
                    <small style="color:#c03939;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block; font-size:13px; margin-bottom:8px; color:#405050;">
                    Kategori Skill
                </label>

                <select
                    name="skill_category_id"
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px;"
                >
                    <option value="">Pilih Kategori</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('skill_category_id', $skill->skill_category_id) == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('skill_category_id')
                    <small style="color:#c03939;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom:25px;">
                <label style="display:block; font-size:13px; margin-bottom:8px; color:#405050;">
                    Deskripsi
                </label>

                <textarea
                    name="description"
                    rows="4"
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; resize:vertical;"
                >{{ old('description', $skill->description) }}</textarea>

                @error('description')
                    <small style="color:#c03939;">{{ $message }}</small>
                @enderror
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit"
                    style="background:#087f70; color:white; border:none; padding:11px 18px; border-radius:7px; cursor:pointer;">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.skills.index') }}"
                    style="background:#f1f4f4; color:#657373; text-decoration:none; padding:11px 18px; border-radius:7px;">
                    Batal
                </a>
            </div>

        </form>

    </div>

@endsection
