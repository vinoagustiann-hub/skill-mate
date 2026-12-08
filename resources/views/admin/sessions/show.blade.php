
@extends('layouts.admin')

@section('title', 'Detail Sesi Mentoring')
@section('page-heading', 'Detail Sesi Mentoring')

@section('content')
<div class="page-content">

    <div class="page-intro">
        <div>
            <h2>Detail Sesi Mentoring</h2>
            <p>Informasi lengkap mengenai sesi mentoring.</p>
        </div>

        <a href="{{ route('admin.sessions.index') }}" class="btn-back">
            Kembali
        </a>
    </div>

    <div class="detail-card">
        <h3>Informasi Sesi</h3>

        <div class="detail-grid">
            <div class="detail-item">
                <label>Nama Sesi</label>
                <p>{{ $session->title }}</p>
            </div>

            <div class="detail-item">
                <label>Skill</label>
                <p>{{ $session->userSkill->skill->name ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Nama Mentor</label>
                <p>{{ $session->userSkill->user->name ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Dibuat Oleh</label>
                <p>{{ $session->creator->name ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Jadwal Mulai</label>
                <p>
                    {{ $session->starts_at
                        ? $session->starts_at->format('d M Y, H:i')
                        : '-' }}
                </p>
            </div>

            <div class="detail-item">
                <label>Jadwal Selesai</label>
                <p>
                    {{ $session->ends_at
                        ? $session->ends_at->format('d M Y, H:i')
                        : '-' }}
                </p>
            </div>

            <div class="detail-item">
                <label>Lokasi</label>
                <p>{{ $session->location ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Kuota Peserta</label>
                <p>{{ $session->participants->count() }} / {{ $session->quota }}</p>
            </div>

            <div class="detail-item">
                <label>Status</label>
                <p class="status {{ $session->status }}">
                    @switch($session->status)
                        @case('upcoming') Akan Datang @break
                        @case('ongoing') Berlangsung @break
                        @case('completed') Selesai @break
                        @case('cancelled') Dibatalkan @break
                        @default Tidak diketahui
                    @endswitch
                </p>
            </div>
        </div>

        <div class="detail-description">
            <label>Deskripsi Sesi</label>
            <p>{{ $session->description ?: 'Tidak ada deskripsi.' }}</p>
        </div>
    </div>

    <div class="detail-card">
        <h3>Daftar Peserta</h3>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peserta</th>
                        <th>Email</th>
                        <th>Status Kehadiran</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($session->participants as $index => $participant)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $participant->student->name ?? '-' }}</td>
                            <td>{{ $participant->student->email ?? '-' }}</td>
                            <td>
                                @if ($participant->attendance_status === 'present')
                                    Hadir
                                @elseif ($participant->attendance_status === 'absent')
                                    Tidak Hadir
                                @else
                                    Terdaftar
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-data">
                                Belum ada peserta yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="detail-card">
        <h3>Ulasan Sesi</h3>

        @forelse ($session->reviews as $review)
            <div class="review-item">
                <strong>{{ $review->reviewer->name ?? '-' }}</strong>
                <span>{{ $review->rating }} / 5</span>
                <p>{{ $review->comment ?: 'Tidak ada komentar.' }}</p>
            </div>
        @empty
            <p class="empty-data">Belum ada ulasan untuk sesi ini.</p>
        @endforelse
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

.detail-description {
    border-top: 1px solid #edf1f0;
    margin-top: 22px;
    padding-top: 20px;
}

.status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.status.upcoming {
    background: #fff5df;
    color: #b98522;
}

.status.ongoing {
    background: #e5f1ff;
    color: #397bb9;
}

.status.completed {
    background: #e5f6ed;
    color: #29945d;
}

.status.cancelled {
    background: #fdeaea;
    color: #c34c4c;
}

.table-responsive {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 550px;
    border-collapse: collapse;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #f0f3f2;
    font-size: 13px;
    color: #53615e;
}

th {
    background: #f8faf9;
    color: #71807c;
    font-weight: 600;
}

.empty-data {
    text-align: center;
    color: #84918e;
    padding: 20px;
    font-size: 13px;
}

.review-item {
    padding: 15px 0;
    border-bottom: 1px solid #edf1f0;
    font-size: 13px;
}

.review-item:first-of-type {
    padding-top: 0;
}

.review-item strong {
    color: #334541;
}

.review-item span {
    float: right;
    color: #b98522;
    font-weight: 600;
}

.review-item p {
    color: #71807c;
    margin: 8px 0 0;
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
