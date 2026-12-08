@extends('layouts.student')

@section('title', 'Edit Sesi Mentoring')
@section('page-heading', 'Edit Sesi Mentoring')

@section('content')

<style>
    .form-container {
        max-width: 850px;
        margin: 0 auto;
    }

    .form-card {
        background: white;
        border: 1px solid #e5eaea;
        border-radius: 12px;
        padding: 28px;
    }

    .form-heading { margin-bottom: 25px; }

    .form-heading h3 {
        font-size: 21px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .form-heading p {
        color: #849191;
        font-size: 13px;
        margin: 0;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #435252;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        border: 1px solid #dfe7e5;
        border-radius: 7px;
        padding: 11px 13px;
        font-size: 13px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #087f70;
        box-shadow: 0 0 0 3px rgba(8,127,112,.1);
    }

    .form-text {
        color: #929e9e;
        font-size: 11px;
    }

    .btn-teal {
        background: #087f70;
        color: white;
        border: none;
        padding: 11px 20px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-teal:hover {
        background: #066b5e;
        color: white;
    }

    .btn-cancel {
        background: white;
        color: #657373;
        border: 1px solid #dfe7e5;
        padding: 11px 20px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
    }

    .section-divider {
        border-top: 1px solid #edf0f0;
        margin: 25px 0;
    }
</style>

<div class="form-container">

    <div class="form-heading">
        <h3>Edit Sesi Mentoring</h3>
        <p>Perbarui informasi dan jadwal sesi mentoring kamu.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="form-card">

        <form action="{{ route('student.sessions.update', $session->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label">Keahlian yang Ditawarkan</label>

                <select name="user_skill_id" class="form-select" required>
                    @foreach ($userSkills as $userSkill)
                        <option value="{{ $userSkill->id }}"
                            {{ old('user_skill_id', $session->user_skill_id) == $userSkill->id ? 'selected' : '' }}>
                            {{ $userSkill->skill->name }}
                            ({{ ucfirst($userSkill->proficiency) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">Nama Sesi Mentoring</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $session->title) }}"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">Deskripsi Sesi</label>
                <textarea name="description"
                          rows="4"
                          class="form-control"
                          required>{{ old('description', $session->description) }}</textarea>
            </div>

            <div class="section-divider"></div>

            <h6 class="fw-bold mb-3">Jadwal dan Lokasi</h6>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Waktu Mulai</label>
                    <input type="datetime-local"
                           name="starts_at"
                           class="form-control"
                           value="{{ old('starts_at', $session->starts_at->format('Y-m-d\TH:i')) }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Waktu Selesai</label>
                    <input type="datetime-local"
                           name="ends_at"
                           class="form-control"
                           value="{{ old('ends_at', $session->ends_at->format('Y-m-d\TH:i')) }}"
                           required>
                </div>

                <div class="col-12">
                    <label class="form-label">Metode Mentoring</label>
                    <select name="meeting_type"
                            id="meeting_type"
                            class="form-select"
                            required>
                        <option value="offline"
                            {{ old('meeting_type', $session->meeting_type) == 'offline' ? 'selected' : '' }}>
                            Offline (Tatap Muka)
                        </option>

                        <option value="online"
                            {{ old('meeting_type', $session->meeting_type) == 'online' ? 'selected' : '' }}>
                            Online (Google Meet)
                        </option>
                    </select>
                </div>

                <div class="col-12" id="offline_location">
                    <label class="form-label">Lokasi Pertemuan</label>
                    <input type="text"
                           name="location"
                           id="offline_input"
                           class="form-control"
                           value="{{ old('meeting_type', $session->meeting_type) == 'offline' ? old('location', $session->location) : '' }}"
                           placeholder="Contoh: Lab Komputer 1">
                </div>

                <div class="col-12" id="online_location">
                    <label class="form-label">Link Google Meet</label>
                    <input type="url"
                           name="location"
                           id="online_input"
                           class="form-control"
                           value="{{ old('meeting_type', $session->meeting_type) == 'online' ? old('location', $session->location) : '' }}"
                           placeholder="https://meet.google.com/xxx-yyyy-zzz">
                </div>

                @error('location')
                    <div class="col-12">
                        <div class="text-danger small">{{ $message }}</div>
                    </div>
                @enderror

            </div>

            <div class="section-divider"></div>

            <h6 class="fw-bold mb-3">Kapasitas Peserta</h6>

            <div class="mb-4">
                <label class="form-label">Kuota Peserta</label>
                <input type="number"
                       name="quota"
                       min="{{ $session->participants->whereIn('attendance_status', ['registered', 'present'])->count() }}"
                       class="form-control"
                       value="{{ old('quota', $session->quota) }}"
                       required>

                <div class="form-text">
                    Jumlah peserta terdaftar saat ini:
                    {{ $session->participants->whereIn('attendance_status', ['registered', 'present'])->count() }} orang.
                </div>
            </div>

            <div class="alert alert-light border">
                <strong>Informasi:</strong>
                <p class="mb-0 mt-1 small text-muted">
                    Jika jadwal berubah, QR Code akan diperbarui secara otomatis.
                </p>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('student.sessions.show', $session->id) }}"
                   class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-teal">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const meetingType = document.getElementById('meeting_type');
    const offlineLocation = document.getElementById('offline_location');
    const onlineLocation = document.getElementById('online_location');
    const offlineInput = document.getElementById('offline_input');
    const onlineInput = document.getElementById('online_input');

    function updateMeetingType() {
        const isOnline = meetingType.value === 'online';

        offlineLocation.style.display = isOnline ? 'none' : 'block';
        onlineLocation.style.display = isOnline ? 'block' : 'none';

        offlineInput.disabled = isOnline;
        onlineInput.disabled = !isOnline;

        offlineInput.required = !isOnline;
        onlineInput.required = isOnline;
    }

    meetingType.addEventListener('change', updateMeetingType);
    updateMeetingType();
});
</script>
@endpush
