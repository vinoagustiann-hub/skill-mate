
@extends('layouts.student')

@section('title', 'Jelajahi Keahlian')
@section('page-heading', 'Jelajahi Keahlian')

@section('content')

<style>
    .explore-container {
        padding: 5px 0;
    }

    .explore-header {
        margin-bottom: 24px;
    }

    .explore-header h2 {
        font-size: 23px;
        font-weight: 700;
        color: #263238;
        margin-bottom: 7px;
    }

    .explore-header p {
        color: #718096;
        margin: 0;
    }

    .filter-card {
        background: white;
        border: 1px solid #e5eaea;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
    }

    .filter-form {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .filter-form input,
    .filter-form select {
        flex: 1;
        min-width: 180px;
        border: 1px solid #dce3e3;
        border-radius: 8px;
        padding: 11px 13px;
        outline: none;
        font-size: 14px;
    }

    .filter-form input:focus,
    .filter-form select:focus {
        border-color: #087f70;
    }

    .btn-search {
        background: #087f70;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 22px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-search:hover {
        background: #06685d;
    }

    .btn-reset {
        background: #eef2f2;
        color: #526262;
        border-radius: 8px;
        padding: 10px 18px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        font-size: 14px;
    }

    .skill-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .skill-card {
        background: white;
        border: 1px solid #e5eaea;
        border-radius: 12px;
        padding: 22px;
        transition: 0.2s;
    }

    .skill-card:hover {
        border-color: #087f70;
        transform: translateY(-3px);
        box-shadow: 0 5px 18px rgba(0,0,0,0.05);
    }

    .mentor-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #e4f4f1;
        color: #087f70;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        font-weight: 700;
        flex-shrink: 0;
        overflow: hidden;
    }

    .mentor-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .mentor-info {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .mentor-info h4 {
        font-size: 15px;
        font-weight: 700;
        margin: 0 0 4px;
        color: #263238;
    }

    .mentor-info span {
        font-size: 12px;
        color: #849191;
    }

    .skill-name {
        font-size: 18px;
        font-weight: 700;
        color: #263238;
        margin-bottom: 9px;
    }

    .skill-category {
        display: inline-block;
        background: #e8f5f2;
        color: #087f70;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .skill-description {
        color: #718096;
        font-size: 13px;
        line-height: 1.6;
        min-height: 62px;
        margin-bottom: 18px;
    }

    .skill-level {
        border-top: 1px solid #edf0f0;
        padding-top: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
    }

    .skill-level strong {
        color: #087f70;
        font-weight: 600;
    }

    .empty-state {
        background: white;
        border: 1px solid #e5eaea;
        border-radius: 12px;
        padding: 55px 20px;
        text-align: center;
        color: #718096;
        grid-column: 1 / -1;
    }

    .empty-state h4 {
        color: #263238;
        margin-bottom: 8px;
    }

    .pagination-container {
        margin-top: 25px;
    }

    .skill-rating {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 14px;
        font-size: 13px;
    }

    .skill-rating .stars {
        color: #f5a623;
        letter-spacing: 1px;
    }

    .skill-rating .rating-value {
        color: #263238;
        font-weight: 700;
    }

    .skill-rating .review-count {
        color: #849191;
        font-size: 12px;
    }

    @media (max-width: 1000px) {
        .skill-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .skill-grid {
            grid-template-columns: 1fr;
        }

        .filter-form {
            flex-direction: column;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
        }
    }

    .skill-card-link {
    display: block;
    color: inherit;
    text-decoration: none;
}

.skill-card-link:hover {
    color: inherit;
    text-decoration: none;
}
</style>

<div class="explore-container">

    <div class="explore-header">
        <h2>Temukan Mentor</h2>
        <p>Jelajahi berbagai keahlian dan temukan teman yang bisa membantumu belajar.</p>
    </div>

    <div class="filter-card">
        <form action="{{ route('student.explore-skills.index') }}"
              method="GET"
              class="filter-form">

            <input
                type="text"
                name="search"
                placeholder="Cari nama mentor atau keahlian..."
                value="{{ request('search') }}"
            >

            <select name="category">
                <option value="">Semua Kategori</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn-search">
                Cari
            </button>

            <a href="{{ route('student.explore-skills.index') }}"
               class="btn-reset">
                Reset
            </a>

        </form>
    </div>

    <div class="skill-grid">

        @forelse ($userSkills as $userSkill)

            <a href="{{ route('student.explore-skills.show', $userSkill->id) }}"
                class="skill-card skill-card-link">

                <div class="mentor-info">
                    <div class="mentor-avatar">
                        @if ($userSkill->user->avatar)
                            <img src="{{ asset('storage/' . $userSkill->user->avatar) }}"
                                 alt="Foto {{ $userSkill->user->name }}">
                        @else
                            {{ strtoupper(substr($userSkill->user->name, 0, 1)) }}
                        @endif
                    </div>

                    <div>
                        <h4>{{ $userSkill->user->name }}</h4>
                        <span>Mentor SkillMate</span>
                    </div>
                </div>

                <div class="skill-name">
                    {{ $userSkill->skill->name }}
                </div>

                @if ($userSkill->skill->skillCategory)
                    <div class="skill-category">
                        {{ $userSkill->skill->skillCategory->name }}
                    </div>
                @endif

                <p class="skill-description">
                    {{ $userSkill->description }}
                </p>

            <div class="skill-rating">
                @if ($userSkill->total_reviews > 0)
                    <span class="stars">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= round($userSkill->average_rating))
                                <i class="fas fa-star"></i>
                            @else
                                <i class="far fa-star"></i>
                            @endif
                        @endfor
                    </span>
                    <span class="rating-value">
                        {{ number_format($userSkill->average_rating, 1) }}
                    </span>

                    <span class="review-count">
                        ({{ $userSkill->total_reviews }} ulasan)
                    </span>
                @else
                    <span class="review-count">
                        <i class="far fa-star"></i>
                        Belum ada ulasan
                    </span>
                @endif
            </div>

                <div class="skill-level">
                    <span>Tingkat Kemampuan</span>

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

            </a>

        @empty

            <div class="empty-state">
                <h4>Keahlian Belum Ditemukan</h4>
                <p>Belum ada mentor yang sesuai dengan pencarianmu.</p>
            </div>

        @endforelse

    </div>

    <div class="pagination-container">
        {{ $userSkills->links() }}
    </div>

</div>

@endsection
