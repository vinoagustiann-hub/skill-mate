
@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('page-heading', 'Edit Pengguna')

@section('content')

    <div style="margin-bottom:25px;">
        <h2 style="font-size:22px; margin-bottom:8px;">
            Edit Pengguna
        </h2>
        <p style="font-size:14px; color:#849191;">
            Perbarui informasi akun pengguna SkillMate.
        </p>
    </div>

    <div style="
        background:white;
        padding:25px;
        border:1px solid #e5eaea;
        border-radius:10px;
        max-width:850px;
    ">

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom:20px;">
                <label>Nama Lengkap</label>
                <input type="text" name="name"
                    value="{{ old('name', $user->name) }}" required
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;">
                @error('name')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom:20px;">
                <label>Email</label>
                <input type="email" name="email"
                    value="{{ old('email', $user->email) }}" required
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;">
                @error('email')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom:20px;">
                <label>Password Baru (Opsional)</label>
                <input type="password" name="password"
                    placeholder="Kosongkan jika tidak ingin mengganti password"
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;">
                @error('password')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom:20px;">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation"
                    placeholder="Ulangi password baru"
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;">
            </div>

            <div style="margin-bottom:20px;">
                <label>Role Pengguna</label>
                <select name="role_id" id="role_id" required
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;">
                    <option value="">Pilih Role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}"
                            data-role="{{ $role->name }}"
                            {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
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
                    <input type="text" name="nis"
                        value="{{ old('nis', $user->nis) }}"
                        style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;">
                    @error('nis')
                        <small style="color:red;">{{ $message }}</small>
                    @enderror
                </div>

                <div style="margin-bottom:20px;">
                    <label>Kelas</label>
                    <input type="text" name="class_name"
                        value="{{ old('class_name', $user->class_name) }}"
                        style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;">
                    @error('class_name')
                        <small style="color:red;">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div style="margin-bottom:20px;">
                <label>Status</label>
                <select name="status" required
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;">
                    <option value="active"
                        {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="inactive"
                        {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>
                @error('status')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom:25px;">
                <label>Bio (Opsional)</label>
                <textarea name="bio" rows="3"
                    style="width:100%; padding:12px; border:1px solid #e0e7e7; border-radius:7px; margin-top:8px;">{{ old('bio', $user->bio) }}</textarea>
                @error('bio')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="display:flex; gap:10px;">
                <a href="{{ route('admin.users.index') }}"
                    style="padding:11px 18px; border:1px solid #dce4e4; border-radius:7px; text-decoration:none; color:#657373; font-size:13px;">
                    Batal
                </a>

                <button type="submit"
                    style="background:#087f70; color:white; border:none; padding:11px 18px; border-radius:7px; cursor:pointer; font-size:13px;">
                    Simpan Perubahan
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
