
@extends('layouts.admin')

@section('title', 'Ulasan')
@section('page-heading', 'Ulasan')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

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

.filter-section {
    display: flex;
    gap: 12px;
}

.filter-section input {
    flex: 1;
    min-width: 220px;
    padding: 11px 14px;
    border: 1px solid #e2e9e7;
    border-radius: 8px;
    background: white;
    font-size: 13px;
    outline: none;
}

.table-card {
    background: white;
    border: 1px solid #e9efed;
    border-radius: 12px;
    overflow: hidden;
}

.table-header {
    padding: 18px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #edf1f0;
}

.table-header h3 {
    margin: 0;
    font-size: 15px;
    color: #263b38;
}

.table-responsive {
    overflow-x: auto;
}

#reviewTable {
    width: 100%;
    min-width: 950px;
    border-collapse: collapse !important;
}

#reviewTable th,
#reviewTable td {
    padding: 15px 18px;
    text-align: left;
    border-bottom: 1px solid #f0f3f2;
    font-size: 13px;
    color: #53615e;
}

#reviewTable th {
    background: #f8faf9;
    color: #71807c;
    font-weight: 600;
}

#reviewTable td strong {
    color: #334541;
}

#reviewTable td small {
    display: block;
    margin-top: 4px;
    color: #84918e;
    font-size: 11px;
}

.rating {
    color: #b98522;
    font-weight: 600;
    white-space: nowrap;
}

.comment-text {
    max-width: 250px;
    white-space: normal;
    line-height: 1.5;
}

.btn-detail {
    display: inline-block;
    padding: 7px 12px;
    border: 1px solid #dce9e5;
    background: white;
    color: #278b70;
    border-radius: 6px;
    text-decoration: none;
    font-size: 12px;
}

.btn-detail:hover {
    background: #f0f8f5;
}

#reviewTable_wrapper .bottom {
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

#reviewTable_wrapper .dt-info {
    color: #84918e;
    font-size: 12px;
}

#reviewTable_wrapper .dt-paging button {
    border: 1px solid #e2e9e7 !important;
    border-radius: 6px !important;
    color: #53615e !important;
    margin-left: 4px !important;
    font-size: 12px;
}

#reviewTable_wrapper .dt-paging button.current {
    background: #087f70 !important;
    color: white !important;
    border-color: #087f70 !important;
}

#reviewTable_wrapper .dt-paging button:hover {
    background: #e8f4f1 !important;
    color: #087f70 !important;
}

@media (max-width: 600px) {
    #reviewTable_wrapper .bottom {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>
@endpush

@section('content')
<div class="page-content">

    <div class="page-intro">
        <div>
            <h2>Ulasan Sesi Mentoring</h2>
            <p>Pantau seluruh ulasan dan penilaian dari siswa.</p>
        </div>
    </div>

    <div class="filter-section">
        <input type="text" id="searchReview"
            placeholder="Cari nama siswa, mentor, atau sesi...">
    </div>

    <div class="table-card">
        <div class="table-header">
            <h3>Daftar Ulasan</h3>
        </div>

        <div class="table-responsive">
            <table id="reviewTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pemberi Ulasan</th>
                        <th>Nama Sesi</th>
                        <th>Mentor</th>
                        <th>Rating</th>
                        <th>Komentar</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

<script>
$(document).ready(function () {

    let table = $('#reviewTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.reviews.data') }}",

        columns: [
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false
            },
            {
                data: 'student',
                name: 'student'
            },
            {
                data: 'session',
                name: 'session'
            },
            {
                data: 'mentor',
                name: 'mentor'
            },
            {
                data: 'rating',
                name: 'rating',
                searchable: false
            },
            {
                data: 'comment',
                name: 'comment',
                orderable: false
            },
            {
                data: 'submitted_at',
                name: 'created_at'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ],

        order: [[6, 'desc']],
        pageLength: 10,
        lengthMenu: [10, 25, 50],
        dom: 'rt<"bottom"ip>',

        language: {
            processing: 'Memuat data...',
            emptyTable: 'Belum ada ulasan',
            zeroRecords: 'Data tidak ditemukan',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ ulasan',
            infoEmpty: 'Tidak ada data ulasan',
            infoFiltered: '(disaring dari _MAX_ total ulasan)',
            paginate: {
                first: 'Pertama',
                last: 'Terakhir',
                next: 'Berikutnya',
                previous: 'Sebelumnya'
            }
        }
    });

    $('#searchReview').on('keyup', function () {
        table.search(this.value).draw();
    });

});
</script>
@endpush
