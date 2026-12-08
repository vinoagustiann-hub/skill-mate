
@extends('layouts.student')

@section('title', 'Cari Teman Belajar')
@section('page-heading', 'Cari Teman Belajar')

@section('content')

<style>
    .partner-container {
        padding: 5px 0;
    }

    .partner-header {
        margin-bottom: 24px;
    }

    .partner-header h2 {
        font-size: 23px;
        font-weight: 700;
        color: #263238;
        margin-bottom: 7px;
    }

    .partner-header p {
        color: #849196;
        font-size: 14px;
        margin: 0;
    }

    .partner-section {
        margin-bottom: 30px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
    }

    .section-heading h5 {
        font-size: 17px;
        font-weight: 700;
        color: #263238;
        margin: 0;
    }

    .section-icon {
        width: 38px;
        height: 38px;
        background: #e8f5f2;
        color: #087f70;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .partner-filter {
        background: white;
        border: 1px solid #e8eeee;
        border-radius: 12px;
        padding: 17px;
        margin-bottom: 18px;
    }

    .partner-card {
        background: white;
        border: 1px solid #e8eeee;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        transition: .2s;
    }

    .partner-card:hover {
        border-color: #b5dcd4;
        box-shadow: 0 4px 14px rgba(0,0,0,.04);
    }

    .partner-avatar {
        width: 46px;
        height: 46px;
        background: #e8f5f2;
        color: #087f70;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .partner-name {
        font-size: 15px;
        font-weight: 700;
        color: #263238;
        margin-bottom: 3px;
    }

    .partner-class {
        font-size: 12px;
        color: #8a969a;
        margin: 0;
    }

    .partner-info {
        font-size: 13px;
        color: #68777c;
        margin-top: 15px;
        line-height: 1.7;
    }

    .partner-tag {
        display: inline-block;
        background: #e8f5f2;
        color: #087f70;
        font-size: 12px;
        font-weight: 600;
        padding: 6px 10px;
        border-radius: 7px;
        margin-top: 10px;
    }

    .empty-state {
        background: white;
        border: 1px dashed #d9e3e1;
        border-radius: 12px;
        padding: 35px 20px;
        text-align: center;
        color: #879397;
    }

    .empty-state i {
        font-size: 30px;
        color: #aabbb7;
        margin-bottom: 12px;
    }

    .empty-state h6 {
        color: #46565a;
        font-weight: 700;
    }

    .partner-pagination {
        margin-top: 18px;
    }

    .partner-pagination nav {
        display: flex;
        justify-content: center;
    }
</style>

