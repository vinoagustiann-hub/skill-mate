
@extends('layouts.admin')

@section('title', 'Kategori Skill')
@section('page-heading', 'Kategori Skill')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

    <style>
        .category-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .category-table thead th {
            padding: 15px 14px;
            background: #f7f9f9;
            color: #526363;
            font-size: 12px;
            text-align: left;
            border-bottom: 1px solid #e5eaea;
            white-space: nowrap;
        }

        .category-table tbody td {
            padding: 16px 14px;
            border-bottom: 1px solid #edf0f0;
            font-size: 13px;
            color: #354747;
            vertical-align: middle;
        }

        .category-table tbody tr:hover {
            background: #f9fbfb;
        }

        .category-filter {
            padding: 11px 13px;
            border: 1px solid #e0e7e7;
            border-radius: 7px;
            color: #657373;
            font-size: 13px;
        }

        #searchCategory {
            flex: 1;
            min-width: 220px;
        }

        #categoryTable_wrapper {
            width: 100%;
            color: #657373;
            font-size: 13px;
        }

        #categoryTable {
            width: 100% !important;
            border-collapse: collapse;
        }

        #categoryTable_wrapper .dt-layout-row {
            margin-top: 15px;
        }

        #categoryTable_wrapper .bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 22px;
        }

        #categoryTable_wrapper .dt-info {
            color: #849191;
            font-size: 13px;
            padding: 0;
        }

        #categoryTable_wrapper .dt-paging {
            margin-left: auto;
        }

        #categoryTable_wrapper .dt-paging button {
            border: 1px solid #e0e7e7 !important;
            background: white !important;
            color: #657373 !important;
            border-radius: 5px;
            margin-left: 4px;
            padding: 7px 11px;
        }

        #categoryTable_wrapper .dt-paging button.current {
            background: #087f70 !important;
            color: white !important;
            border-color: #087f70 !important;
        }

        #categoryTable_wrapper .dt-paging button:hover {
            background: #e8f5f2 !important;
            color: #087f70 !important;
        }

        #categoryTable_wrapper .dt-length select {
            padding: 7px 10px;
            border: 1px solid #e0e7e7;
            border-radius: 5px;
            margin: 0 5px;
        }

        .category-action {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            margin-right: 4px;
        }

        @media (max-width: 768px) {
            #categoryTable_wrapper .bottom {
                align-items: flex-start;
                flex-direction: column;
            }

            #categoryTable_wrapper .dt-paging {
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
                Data Kategori Skill
            </h2>

            <p style="font-size:14px; color:#849191;">
                Kelola kategori skill yang tersedia di SkillMate.
            </p>
        </div>

        <a href="{{ route('admin.categories.create') }}" style="
            display:inline-block;
            background:#087f70;
            color:white;
            text-decoration:none;
            padding:11px 18px;
            border-radius:7px;
            font-size:13px;
        ">
            + Tambah Kategori
        </a>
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
                id="searchCategory"
                class="category-filter"
                placeholder="Cari nama kategori..."
            >
        </div>

        <div style="overflow-x:auto;">
            <table id="categoryTable" class="category-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>

        <p style="font-size:12px; color:#849191; margin-top:18px;">
            Data kategori ditampilkan langsung dari database.
        </p>

    </div>

@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

    <script>
        $(document).ready(function () {
            const table = $('#categoryTable').DataTable({
                processing: true,
                serverSide: true,
                searching: true,

                ajax: {
                    url: "{{ route('admin.categories.data') }}"
                },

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
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ kategori',
                    infoEmpty: 'Tidak ada data kategori',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada kategori skill',
                    paginate: {
                        first: 'Pertama',
                        last: 'Terakhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                },

                dom: 'rt<"bottom"ip>'
            });

            $('#searchCategory').on('keyup', function () {
                table.search(this.value).draw();
            });
        });
    </script>
@endpush
