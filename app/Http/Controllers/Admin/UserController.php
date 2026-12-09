<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index');
    }

    public function data(Request $request): JsonResponse
    {
        $users = User::with('role')->select('users.*');

        return DataTables::eloquent($users)
            ->addIndexColumn()
            ->addColumn('role_name', fn (User $user): string => $user->role?->name ?? '-')
            ->filterColumn('role_name', function ($query, string $keyword): void {
                $query->whereHas('role', function ($roleQuery) use ($keyword): void {
                    $roleQuery->where('name', 'like', "%{$keyword}%");
                });
            })
            ->filter(function ($query) use ($request): void {
                if ($request->filled('role')) {
                    $query->whereHas('role', function ($roleQuery) use ($request): void {
                        $roleQuery->where('name', $request->role);
                    });
                }

                if ($request->filled('status')) {
                    $query->where('status', $request->status);
                }
            })
            ->editColumn('status', function (User $user): string {
                return $user->status === 'active'
                    ? '<span class="status-active">Aktif</span>'
                    : '<span class="status-inactive">Tidak Aktif</span>';
            })
            ->addColumn('action', function (User $user): string {
                return view('admin.partials.datatable-actions', [
                    'showUrl' => route('admin.users.show', $user->id),
                    'editUrl' => route('admin.users.edit', $user->id),
                    'deleteUrl' => route('admin.users.destroy', $user->id),
                    'confirmMessage' => 'Yakin ingin menghapus pengguna ini?',
                ])->render();
            })
            ->rawColumns(['status', 'action'])
            ->toJson();
    }

    public function create(): View
    {
        $roles = Role::orderBy('name')->get();

        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUser($request);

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

    public function show(int|string $id): View
    {
        $user = User::with('role')->findOrFail($id);

        return view('admin.users.show', compact('user'));
    }

    public function edit(int|string $id): View
    {
        $user = User::findOrFail($id);
        $roles = Role::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, int|string $id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $validated = $this->validateUser($request, $user);

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'nis' => $validated['nis'] ?? null,
            'class_name' => $validated['class_name'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'status' => $validated['status'],
        ]);

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(int|string $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateUser(Request $request, ?User $user = null): array
    {
        $role = Role::find($request->input('role_id'));
        $isStudent = $role?->name === 'Siswa';

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'password' => $user
                ? ['nullable', 'string', 'min:8', 'confirmed']
                : ['required', 'string', 'min:8'],
            'role_id' => ['required', 'exists:roles,id'],
            'nis' => [
                $isStudent ? 'required' : 'nullable',
                'string',
                'max:50',
                Rule::unique('users', 'nis')->ignore($user?->id),
            ],
            'class_name' => [$isStudent ? 'required' : 'nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string'],
        ];

        if ($user) {
            $rules['status'] = ['required', 'in:active,inactive'];
        }

        $validated = $request->validate($rules);

        if (! $isStudent) {
            $validated['nis'] = null;
            $validated['class_name'] = null;
        }

        return $validated;
    }
}