<div class="partner-container">

    <div class="partner-header">
        <h2>Temukan Teman Belajarmu</h2>
        <p>
            Temukan siswa lain yang memiliki minat belajar sama
            dan teman yang mengikuti sesi mentoring bersamamu.
        </p>
    </div>

    {{-- Filter pencarian --}}
    <form action="{{ route('student.study-partners.index') }}"
          method="GET"
          class="partner-filter">

        <div class="row g-3 align-items-end">

            <div class="col-md-5">
                <label class="form-label fw-semibold">
                    Cari teman atau sesi
                </label>
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Masukkan nama atau keahlian..."
                       value="{{ $search }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">
                    Filter Keahlian
                </label>

                <select name="skill_id" class="form-select">
                    <option value="">Semua Keahlian</option>

                    @foreach ($skills as $skill)
                        <option value="{{ $skill->id }}"
                            {{ $selectedSkill == $skill->id ? 'selected' : '' }}>
                            {{ $skill->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit"
                        class="btn btn-success flex-fill"
                        style="background:#087f70;border-color:#087f70;">
                    <i class="fas fa-search me-1"></i> Cari
                </button>

                <a href="{{ route('student.study-partners.index') }}"
                   class="btn btn-light border">
                    <i class="fas fa-rotate-left"></i>
                </a>
            </div>

        </div>
    </form>

    {{-- BAGIAN 1: MINAT BELAJAR --}}
    <div class="partner-section">

        <div class="section-heading">
            <div class="section-icon">
                <i class="fas fa-lightbulb"></i>
            </div>
            <div>
                <h5>Teman dengan Minat Belajar Sama</h5>
            </div>
        </div>

        @if ($learningRequests->count() > 0)

            <div class="row g-3">

                @foreach ($learningRequests as $learningRequest)

                    <div class="col-md-6 col-xl-4">
                        <div class="partner-card">

                            <div class="d-flex align-items-center gap-3">

                                <div class="partner-avatar">
                                    {{ strtoupper(substr($learningRequest->requester->name, 0, 1)) }}
                                </div>

                                <div>
                                    <div class="partner-name">
                                        {{ $learningRequest->requester->name }}
                                    </div>

                                    <p class="partner-class">
                                        {{ $learningRequest->requester->class_name ?? 'Kelas belum diisi' }}
                                    </p>
                                </div>

                            </div>

                            <div class="partner-info">
                                <div>
                                    <i class="fas fa-book-open me-2"></i>
                                    Ingin belajar:
                                    <strong>
                                        {{ $learningRequest->userSkill->skill->name }}
                                    </strong>
                                </div>

                                <div>
                                    <i class="fas fa-circle-info me-2"></i>
                                    Status permintaan:
                                    {{ ucfirst($learningRequest->status) }}
                                </div>
                            </div>

                            <span class="partner-tag">
                                <i class="fas fa-users me-1"></i>
                                Minat sama
                            </span>

                        </div>
                    </div>

                @endforeach

            </div>

            <div class="partner-pagination">
                {{ $learningRequests->links() }}
            </div>

        @else

            <div class="empty-state">
                <i class="fas fa-user-group"></i>
                <h6>Belum Ada Teman dengan Minat Sama</h6>
                <p class="mb-0">
                    Siswa dengan minat keahlian yang sama belum ditemukan.
                    Pastikan kamu sudah mengajukan permintaan belajar.
                </p>
            </div>

        @endif

    </div>

    {{-- BAGIAN 2: SESI MENTORING --}}
    <div class="partner-section">

        <div class="section-heading">
            <div class="section-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div>
                <h5>Teman Satu Sesi Mentoring</h5>
            </div>
        </div>

        @if ($sessionParticipants->count() > 0)

            <div class="row g-3">

                @foreach ($sessionParticipants as $participant)

                    <div class="col-md-6 col-xl-4">
                        <div class="partner-card">

                            <div class="d-flex align-items-center gap-3">

                                <div class="partner-avatar">
                                    {{ strtoupper(substr($participant->student->name, 0, 1)) }}
                                </div>

                                <div>
                                    <div class="partner-name">
                                        {{ $participant->student->name }}
                                    </div>

                                    <p class="partner-class">
                                        {{ $participant->student->class_name ?? 'Kelas belum diisi' }}
                                    </p>
                                </div>

                            </div>

                            <div class="partner-info">

                                <div>
                                    <i class="fas fa-book me-2"></i>
                                    Sesi:
                                    <strong>
                                        {{ $participant->mentoringSession->title }}
                                    </strong>
                                </div>

                                <div>
                                    <i class="fas fa-lightbulb me-2"></i>
                                    Keahlian:
                                    {{ $participant->mentoringSession->userSkill->skill->name }}
                                </div>

                                <div>
                                    <i class="fas fa-calendar me-2"></i>
                                    Jadwal:
                                    {{ $participant->mentoringSession->starts_at->format('d M Y, H:i') }}
                                </div>

                            </div>

                            <span class="partner-tag">
                                <i class="fas fa-user-group me-1"></i>
                                Satu sesi mentoring
                            </span>

                        </div>
                    </div>

                @endforeach

            </div>

            <div class="partner-pagination">
                {{ $sessionParticipants->links() }}
            </div>

        @else

            <div class="empty-state">
                <i class="fas fa-calendar-xmark"></i>
                <h6>Belum Ada Teman Satu Sesi</h6>
                <p class="mb-0">
                    Kamu belum memiliki sesi mentoring bersama siswa lain.
                </p>
            </div>

        @endif

    </div>

</div>

@endsection
