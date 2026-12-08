
@extends('layouts.admin')

@section('title', 'Detail Skill')
@section('page-heading', 'Detail Skill')

@section('content')

    <div style="margin-bottom:25px;">
        <h2 style="font-size:22px; margin-bottom:8px;">Detail Skill</h2>
        <p style="font-size:14px; color:#849191;">
            Informasi lengkap skill yang tersedia di SkillMate.
        </p>
    </div>

    <div style="background:white; padding:25px; border:1px solid #e5eaea; border-radius:10px; max-width:750px;">

        <div style="margin-bottom:22px;">
            <label style="display:block; font-size:12px; color:#849191; margin-bottom:8px;">Nama Skill</label>
            <div style="font-size:15px; color:#354747; font-weight:600;">
                {{ $skill->name }}
            </div>
        </div>

        <div style="margin-bottom:22px;">
            <label style="display:block; font-size:12px; color:#849191; margin-bottom:8px;">Kategori Skill</label>
            <div style="font-size:14px; color:#354747;">
                {{ $skill->skillCategory->name ?? '-' }}
            </div>
        </div>

        <div style="margin-bottom:25px;">
            <label style="display:block; font-size:12px; color:#849191; margin-bottom:8px;">Deskripsi</label>
            <div style="font-size:14px; color:#354747; line-height:1.7;">
                {{ $skill->description ?: '-' }}
            </div>
        </div>

        <div style="display:flex; gap:10px;">
            <a href="{{ route('admin.skills.edit', $skill->id) }}"
                style="background:#087f70; color:white; text-decoration:none; padding:11px 18px; border-radius:7px; font-size:13px;">
                Edit Skill
            </a>

            <a href="{{ route('admin.skills.index') }}"
                style="background:#f1f4f4; color:#657373; text-decoration:none; padding:11px 18px; border-radius:7px; font-size:13px;">
                Kembali
            </a>
        </div>

    </div>

@endsection
