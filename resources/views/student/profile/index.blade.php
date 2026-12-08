
@extends('layouts.student')

@section('title', 'Profil Saya')
@section('page-heading', 'Profil Saya')

@section('content')

<style>
    .profile-header {
        margin-bottom: 24px;
    }

    .profile-header h2 {
        font-size: 23px;
        font-weight: 700;
        color: #263238;
        margin-bottom: 6px;
    }

    .profile-header p {
        color: #829090;
        font-size: 14px;
        margin: 0;
    }

    .profile-card {
        background: white;
        border: 1px solid #edf0f0;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 20px;
    }

    .profile-avatar {
        width: 105px;
        height: 105px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #e8f5f2;
    }

    .profile-avatar-placeholder {
        width: 105px;
        height: 105px;
        border-radius: 50%;
        background: #e8f5f2;
        color: #087f70;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 38px;
        font-weight: 700;
        border: 4px solid #d5eee8;
    }

    .profile-name {
        font-size: 19px;
        font-weight: 700;
        color: #263238;
        margin-bottom: 4px;
    }

    .profile-role {
        color: #087f70;
        background: #e8f5f2;
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .profile-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #263238;
        margin-bottom: 20px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #526363;
        margin-bottom: 7px;
    }

    .form-control {
        border: 1px solid #e1e9e7;
        border-radius: 7px;
        padding: 10px 12px;
        font-size: 13px;
    }

    .form-control:focus {
        border-color: #087f70;
        box-shadow: 0 0 0 3px rgba(8,127,112,.08);
    }

    .profile-note {
        font-size: 12px;
        color: #879397;
        margin-top: 6px;
    }

    .btn-profile {
        background: #087f70;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-profile:hover {
        background: #066b5e;
        color: white;
    }

    .btn-cancel {
        background: white;
        border: 1px solid #dce5e3;
        color: #657373;
        border-radius: 7px;
        padding: 10px 18px;
        font-size: 13px;
        text-decoration: none;
    }

    .btn-cancel:hover {
        background: #f4f8f7;
        color: #087f70;
    }

    /* PASSWORD TOGGLE */
    .password-toggle {
        background: #ffffff;
        border: 1px solid #e1e9e7;
        border-left: none;
        color: #687474;
        cursor: pointer;
        padding-left: 15px;
        padding-right: 15px;
    }

    .password-toggle:hover {
        color: #087f70;
        background: #f8fbfa;
    }

    .password-toggle:focus {
        box-shadow: none;
        border-color: #e1e9e7;
    }

    .input-group .form-control {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .input-group .password-toggle {
        border-top-right-radius: 7px;
        border-bottom-right-radius: 7px;
    }

    .security-note {
        font-size: 12px;
        color: #879397;
        margin-top: 6px;
    }

    @media(max-width: 576px) {
        .profile-card {
            padding: 18px;
        }
    }
</style>

<div class="profile-header">
    <h2>Profil Saya</h2>
    <p>Kelola informasi dan identitas akun SkillMate kamu.</p>
</div>

@if (session('success'))
    <div class="alert alert-success">
        <i class="fas fa-circle-check me-2"></i>
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- INFORMASI PROFIL --}}
<div class="profile-card">
    <div class="d-flex align-items-center gap-4 flex-wrap">

        <div>
            @if ($user->avatar)
                <img
                    src="{{ asset('storage/' . $user->avatar) }}"
                    alt="Foto Profil"
                    class="profile-avatar">
            @else
                <div class="profile-avatar-placeholder">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
        </div>

        <div>
            <div class="profile-name">
                {{ $user->name }}
            </div>

            <div class="text-muted small mb-2">
                {{ $user->email }}
            </div>

            <span class="profile-role">
                <i class="fas fa-user-graduate me-1"></i>
                Siswa
            </span>
        </div>

    </div>
</div>

{{-- FORM EDIT PROFIL --}}
<div class="profile-card">

    <h5 class="profile-section-title">
        <i class="fas fa-user-edit me-2" style="color:#087f70;"></i>
        Informasi Pribadi
    </h5>

    <form action="{{ route('student.profile.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $user->name) }}"
                    required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email', $user->email) }}"
                    required>
            </div>

            <div class="col-md-6">
                <label class="form-label">NIS</label>
                <input
                    type="text"
                    class="form-control"
                    value="{{ $user->nis }}"
                    disabled>

                <div class="profile-note">
                    NIS tidak dapat diubah melalui halaman profil.
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Kelas</label>
                <input
                    type="text"
                    name="class_name"
                    class="form-control"
                    value="{{ old('class_name', $user->class_name) }}"
                    placeholder="Contoh: XI PPLG 1">
            </div>

            <div class="col-12">
                <label class="form-label">Bio</label>
                <textarea
                    name="bio"
                    class="form-control"
                    rows="4"
                    maxlength="500"
                    placeholder="Ceritakan sedikit tentang dirimu...">{{ old('bio', $user->bio) }}</textarea>

                <div class="profile-note">
                    Maksimal 500 karakter.
                </div>
            </div>

            <div class="col-12">
                <label class="form-label">Foto Profil</label>
                <input
                    type="file"
                    name="avatar"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp">

                <div class="profile-note">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </div>
            </div>

        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('student.profile.index') }}" class="btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-profile">
                <i class="fas fa-save me-1"></i>
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

{{-- FORM KEAMANAN AKUN --}}
<div class="profile-card">

    <h5 class="profile-section-title">
        <i class="fas fa-lock me-2" style="color:#087f70;"></i>
        Keamanan Akun
    </h5>

    <form action="{{ route('student.profile.password.update') }}"
          method="POST">

        @csrf
        @method('PUT')

        {{-- PASSWORD LAMA --}}
        <div class="mb-3">
            <label class="form-label">Password Lama</label>

            <div class="input-group">
                <input
                    type="password"
                    name="current_password"
                    id="current_password"
                    class="form-control @error('current_password') is-invalid @enderror"
                    placeholder="Masukkan password lama"
                    required>

                <button
                    type="button"
                    class="btn password-toggle"
                    data-target="current_password">
                    <i class="fas fa-eye-slash"></i>
                </button>
            </div>

            @error('current_password')
                <div class="text-danger small mt-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- PASSWORD BARU --}}
        <div class="mb-3">
            <label class="form-label">Password Baru</label>

            <div class="input-group">
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Minimal 8 karakter"
                    required>

                <button
                    type="button"
                    class="btn password-toggle"
                    data-target="password">
                    <i class="fas fa-eye-slash"></i>
                </button>
            </div>

            @error('password')
                <div class="text-danger small mt-1">
                    {{ $message }}
                </div>
            @enderror

            <div class="security-note">
                Password baru minimal 8 karakter.
            </div>
        </div>

        {{-- KONFIRMASI PASSWORD --}}
        <div class="mb-4">
            <label class="form-label">Konfirmasi Password Baru</label>

            <div class="input-group">
                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password baru"
                    required>

                <button
                    type="button"
                    class="btn password-toggle"
                    data-target="password_confirmation">
                    <i class="fas fa-eye-slash"></i>
                </button>
            </div>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn-profile">
                <i class="fas fa-key me-2"></i>
                Ubah Password
            </button>
        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.password-toggle').forEach(button => {
        button.addEventListener('click', function () {

            const targetId = this.dataset.target;
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';

                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');

            } else {
                input.type = 'password';

                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }

        });
    });
</script>
@endpush
