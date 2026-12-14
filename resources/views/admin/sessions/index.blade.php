
@extends('layouts.admin')

@section('title', 'Sesi Mentoring')
@section('page-heading', 'Sesi Mentoring')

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
    flex-wrap: wrap;
}

.filter-section input,
.filter-section select {
    padding: 11px 14px;
    border: 1px solid #e2e9e7;
    border-radius: 8px;
    background: white;
    font-size: 13px;
    outline: none;
}

.filter-section input {
    flex: 1;
    min-width: 220px;
}

.filter-section select {
    min-width: 160px;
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

#sessionTable {
    width: 100%;
    min-width: 950px;
    border-collapse: collapse !important;
}

#sessionTable th,
#sessionTable td {
    padding: 15px 18px;
    text-align: left;
    border-bottom: 1px solid #f0f3f2;
    font-size: 13px;
    color: #53615e;
}

#sessionTable th {
    background: #f8faf9;
    color: #71807c;
    font-weight: 600;
}

#sessionTable td strong {
    color: #334541;
}

.status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.upcoming {
    background: #fff5df;
    color: #b98522;
}

.ongoing {
    background: #e5f1ff;
    color: #397bb9;
}

.completed {
    background: #e5f6ed;
    color: #29945d;
}

.cancelled {
    background: #fdeaea;
    color: #c34c4c;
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

#sessionTable_wrapper .bottom {
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

#sessionTable_wrapper .dt-info {
    color: #84918e;
    font-size: 12px;
}

#sessionTable_wrapper .dt-paging button {
    border: 1px solid #e2e9e7 !important;
    border-radius: 6px !important;
    color: #53615e !important;
    margin-left: 4px !important;
    font-size: 12px;
}

#sessionTable_wrapper .dt-paging button.current {
    background: #087f70 !important;
    color: white !important;
    border-color: #087f70 !important;
}

#sessionTable_wrapper .dt-paging button:hover {
    background: #e8f4f1 !important;
    color: #087f70 !important;
}

#sessionTable_wrapper .dt-empty {
    text-align: center;
    padding: 25px;
}

@media (max-width: 600px) {
    #sessionTable_wrapper .bottom {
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
            <h2>Sesi Mentoring</h2>
            <p>Pantau seluruh sesi mentoring yang tersedia di SkillMate.</p>
        </div>
    </div>

    <div class="filter-section">
        <input
            type="text"
            id="searchSession"
            placeholder="Cari nama sesi, mentor, atau skill..."
        >

        <input
            type="date"
            id="filterDateFrom"
            title="Tanggal mulai"
        >

        <select id="filterStatus">
            <option value="">Semua Status</option>
            <option value="upcoming">Akan Datang</option>
            <option value="ongoing">Berlangsung</option>
            <option value="completed">Selesai</option>
            <option value="cancelled">Dibatalkan</option>
        </select>
    </div>

    <div class="table-card">
        <div class="table-header">
            <h3>Daftar Sesi Mentoring</h3>
        </div>

        <div class="table-responsive">
            <table id="sessionTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Sesi</th>
                        <th>Mentor</th>
                        <th>Skill</th>
                        <th>Jadwal</th>
                        <th>Peserta</th>
                        <th>Status</th>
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

        let table = $('#sessionTable').DataTable({
            processing: true,
            serverSide: true,

            ajax: {
                url: "{{ route('admin.sessions.data') }}",
                data: function (d) {
                    d.status = $('#filterStatus').val();
                    d.date_from = $('#filterDateFrom').val();
                }
            },

            columns: [
                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'title',
                    name: 'title'
                },
                {
                    data: 'mentor',
                    name: 'mentor'
                },
                {
                    data: 'skill',
                    name: 'skill'
                },
                {
                    data: 'schedule',
                    name: 'starts_at',
                    searchable: false
                },
                {
                    data: 'participants',
                    name: 'participants_count',
                    searchable: false
                },
                {
                    data: 'status_label',
                    name: 'status',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
            ],

            order: [[4, 'desc']],
            pageLength: 10,
            lengthMenu: [10, 25, 50],
            dom: 'rt<"bottom"ip>',

            language: {
                processing: 'Memuat data...',
                emptyTable: 'Belum ada sesi mentoring',
                zeroRecords: 'Data tidak ditemukan',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ sesi',
                infoEmpty: 'Tidak ada data sesi',
                infoFiltered: '(disaring dari _MAX_ total sesi)',
                paginate: {
                    first: 'Pertama',
                    last: 'Terakhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });

        // Pencarian nama sesi, mentor, dan skill
        $('#searchSession').on('input', function () {
            table.search(this.value).draw();
        });

        // Filter status
        $('#filterStatus').on('change', function () {
            table.draw();
        });

        // Filter tanggal awal dan akhir
        $('#filterDateFrom, #filterDateTo').on('change', function () {
            table.draw();
        });

    });
</script>
@endpush
