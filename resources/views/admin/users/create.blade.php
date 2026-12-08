
@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('page-heading', 'Tambah Pengguna')

@section('content')

    <div style="margin-bottom:25px;">
        <h2 style="font-size:22px; margin-bottom:8px;">
            Tambah Pengguna
        </h2>
        <p style="font-size:14px; color:#849191;">
            Buat akun baru untuk Admin atau Siswa SkillMate.
        </p>
    </div>

    <div style="
        background:white;
        padding:25px;
        border:1px solid #e5eaea;
        border-radius:10px;
        max-width:850px;
    ">

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div style="margin-bottom:20px;">
                <label>Nama Lengkap</label>
                <input type="text" name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;">
                @error('name')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom:20px;">
                <label>Email</label>
                <input type="email" name="email"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    required
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;">
                @error('email')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom:20px;">
                <label>Password</label>
                <input type="password" name="password"
                    placeholder="Minimal 8 karakter"
                    required
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;">
                @error('password')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom:20px;">
                <label>Role Pengguna</label>
                <select name="role_id" id="role_id" required
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;">
                    <option value="">Pilih Role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}"
                            data-role="{{ $role->name }}"
                            {{ old('role_id') == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                @error('role_id')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            <div id="studentFields" style="display:none;">

                <div style="margin-bottom:20px;">
                    <label>NIS</label>

                    <input
                     type="text"
                    name="nis"
                    value="{{ old('nis') }}"
                    placeholder="Masukkan NIS"
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;"
                    >
                    @error('nis')
                        <small style="color:red;">{{ $message }}</small>
                    @enderror
                </div>

                <div style="margin-bottom:20px;">
                    <label>Kelas</label>
                    <input type="text" name="class_name"
                        value="{{ old('class_name') }}"
                        placeholder="Contoh: XI PPLG 1"
                        style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;">
                    @error('class_name')
                        <small style="color:red;">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div style="margin-bottom:25px;">
                <label>Bio (Opsional)</label>
                <textarea name="bio"
                    rows="3"
                    placeholder="Masukkan deskripsi singkat pengguna"
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;">{{ old('bio') }}</textarea>
                @error('bio')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="display:flex; gap:10px;">
                <a href="{{ route('admin.users.index') }}"
                    style="padding:11px 18px; border:1px solid #dce4e4; border-radius:7px; text-decoration:none; color:#657373; font-size:13px;">
                    Kembali
                </a>

                <button type="submit"
                    style="background:#087f70; color:white; border:none; padding:11px 18px; border-radius:7px; cursor:pointer; font-size:13px;">
                    Simpan Pengguna
                </button>
            </div>

        </form>
    </div>

@endsection

@push('scripts')
<script>
    const roleSelect = document.getElementById('role_id');
    const studentFields = document.getElementById('studentFields');

    function toggleStudentFields() {
        const selectedOption = roleSelect.options[roleSelect.selectedIndex];
        const selectedRole = selectedOption?.dataset.role;

        studentFields.style.display =
            selectedRole === 'Siswa' ? 'block' : 'none';
    }

    roleSelect.addEventListener('change', toggleStudentFields);

    toggleStudentFields();
</script>
@endpush
