
@extends('layouts.admin')

@section('title', 'Detail Ulasan')
@section('page-heading', 'Detail Ulasan')

@section('content')
<div class="page-content">

    <div class="page-intro">
        <div>
            <h2>Detail Ulasan</h2>
            <p>Informasi lengkap mengenai ulasan sesi mentoring.</p>
        </div>

        <a href="{{ route('admin.reviews.index') }}" class="btn-back">
            Kembali
        </a>
    </div>

    <div class="detail-card">
        <h3>Informasi Ulasan</h3>

        <div class="detail-grid">

            <div class="detail-item">
                <label>Pemberi Ulasan</label>
                <p>{{ $review->reviewer->name ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Email Siswa</label>
                <p>{{ $review->reviewer->email ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Nama Sesi</label>
                <p>{{ $review->mentoringSession->title ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Mentor</label>
                <p>
                    {{ $review->mentoringSession->userSkill->user->name ?? '-' }}
                </p>
            </div>

            <div class="detail-item">
                <label>Skill</label>
                <p>
                    {{ $review->mentoringSession->userSkill->skill->name ?? '-' }}
                </p>
            </div>

            <div class="detail-item">
                <label>Rating</label>
                <p class="rating">{{ $review->rating }} / 5</p>
            </div>

            <div class="detail-item">
                <label>Tanggal Ulasan</label>
                <p>
                    {{ $review->created_at
                        ? $review->created_at->format('d M Y, H:i')
                        : '-' }}
                </p>
            </div>

        </div>

        <div class="detail-description">
            <label>Komentar Ulasan</label>
            <p>{{ $review->comment ?: 'Tidak ada komentar.' }}</p>
        </div>
    </div>

</div>

<style>
.page-content {
    display: flex;
    flex-direction: column;
    gap: 22px;
}

.page-intro {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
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

.btn-back {
    padding: 9px 15px;
    border: 1px solid #dce9e5;
    border-radius: 8px;
    color: #278b70;
    background: white;
    text-decoration: none;
    font-size: 13px;
}

.btn-back:hover {
    background: #f0f8f5;
}

.detail-card {
    background: white;
    border: 1px solid #e9efed;
    border-radius: 12px;
    padding: 22px;
}

.detail-card h3 {
    margin: 0 0 20px;
    font-size: 15px;
    color: #263b38;
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.detail-item label,
.detail-description label {
    display: block;
    margin-bottom: 7px;
    color: #84918e;
    font-size: 12px;
}

.detail-item p,
.detail-description p {
    margin: 0;
    color: #334541;
    font-size: 13px;
    line-height: 1.6;
}

.rating {
    color: #b98522 !important;
    font-weight: 700;
}

.detail-description {
    border-top: 1px solid #edf1f0;
    margin-top: 22px;
    padding-top: 20px;
}

@media (max-width: 600px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }

    .detail-card {
        padding: 16px;
    }
}
</style>
@endsection
