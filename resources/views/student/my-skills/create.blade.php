
@extends('layouts.student')

@section('title', 'Tambah Keahlian')
@section('page-heading', 'Tambah Keahlian')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('student.my-skills.index') }}"
           class="text-decoration-none text-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Keahlian Saya
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h4 class="fw-bold mb-2">Tambahkan Keahlian</h4>
            <p class="text-muted mb-4">
                Tambahkan kemampuan yang ingin kamu bagikan dan ajarkan kepada siswa lain.
            </p>

            <form action="{{ route('student.my-skills.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Keahlian</label>

                    <select name="skill_id"
                            class="form-select @error('skill_id') is-invalid @enderror">
                        <option value="">-- Pilih Keahlian --</option>

                        @foreach ($skills as $skill)
                            <option value="{{ $skill->id }}"
                                {{ old('skill_id') == $skill->id ? 'selected' : '' }}>
                                {{ $skill->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('skill_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi Keahlian</label>

                    <textarea name="description"
                              rows="4"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Ceritakan kemampuan atau hal yang bisa kamu ajarkan...">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Tingkat Keahlian</label>

                    <select name="proficiency"
                            class="form-select @error('proficiency') is-invalid @enderror">
                        <option value="">-- Pilih Tingkat Keahlian --</option>
                        <option value="beginner" {{ old('proficiency') == 'beginner' ? 'selected' : '' }}>
                            Pemula
                        </option>
                        <option value="intermediate" {{ old('proficiency') == 'intermediate' ? 'selected' : '' }}>
                            Menengah
                        </option>
                        <option value="advanced" {{ old('proficiency') == 'advanced' ? 'selected' : '' }}>
                            Mahir
                        </option>
                    </select>

                    @error('proficiency')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('student.my-skills.index') }}"
                       class="btn btn-light border">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Simpan Keahlian
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
