@extends('layouts.student')

@section('title', 'Beri Ulasan')
@section('page-heading', 'Beri Ulasan')

@section('content')

<style>
    .review-form-container {
        max-width: 750px;
        margin: 0 auto;
    }

    .review-form-card {
        background: #fff;
        border: 1px solid #e5eaea;
        border-radius: 12px;
        padding: 28px;
    }

    .session-info {
        background: #f5f9f8;
        border: 1px solid #e5eaea;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 24px;
    }

    .session-info h5 {
        color: #263b3b;
        font-weight: 700;
    }

    .rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 8px;
    }

    .rating-input input {
        display: none;
    }

    .rating-input label {
        font-size: 34px;
        color: #d5dddd;
        cursor: pointer;
    }

    .rating-input input:checked ~ label,
    .rating-input label:hover,
    .rating-input label:hover ~ label {
        color: #f5a623;
    }

    .form-label {
        font-weight: 600;
        color: #405353;
    }
</style>

<div class="review-form-container">

    <div class="review-form-card">

        <div class="mb-4">
            <h5 class="fw-bold">Bagikan Pengalamanmu</h5>
            <p class="text-muted mb-0">
                Berikan penilaian terhadap sesi mentoring yang telah kamu ikuti.
            </p>
        </div>

        <div class="session-info">
            <h5>{{ $session->title }}</h5>

            <p class="mb-1">
                <strong>Mentor:</strong>
                {{ $session->userSkill->user->name }}
            </p>

            <p class="mb-0">
                <strong>Keahlian:</strong>
                {{ $session->userSkill->skill->name }}
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('student.reviews.store', $session->id) }}"
              method="POST">

            @csrf

            <div class="mb-4">
                <label class="form-label d-block">
                    Rating Mentor
                </label>

                <div class="rating-input">
                    @for ($i = 5; $i >= 1; $i--)
                        <input
                            type="radio"
                            id="rating-{{ $i }}"
                            name="rating"
                            value="{{ $i }}"
                            {{ old('rating') == $i ? 'checked' : '' }}
                            required
                        >

                        <label for="rating-{{ $i }}">
                            <i class="fas fa-star"></i>
                        </label>
                    @endfor
                </div>

                <small class="text-muted">
                    Pilih 1 sampai 5 bintang.
                </small>
            </div>

            <div class="mb-4">
                <label for="comment" class="form-label">
                    Komentar
                </label>

                <textarea
                    name="comment"
                    id="comment"
                    class="form-control"
                    rows="5"
                    maxlength="1000"
                    placeholder="Ceritakan pengalaman belajar bersama mentor..."
                    required>{{ old('comment') }}</textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('student.reviews.index') }}"
                   class="btn btn-light border">
                    Kembali
                </a>

                <button type="submit" class="btn btn-success"
                        style="background:#087f70;border-color:#087f70;">
                    <i class="fas fa-paper-plane me-1"></i>
                    Kirim Ulasan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
