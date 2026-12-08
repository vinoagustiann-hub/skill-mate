
@extends('layouts.admin')

@section('title', 'Permintaan Belajar')
@section('page-heading', 'Permintaan Belajar')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

    <style>
        .request-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        .request-table thead th {
            padding: 15px 14px;
            background: #f7f9f9;
            color: #526363;
            font-size: 12px;
            text-align: left;
            border-bottom: 1px solid #e5eaea;
            white-space: nowrap;
        }

        .request-table tbody td {
            padding: 16px 14px;
            border-bottom: 1px solid #edf0f0;
            font-size: 13px;
            color: #354747;
            vertical-align: middle;
        }

        .request-table tbody tr:hover {
            background: #f9fbfb;
        }

        .request-filter {
            flex: 1;
            min-width: 220px;
            padding: 11px 13px;
            border: 1px solid #e0e7e7;
            border-radius: 7px;
            color: #657373;
            font-size: 13px;
        }

        #requestTable_wrapper {
            width: 100%;
            color: #657373;
            font-size: 13px;
        }

        #requestTable {
            width: 100% !important;
            border-collapse: collapse;
        }

        #requestTable_wrapper .bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 22px;
        }

        #requestTable_wrapper .dt-info {
            color: #849191;
            font-size: 13px;
            padding: 0;
        }

        #requestTable_wrapper .dt-paging {
            margin-left: auto;
        }

        #requestTable_wrapper .dt-paging button {
            border: 1px solid #e0e7e7 !important;
            background: white !important;
            color: #657373 !important;
            border-radius: 5px;
            margin-left: 4px;
            padding: 7px 11px;
        }

        #requestTable_wrapper .dt-paging button.current {
            background: #087f70 !important;
            color: white !important;
            border-color: #087f70 !important;
        }

        #requestTable_wrapper .dt-paging button:hover {
            background: #e8f5f2 !important;
            color: #087f70 !important;
        }

        #requestTable_wrapper .dt-length select {
            padding: 7px 10px;
            border: 1px solid #e0e7e7;
            border-radius: 5px;
            margin: 0 5px;
        }

        .request-action {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            background: #e8f5f2;
            color: #087f70;
        }

        .request-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .pending {
            background: #fff5df;
            color: #b98522;
        }

        .accepted {
            background: #e5f6ed;
            color: #29945d;
        }

        .rejected {
            background: #fdeaea;
            color: #d35d5d;
        }

        .cancelled {
            background: #edf0f2;
            color: #687780;
        }

        @media (max-width: 768px) {
            #requestTable_wrapper .bottom {
                align-items: flex-start;
                flex-direction: column;
            }

            #requestTable_wrapper .dt-paging {
                margin-left: 0;
            }
        }
    </style>
@endpush

@section('content')

    <div style="margin-bottom:25px;">
        <div>
            <h2 style="font-size:22px; margin-bottom:8px;">
                Permintaan Belajar
            </h2>

            <p style="font-size:14px; color:#849191;">
                Kelola permintaan belajar yang diajukan oleh siswa.
            </p>
        </div>
    </div>

    <div style="
        background:white;
        padding:22px;
        border:1px solid #e5eaea;
        border-radius:10px;
    ">

        <div style="
            display:flex;
            justify-content:space-between;
            gap:12px;
            margin-bottom:22px;
            flex-wrap:wrap;
        ">
            <input
                type="text"
                id="searchRequest"
                class="request-filter"
                placeholder="Cari nama siswa atau skill..."
            >

            <select id="filterStatus" class="request-filter" style="max-width:220px;">
                <option value="">Semua Status</option>
                <option value="pending">Menunggu</option>
                <option value="accepted">Diterima</option>
                <option value="rejected">Ditolak</option>
                <option value="cancelled">Dibatalkan</option>
            </select>
        </div>

        <div style="overflow-x:auto;">
            <table id="requestTable" class="request-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Siswa</th>
                        <th>Skill</th>
                        <th>Tujuan Pembelajaran</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>

        <p style="font-size:12px; color:#849191; margin-top:18px;">
            Data permintaan belajar ditampilkan langsung dari database.
        </p>

    </div>

@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

    <script>
        $(document).ready(function () {
            const table = $('#requestTable').DataTable({
                processing: true,
                serverSide: true,
                searching: true,

                ajax: {
                    url: "{{ route('admin.learning-requests.data') }}",
                    data: function (d) {
                        d.status = $('#filterStatus').val();
                    }
                },



                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'id',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'student_name',
                        name: 'student_name',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'skill_name',
                        name: 'skill_name',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'learning_objective',
                        name: 'learning_objective'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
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

                language: {
                    processing: 'Memuat data...',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ permintaan',
                    infoEmpty: 'Tidak ada data permintaan',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada permintaan belajar',
                    paginate: {
                        first: 'Pertama',
                        last: 'Terakhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                },

                dom: 'rt<"bottom"ip>'
            });

            $('#searchRequest').on('keyup', function () {
                table.search(this.value).draw();
            });

            $('#filterStatus').on('change', function () {
                table.draw();
            });
        });
    </script>
@endpush
