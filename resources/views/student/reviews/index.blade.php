@extends('layouts.student')

@section('title', 'Ulasan Saya')
@section('page-heading', 'Ulasan Saya')

@section('content')

<style>
    .review-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .review-card {
        background: #fff;
        border: 1px solid #e5eaea;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 16px;
    }

    .review-title {
        font-size: 17px;
        font-weight: 700;
        color: #263b3b;
        margin-bottom: 6px;
    }

    .review-meta {
        color: #7b8989;
        font-size: 13px;
        margin-bottom: 14px;
    }

    .review-rating {
        color: #f5a623;
        letter-spacing: 2px;
        margin-bottom: 10px;
    }

    .review-comment {
        color: #526363;
        line-height: 1.6;
        margin: 0;
    }

    .empty-state {
        background: #fff;
        border: 1px dashed #cbd5d5;
        border-radius: 12px;
        padding: 45px 20px;
        text-align: center;
        color: #849191;
    }

    .empty-state i {
        font-size: 36px;
        margin-bottom: 12px;
        color: #aab8b8;
    }
</style>

<div class="review-container">

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Riwayat Ulasan</h5>
        <p class="text-muted mb-0">
            Berikut adalah ulasan yang sudah kamu berikan kepada mentor.
        </p>
    </div>

    @forelse ($reviews as $review)
        <div class="review-card">

            <div class="review-title">
                {{ $review->mentoringSession->title }}
            </div>

            <div class="review-meta">
                Mentor:
                {{ $review->mentoringSession->userSkill->user->name }}
                <span class="mx-2">•</span>
                Keahlian:
                {{ $review->mentoringSession->userSkill->skill->name }}
            </div>

            <div class="review-rating">
                @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= $review->rating)
                        <i class="fas fa-star"></i>
                    @else
                        <i class="far fa-star"></i>
                    @endif
                @endfor

                <span class="text-muted ms-2">
                    {{ $review->rating }}/5
                </span>
            </div>

            <p class="review-comment">
                {{ $review->comment }}
            </p>

            <div class="text-muted small mt-3">
                {{ $review->created_at->format('d M Y, H:i') }}
            </div>

        </div>
    @empty
        <div class="empty-state">
            <i class="fas fa-comment-alt"></i>
            <h6 class="fw-bold text-dark">Belum Ada Ulasan</h6>
            <p class="mb-0">
                Kamu belum memberikan ulasan pada sesi mentoring mana pun.
            </p>
        </div>
    @endforelse

</div>

@endsection
