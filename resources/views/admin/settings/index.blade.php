
@extends('layouts.admin')

@section('page-heading', 'Pengaturan')

@section('content')

<div class="page-content">

    <div class="page-intro">
        <h2>Pengaturan Platform</h2>
        <p>Kelola informasi dan konfigurasi dasar platform SkillMate.</p>
    </div>

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi validasi --}}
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

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="settings-grid">

            {{-- INFORMASI PLATFORM --}}
            <div class="settings-card">
                <div class="card-heading">
                    <div>
                        <h3>Informasi Platform</h3>
                        <p>Informasi umum mengenai SkillMate.</p>
                    </div>
                    <span class="settings-icon">⚙</span>
                </div>

                <div class="form-group">
                    <label for="platform_name">Nama Platform</label>
                    <input
                        type="text"
                        id="platform_name"
                        name="platform_name"
                        value="{{ old('platform_name', $settings['platform_name']) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Platform</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        required
                    >{{ old('description', $settings['description']) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="platform_email">Email Platform</label>
                    <input
                        type="email"
                        id="platform_email"
                        name="platform_email"
                        value="{{ old('platform_email', $settings['platform_email']) }}"
                        required
                    >
                </div>

                <button type="submit" class="btn-save">
                    Simpan Perubahan
                </button>
            </div>

            {{-- PENGATURAN SESI --}}
            <div class="settings-card">
                <div class="card-heading">
                    <div>
                        <h3>Pengaturan Sesi</h3>
                        <p>Atur ketentuan dasar sesi mentoring.</p>
                    </div>
                    <span class="settings-icon">◷</span>
                </div>

                <div class="form-group">
                    <label for="default_quota">Kuota Default Peserta</label>
                    <input
                        type="number"
                        id="default_quota"
                        name="default_quota"
                        value="{{ old('default_quota', $settings['default_quota']) }}"
                        min="1"
                        required
                    >
                    <small>Jumlah peserta default untuk sesi baru.</small>
                </div>

                <div class="form-group">
                    <label for="qr_expiry">Masa Berlaku QR Code</label>
                    <select id="qr_expiry" name="qr_expiry" required>
                        @foreach ([5, 10, 15, 30] as $menit)
                            <option
                                value="{{ $menit }}"
                                {{ old('qr_expiry', $settings['qr_expiry']) == $menit ? 'selected' : '' }}
                            >
                                {{ $menit }} Menit
                            </option>
                        @endforeach
                    </select>
                    <small>Pengaturan waktu berlaku QR Code dinamis.</small>
                </div>

                <div class="form-group">
                    <label>Informasi Kehadiran</label>
                    <div class="info-box">
                        QR Code digunakan untuk mencatat kehadiran
                        peserta pada sesi mentoring.
                    </div>
                </div>

                <button type="submit" class="btn-save">
                    Simpan Pengaturan
                </button>
            </div>

        </div>
    </form>

    {{-- INFORMASI ADMINISTRATOR --}}
    <div class="settings-card account-card">
        <div class="card-heading">
            <div>
                <h3>Informasi Administrator</h3>
                <p>Informasi akun yang sedang digunakan.</p>
            </div>
            <span class="settings-icon">♙</span>
        </div>

        <div class="account-info">
            <div class="avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div>
                <strong>{{ Auth::user()->name }}</strong>
                <small>{{ Auth::user()->email }}</small>
                <span class="admin-label">
                    {{ Auth::user()->role->name ?? 'Admin' }}
                </span>
            </div>
        </div>

        <div class="info-box">
            Pengelolaan nama dan informasi akun administrator
            dapat dilakukan melalui halaman profil.
        </div>
    </div>

</div>

<style>
.page-content {
    display: flex;
    flex-direction: column;
    gap: 22px;
}

.page-intro h2 {
    margin: 0 0 6px;
    font-size: 21px;
    color: #263b38;
}

.page-intro p {
    margin: 0;
    color: #84918e;
    font-size: 14px;
}

.settings-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.settings-card {
    background: white;
    border: 1px solid #e9efed;
    border-radius: 12px;
    padding: 22px;
}

.card-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 24px;
}

.card-heading h3 {
    margin: 0 0 6px;
    font-size: 15px;
    color: #263b38;
}

.card-heading p {
    margin: 0;
    font-size: 12px;
    color: #84918e;
}

.settings-icon {
    width: 36px;
    height: 36px;
    display: grid;
    place-items: center;
    border-radius: 9px;
    background: #eaf5f0;
    color: #278b70;
    font-size: 18px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #53615e;
    font-size: 12px;
    font-weight: 600;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    box-sizing: border-box;
    padding: 11px 12px;
    border: 1px solid #e2e9e7;
    border-radius: 8px;
    background: white;
    color: #334541;
    font-family: inherit;
    font-size: 13px;
    outline: none;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    border-color: #55ae91;
}

.form-group textarea {
    resize: vertical;
}

.form-group small {
    display: block;
    margin-top: 7px;
    color: #98a39f;
    font-size: 11px;
}

.btn-save {
    padding: 10px 16px;
    border: none;
    border-radius: 8px;
    background: #278b70;
    color: white;
    font-size: 12px;
    cursor: pointer;
    transition: background 0.2s;
}

.btn-save:hover {
    background: #206f5b;
}

.info-box {
    padding: 13px;
    border-radius: 8px;
    background: #f1f8f5;
    color: #52816e;
    font-size: 12px;
    line-height: 1.6;
}

.account-card {
    width: 100%;
    box-sizing: border-box;
}

.account-info {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 20px;
}

.avatar {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #e2f2ec;
    color: #278b70;
    font-size: 20px;
    font-weight: 600;
}

.account-info strong,
.account-info small,
.admin-label {
    display: block;
}

.account-info strong {
    color: #334541;
    font-size: 14px;
}

.account-info small {
    margin-top: 4px;
    color: #84918e;
    font-size: 12px;
}

.admin-label {
    margin-top: 6px;
    color: #278b70;
    font-size: 11px;
}

@media (max-width: 750px) {
    .settings-grid {
        grid-template-columns: 1fr;
    }
}
</style>

@endsection
