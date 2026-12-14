
@extends('layouts.admin')

@section('title', 'Data Skill')
@section('page-heading', 'Data Skill')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

    <style>
        .skill-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .skill-table thead th {
            padding: 15px 14px;
            background: #f7f9f9;
            color: #526363;
            font-size: 12px;
            text-align: left;
            border-bottom: 1px solid #e5eaea;
            white-space: nowrap;
        }

        .skill-table tbody td {
            padding: 16px 14px;
            border-bottom: 1px solid #edf0f0;
            font-size: 13px;
            color: #354747;
            vertical-align: middle;
        }

        .skill-table tbody tr:hover {
            background: #f9fbfb;
        }

        .skill-filter {
            flex: 1;
            min-width: 220px;
            padding: 11px 13px;
            border: 1px solid #e0e7e7;
            border-radius: 7px;
            color: #657373;
            font-size: 13px;
        }

        #skillsTable_wrapper {
            width: 100%;
            color: #657373;
            font-size: 13px;
        }

        #skillsTable {
            width: 100% !important;
            border-collapse: collapse;
        }

        #skillsTable_wrapper .bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 22px;
        }

        #skillsTable_wrapper .dt-info {
            color: #849191;
            font-size: 13px;
            padding: 0;
        }

        #skillsTable_wrapper .dt-paging {
            margin-left: auto;
        }

        #skillsTable_wrapper .dt-paging button {
            border: 1px solid #e0e7e7 !important;
            background: white !important;
            color: #657373 !important;
            border-radius: 5px;
            margin-left: 4px;
            padding: 7px 11px;
        }

        #skillsTable_wrapper .dt-paging button.current {
            background: #087f70 !important;
            color: white !important;
            border-color: #087f70 !important;
        }

        #skillsTable_wrapper .dt-paging button:hover {
            background: #e8f5f2 !important;
            color: #087f70 !important;
        }

        #skillsTable_wrapper .dt-length select {
            padding: 7px 10px;
            border: 1px solid #e0e7e7;
            border-radius: 5px;
            margin: 0 5px;
        }

        .skill-action {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            margin-right: 4px;
            background: #e8f5f2;
            color: #087f70;
        }

        @media (max-width: 768px) {
            #skillsTable_wrapper .bottom {
                align-items: flex-start;
                flex-direction: column;
            }

            #skillsTable_wrapper .dt-paging {
                margin-left: 0;
            }
        }
    </style>
@endpush

@section('content')

    @if (session('success'))
    <div style="background:#e8f5f2; color:#087f70; padding:13px 16px; border-radius:7px; margin-bottom:20px; font-size:13px;">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div style="background:#fff0f0; color:#c03939; padding:13px 16px; border-radius:7px; margin-bottom:20px; font-size:13px;">
        {{ session('error') }}
    </div>
@endif

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div>
            <h2 style="font-size:22px; margin-bottom:8px;">
                Data Skill
            </h2>

            <p style="font-size:14px; color:#849191;">
                Kelola daftar skill yang tersedia di SkillMate.
            </p>
        </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('admin.skills.export') }}" style="
            display:inline-block;
            background:#e8f5f2;
            color:#087f70;
            text-decoration:none;
            padding:11px 18px;
            border-radius:7px;
            font-size:13px;
            font-weight:600;
        ">
            <i class="fas fa-file-excel"></i>
            Export Excel
        </a>

        <a href="{{ route('admin.skills.create') }}" style="
            display:inline-block;
            background:#087f70;
            color:white;
            text-decoration:none;
            padding:11px 18px;
            border-radius:7px;
            font-size:13px;
        ">
            + Tambah Skill
        </a>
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
                id="searchSkill"
                class="skill-filter"
                placeholder="Cari nama skill..."
            >
        </div>

        <div style="overflow-x:auto;">
            <table id="skillsTable" class="skill-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Skill</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>

        <p style="font-size:12px; color:#849191; margin-top:18px;">
            Data skill ditampilkan langsung dari database.
        </p>

    </div>

@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

    <script>
        $(document).ready(function () {
            const table = $('#skillsTable').DataTable({
                processing: true,
                serverSide: true,
                searching: true,

                ajax: "{{ route('admin.skills.data') }}",

                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'id',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'category_name',
                        name: 'skillCategory.name'
                    },
                    {
                        data: 'description',
                        name: 'description',
                        defaultContent: '-'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],

                order: [[1, 'asc']],
                pageLength: 10,
                lengthMenu: [10, 25, 50],

                language: {
                    processing: 'Memuat data...',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ skill',
                    infoEmpty: 'Tidak ada data skill',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada data skill',
                    paginate: {
                        first: 'Pertama',
                        last: 'Terakhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                },

                dom: 'rt<"bottom"ip>'
            });

            $('#searchSkill').on('keyup', function () {
                table.search(this.value).draw();
            });
        });
    </script>
@endpush
