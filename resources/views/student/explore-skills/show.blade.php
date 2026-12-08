
@extends('layouts.student')

@section('title', 'Detail Keahlian')
@section('page-heading', 'Detail Keahlian')

@section('content')

<style>
    .detail-container {
        max-width: 850px;
        margin: 0 auto;
    }

    .detail-card {
        background: white;
        border: 1px solid #e5eaea;
        border-radius: 12px;
        padding: 28px;
    }

    .back-link {
        display: inline-block;
        color: #087f70;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .mentor-profile {
        display: flex;
        align-items: center;
        gap: 16px;
        padding-bottom: 22px;
        border-bottom: 1px solid #edf0f0;
        margin-bottom: 22px;
    }

    .mentor-avatar {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        background: #e4f4f1;
        color: #087f70;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        font-weight: 700;
        overflow: hidden;
        flex-shrink: 0;
    }

    .mentor-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .mentor-profile h3 {
        margin: 0 0 5px;
        color: #263238;
        font-size: 19px;
    }

    .mentor-profile p {
        margin: 0;
        color: #849191;
        font-size: 13px;
    }

    .skill-title {
        color: #263238;
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .category-badge {
        display: inline-block;
        background: #e8f5f2;
        color: #087f70;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 22px;
    }

    .detail-section {
        margin-bottom: 22px;
    }

    .detail-section h4 {
        color: #263238;
        font-size: 15px;
        margin-bottom: 9px;
    }

    .detail-section p {
        color: #718096;
        font-size: 14px;
        line-height: 1.7;
        margin: 0;
    }

    .level-box {
        background: #f5f8f8;
        border-radius: 9px;
        padding: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14px;
    }

    .level-box strong {
        color: #087f70;
    }

    .btn-request {
        display: inline-block;
        background: #087f70;
        color: white;
        text-decoration: none;
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        margin-top: 22px;
    }

    .btn-request:hover {
        background: #06685d;
        color: white;
    }

    .review-summary {
    background: #f5f8f8;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 18px;
    }

    .rating-number {
        font-size: 32px;
        font-weight: 700;
        color: #263238;
    }

    .rating-stars {
        color: #f5a623;
        letter-spacing: 2px;
        margin: 5px 0;
    }

    .review-count {
        color: #849191;
        font-size: 13px;
    }

    .review-item {
        padding: 16px 0;
        border-bottom: 1px solid #edf0f0;
    }

    .review-item:last-child {
        border-bottom: none;
    }

    .reviewer-name {
        font-weight: 600;
        color: #263238;
        font-size: 14px;
    }

    .review-date {
        color: #9aa5a5;
        font-size: 12px;
    }

    .review-comment {
        color: #718096;
        font-size: 14px;
        line-height: 1.6;
        margin-top: 9px;
    }

    .empty-review {
        color: #849191;
        background: #f8fafa;
        border-radius: 9px;
        padding: 20px;
        text-align: center;
        font-size: 14px;
    }

    @media (max-width: 600px) {
        .detail-card {
            padding: 20px;
        }
    }
</style>

<div class="detail-container">

    <a href="{{ route('student.explore-skills.index') }}"
       class="back-link">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Jelajahi Keahlian
    </a>

    <div class="detail-card">

        <div class="mentor-profile">
            <div class="mentor-avatar">
                @if ($userSkill->user->avatar)
                    <img src="{{ asset('storage/' . $userSkill->user->avatar) }}"
                         alt="Foto {{ $userSkill->user->name }}">
                @else
                    {{ strtoupper(substr($userSkill->user->name, 0, 1)) }}
                @endif
            </div>

            <div>
                <h3>{{ $userSkill->user->name }}</h3>
                <p>Mentor SkillMate</p>
            </div>
        </div>

        <h2 class="skill-title">
            {{ $userSkill->skill->name }}
        </h2>

        @if ($userSkill->skill->skillCategory)
            <span class="category-badge">
                {{ $userSkill->skill->skillCategory->name }}
            </span>
        @endif

        <div class="detail-section">
            <h4>Deskripsi Keahlian</h4>
            <p>{{ $userSkill->description }}</p>
        </div>

        <div class="detail-section">
            <h4>Tingkat Kemampuan Mentor</h4>

            <div class="level-box">
                <span>Tingkat keahlian</span>

                <strong>
                    @switch($userSkill->proficiency)
                        @case('beginner')
                            Pemula
                            @break

                        @case('intermediate')
                            Menengah
                            @break

                        @case('advanced')
                            Mahir
                            @break

                        @default
                            {{ ucfirst($userSkill->proficiency) }}
                    @endswitch
                </strong>
            </div>
        </div>
        <div class="detail-section">
    <h4>Rating dan Ulasan Mentor</h4>

    <div class="review-summary">
        <div class="rating-number">
            {{ number_format($averageRating, 1) }}
            <small style="font-size: 15px; color: #849191;">/ 5</small>
        </div>

        <div class="rating-stars">
            @for ($i = 1; $i <= 5; $i++)
                @if ($i <= round($averageRating))
                    <i class="fas fa-star"></i>
                @else
                    <i class="far fa-star"></i>
                @endif
            @endfor
        </div>

        <div class="review-count">
            Berdasarkan {{ $totalReviews }} ulasan
        </div>
    </div>

    @forelse ($reviews as $review)
        <div class="review-item">

            <div class="d-flex justify-content-between flex-wrap gap-2">
                <span class="reviewer-name">
                    {{ $review->reviewer->name }}
                </span>

                <span class="review-date">
                    {{ $review->created_at->format('d M Y') }}
                </span>
            </div>

            <div class="rating-stars">
                @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= $review->rating)
                        <i class="fas fa-star"></i>
                    @else
                        <i class="far fa-star"></i>
                    @endif
                @endfor
            </div>

            <p class="review-comment">
                {{ $review->comment }}
            </p>

        </div>
    @empty
        <div class="empty-review">
            <i class="far fa-comment-dots mb-2"></i>
            <p class="mb-0">
                Belum ada ulasan untuk keahlian ini.
            </p>
        </div>
    @endforelse
</div>

        <a href="{{ route('student.learning-requests.create', $userSkill->id) }}"
                class="btn-request">
            Ajukan Permintaan Belajar
            <i class="fas fa-arrow-right"></i>
        </a>

    </div>
</div>

@endsection
