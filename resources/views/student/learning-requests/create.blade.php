
@extends('layouts.student')

@section('title', 'Ajukan Permintaan Belajar')
@section('page-heading', 'Ajukan Permintaan Belajar')

@section('content')

<style>
    .request-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .request-card {
        background: white;
        border: 1px solid #e5eaea;
        border-radius: 12px;
        padding: 28px;
    }

    .mentor-summary {
        background: #f3f8f7;
        border-radius: 10px;
        padding: 17px;
        margin-bottom: 24px;
    }

    .mentor-summary h4 {
        margin: 0 0 6px;
        color: #263238;
        font-size: 17px;
    }

    .mentor-summary p {
        margin: 0;
        color: #718096;
        font-size: 13px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #344444;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .form-group select,
    .form-group textarea {
        width: 100%;
        border: 1px solid #dce3e3;
        border-radius: 8px;
        padding: 11px 13px;
        font-size: 14px;
        outline: none;
    }

    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #087f70;
    }

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .session-info {
        display: none;
        background: #f3f8f7;
        border: 1px solid #dcece8;
        border-radius: 9px;
        padding: 15px;
        margin-top: 12px;
        color: #526565;
        font-size: 13px;
        line-height: 1.8;
    }

    .error-message {
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
    }

    .btn-submit {
        background: #087f70;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 20px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-submit:hover {
        background: #06685d;
    }

    .btn-back {
        display: inline-block;
        color: #718096;
        text-decoration: none;
        margin-right: 12px;
        font-size: 14px;
    }

    .empty-session {
        background: #fff8e6;
        border: 1px solid #f3dfaa;
        border-radius: 9px;
        padding: 16px;
        color: #80621b;
        font-size: 14px;
    }
</style>

<div class="request-container">
    <div class="request-card">

        <div class="mentor-summary">
            <h4>{{ $userSkill->skill->name }}</h4>
            <p>Mentor: {{ $userSkill->user->name }}</p>
        </div>

        @if ($sessions->isEmpty())

            <div class="empty-session">
                <strong>Belum ada sesi mentoring tersedia.</strong>
                <p class="mb-0 mt-1">
                    Mentor ini belum memiliki sesi mentoring mendatang.
                    Silakan kembali setelah mentor membuat sesi.
                </p>
            </div>

            <a href="{{ route('student.explore-skills.show', $userSkill->id) }}"
               class="btn-back mt-3">
                Kembali ke Detail Keahlian
            </a>

        @else

            <form method="POST"
                  action="{{ route('student.learning-requests.store', $userSkill->id) }}">

                @csrf

                <div class="form-group">
                    <label for="mentoring_session_id">
                        Pilih Sesi Mentoring
                    </label>

                    <select name="mentoring_session_id"
                            id="mentoring_session_id" required>

                        <option value="">-- Pilih Sesi --</option>

                        @foreach ($sessions as $session)
                            <option
                                value="{{ $session->id }}"
                                data-start="{{ $session->starts_at->format('d M Y, H:i') }}"
                                data-end="{{ $session->ends_at->format('d M Y, H:i') }}"
                                data-location="{{ $session->location }}"
                                data-type="{{ $session->meeting_type }}"
                                {{ old('mentoring_session_id') == $session->id ? 'selected' : '' }}>

                                {{ $session->title }}
                                — {{ $session->starts_at->format('d M Y, H:i') }}

                            </option>
                        @endforeach

                    </select>

                    @error('mentoring_session_id')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <div class="session-info" id="sessionInfo">
                        <strong>Informasi Jadwal Sesi</strong>
                        <div>Mulai: <span id="sessionStart"></span></div>
                        <div>Selesai: <span id="sessionEnd"></span></div>
                        <div>Metode: <span id="sessionType"></span></div>
                        <div>Lokasi / Link: <span id="sessionLocation"></span></div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="learning_objective">
                        Tujuan Belajar
                    </label>

                    <textarea
                        name="learning_objective"
                        id="learning_objective"
                        placeholder="Jelaskan apa yang ingin kamu pelajari dari mentor..."
                        required>{{ old('learning_objective') }}</textarea>

                    @error('learning_objective')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <a href="{{ route('student.explore-skills.show', $userSkill->id) }}"
                   class="btn-back">
                    Batal
                </a>

                <button type="submit" class="btn-submit">
                    Kirim Permintaan
                </button>

            </form>

        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
    const sessionSelect = document.getElementById('mentoring_session_id');

    if (sessionSelect) {
        const sessionInfo = document.getElementById('sessionInfo');

        function showSessionInfo() {
            const option = sessionSelect.options[sessionSelect.selectedIndex];

            if (!option.value) {
                sessionInfo.style.display = 'none';
                return;
            }

            document.getElementById('sessionStart').textContent =
                option.dataset.start;

            document.getElementById('sessionEnd').textContent =
                option.dataset.end;

            document.getElementById('sessionType').textContent =
                option.dataset.type === 'online' ? 'Online' : 'Offline';

            document.getElementById('sessionLocation').textContent =
                option.dataset.location || '-';

            sessionInfo.style.display = 'block';
        }

        sessionSelect.addEventListener('change', showSessionInfo);

        showSessionInfo();
    }
</script>
@endpush
