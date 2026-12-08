
@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page-heading', 'Manajemen Pengguna')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

    <style>
        .user-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .user-table thead th {
            padding: 14px;
            background: #f7f9f9;
            color: #657373;
            font-size: 12px;
            text-align: left;
        }

        .user-table tbody td {
            padding: 16px 14px;
            border-bottom: 1px solid #edf0f0;
            font-size: 13px;
        }

        .status-active {
            background: #e8f5f2;
            color: #087f70;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
        }

        .status-inactive {
            background: #fff5e5;
            color: #c18a2d;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
        }

        .user-filter {
            padding: 11px 13px;
            border: 1px solid #e0e7e7;
            border-radius: 7px;
            color: #657373;
            font-size: 13px;
        }

        #searchUser {
            flex: 1;
            min-width: 220px;
        }

        .dataTables_wrapper {
            font-size: 13px;
            color: #657373;
        }

        .dataTables_wrapper .dt-layout-row {
            margin-top: 15px;
        }

/* Wrapper DataTables */
#usersTable_wrapper {
    width: 100%;
    color: #657373;
    font-size: 13px;
}

/* Tabel */
#usersTable {
    width: 100% !important;
    border-collapse: collapse;
}

#usersTable thead th {
    background: #f7f9f9;
    color: #526363;
    padding: 15px 14px;
    border-bottom: 1px solid #e5eaea;
    white-space: nowrap;
}

#usersTable tbody td {
    padding: 16px 14px;
    border-bottom: 1px solid #edf0f0;
    color: #354747;
    vertical-align: middle;
}

#usersTable tbody tr:hover {
    background: #f9fbfb;
}

/* Bagian bawah tabel */
#usersTable_wrapper .bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 22px;
}

/* Informasi jumlah data */
#usersTable_wrapper .dt-info {
    color: #849191;
    font-size: 13px;
    padding: 0;
}

/* Pagination */
#usersTable_wrapper .dt-paging {
    margin-left: auto;
}

#usersTable_wrapper .dt-paging button {
    border: 1px solid #e0e7e7 !important;
    background: white !important;
    color: #657373 !important;
    border-radius: 5px;
    margin-left: 4px;
    padding: 7px 11px;
}

#usersTable_wrapper .dt-paging button.current {
    background: #087f70 !important;
    color: white !important;
    border-color: #087f70 !important;
}

#usersTable_wrapper .dt-paging button:hover {
    background: #e8f5f2 !important;
    color: #087f70 !important;
}

/* Jumlah data per halaman */
#usersTable_wrapper .dt-length select {
    padding: 7px 10px;
    border: 1px solid #e0e7e7;
    border-radius: 5px;
    margin: 0 5px;
}

/* Responsif */
@media (max-width: 768px) {
    #usersTable_wrapper .bottom {
        align-items: flex-start;
        flex-direction: column;
    }

    #usersTable_wrapper .dt-paging {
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
                Data Pengguna
            </h2>
            <p style="font-size:14px; color:#849191;">
                Kelola akun Admin dan Siswa SkillMate.
            </p>
        </div>

        <a href="{{ route('admin.users.create') }}" style="
    display:inline-block;
    background:#087f70;
    color:white;
    text-decoration:none;
    padding:11px 18px;
    border-radius:7px;
    font-size:13px;
">
    + Tambah Pengguna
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
                id="searchUser"
                class="user-filter"
                placeholder="Cari nama atau email pengguna..."
            >

            <select id="filterRole" class="user-filter">
                <option value="">Semua Role</option>
                <option value="Admin">Admin</option>
                <option value="Siswa">Siswa</option>
            </select>

            <select id="filterStatus" class="user-filter">
                <option value="">Semua Status</option>
                <option value="active">Aktif</option>
                <option value="inactive">Tidak Aktif</option>
            </select>

        </div>

        <div style="overflow-x:auto;">
            <table id="usersTable" class="user-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>

        <p style="font-size:12px; color:#849191; margin-top:18px;">
            Data pengguna ditampilkan langsung dari database.
        </p>

    </div>

@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

    <script>
        $(document).ready(function () {
            const table = $('#usersTable').DataTable({
                processing: true,
                serverSide: true,
                searching: true,
                ajax: {
                    url: "{{ route('admin.users.data') }}",
                    data: function (d) {
                        d.role = $('#filterRole').val();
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
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'nis',
                        name: 'nis',
                        defaultContent: '-'
                    },
                    {
                        data: 'class_name',
                        name: 'class_name',
                        defaultContent: '-'
                    },
                    {
                        data: 'role_name',
                        name: 'role_name'
                    },
                    {
                        data: 'status',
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
                order: [[1, 'asc']],
                pageLength: 10,
                lengthMenu: [10, 25, 50],
                language: {
                    processing: 'Memuat data...',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ pengguna',
                    infoEmpty: 'Tidak ada data pengguna',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada data pengguna',
                    paginate: {
                        first: 'Pertama',
                        last: 'Terakhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                },
                dom: 'rt<"bottom"ip>'
            });

            $('#searchUser').on('keyup', function () {
                table.search(this.value).draw();
            });

            $('#filterRole, #filterStatus').on('change', function () {
                table.ajax.reload();
            });
        });
    </script>
@endpush
