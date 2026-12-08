<?php

namespace App\Http\Controllers\Admin;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index');
    }

    public function data(Request $request)
    {
        $users = User::with('role')
            ->select('users.*');

        return DataTables::eloquent($users)
            ->addIndexColumn()

            ->addColumn('role_name', function ($user) {
                return $user->role?->name ?? '-';
            })

            ->filterColumn('role_name', function ($query, $keyword) {
                $query->whereHas('role', function ($roleQuery) use ($keyword) {
                    $roleQuery->where('name', 'like', "%{$keyword}%");
                });
            })

            ->filter(function ($query) use ($request) {
                if ($request->filled('role')) {
                    $query->whereHas('role', function ($roleQuery) use ($request) {
                        $roleQuery->where('name', $request->role);
                    });
                }

                if ($request->filled('status')) {
                    $query->where('status', $request->status);
                }
            })

            ->editColumn('status', function ($user) {
                if ($user->status === 'active') {
                    return '<span class="status-active">Aktif</span>';
                }

                return '<span class="status-inactive">Tidak Aktif</span>';
            })

            ->addColumn('action', function ($user) {
    $detailUrl = route('admin.users.show', $user->id);
    $editUrl = route('admin.users.edit', $user->id);
    $deleteUrl = route('admin.users.destroy', $user->id);

    return '
    <div style="display:flex; gap:8px; align-items:center; white-space:nowrap;">
        <a href="' . $detailUrl . '" style="
            display:inline-block;
            padding:7px 12px;
            background:#e8f5f2;
            color:#087f70;
            border-radius:6px;
            text-decoration:none;
            font-size:12px;
            font-weight:600;
        ">Detail</a>

        <a href="' . $editUrl . '" style="
            display:inline-block;
            padding:7px 12px;
            background:#eaf2ff;
            color:#2563eb;
            border-radius:6px;
            text-decoration:none;
            font-size:12px;
            font-weight:600;
        ">Edit</a>

        <form action="' . $deleteUrl . '" method="POST"
            style="display:inline-block; margin:0;"
            onsubmit="return confirm(\'Yakin ingin menghapus pengguna ini?\')">
            ' . csrf_field() . '
            ' . method_field('DELETE') . '
            <button type="submit" style="
                padding:7px 12px;
                background:#fff0f0;
                color:#dc2626;
                border:none;
                border-radius:6px;
                font-size:12px;
                font-weight:600;
                cursor:pointer;
            ">Hapus</button>
        </form>
    </div>
';
})

            ->rawColumns(['status', 'action'])
            ->toJson();
    }

    public function create()
{
    $roles = Role::orderBy('name')->get();

    return view('admin.users.create', compact('roles'));
}

public function store(Request $request)
{
    $validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|max:255|unique:users,email',
    'password' => 'required|string|min:8',
    'role_id' => 'required|exists:roles,id',
    'nis' => 'nullable|string|max:50|unique:users,nis',
    'class_name' => 'nullable|string|max:100',
    'bio' => 'nullable|string',
]);

    $role = Role::findOrFail($validated['role_id']);

    if ($role->name === 'Siswa') {
        $request->validate([
            'nis' => 'required|string|max:50',
            'class_name' => 'required|string|max:100',
        ]);
    }

    User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role_id' => $validated['role_id'],
        'nis' => $validated['nis'] ?? null,
        'class_name' => $validated['class_name'] ?? null,
        'bio' => $validated['bio'] ?? null,
        'status' => 'active',
    ]);

    return redirect()
        ->route('admin.users.index')
        ->with('success', 'Pengguna berhasil ditambahkan.');
}

public function show($id)
{
    $user = User::with('role')->findOrFail($id);

    return view('admin.users.show', compact('user'));
}

public function edit($id)
{
    $user = User::findOrFail($id);
    $roles = Role::orderBy('name')->get();

    return view('admin.users.edit', compact('user', 'roles'));
}

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($user->id),
        ],
        'password' => 'nullable|string|min:8|confirmed',
        'role_id' => 'required|exists:roles,id',
        'nis' => [
            'nullable',
            'string',
            'max:50',
            Rule::unique('users', 'nis')->ignore($user->id),
        ],
        'class_name' => 'nullable|string|max:100',
        'bio' => 'nullable|string',
        'status' => 'required|in:active,inactive',
    ]);

    $role = Role::findOrFail($validated['role_id']);

    if ($role->name === 'Siswa') {
        $request->validate([
            'nis' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'nis')->ignore($user->id),
            ],
            'class_name' => 'required|string|max:100',
        ]);
    } else {
        $validated['nis'] = null;
        $validated['class_name'] = null;
    }

    $user->name = $validated['name'];
    $user->email = $validated['email'];
    $user->role_id = $validated['role_id'];
    $user->nis = $validated['nis'] ?? null;
    $user->class_name = $validated['class_name'] ?? null;
    $user->bio = $validated['bio'] ?? null;
    $user->status = $validated['status'];

    if (!empty($validated['password'])) {
        $user->password = Hash::make($validated['password']);
    }

    $user->save();

    return redirect()
        ->route('admin.users.index')
        ->with('success', 'Data pengguna berhasil diperbarui.');
}

public function destroy($id)
{
    $user = User::findOrFail($id);

    if ($user->id === auth::id()) {
        return redirect()
            ->route('admin.users.index')
            ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
    }

    $user->delete();

    return redirect()
        ->route('admin.users.index')
        ->with('success', 'Pengguna berhasil dihapus.');
}
}
