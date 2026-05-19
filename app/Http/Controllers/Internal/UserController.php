<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function authorizeRoles(array $roles): void
    {
        if (!auth()->check() || !in_array(auth()->user()->role, $roles)) {
            abort(403, 'Akses ditolak.');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeRoles(['SPV']);

        $search = $request->get('search');
        $roles = $request->get('roles', []);
        $status = $request->get('status', 'ACTIVE');
        $nameSort = $request->get('name_sort');
        $dateSort = $request->get('date_sort', 'latest');
        $perPage = $request->get('per_page', 10);

        if (!is_array($roles)) {
            $roles = [];
        }

        $allowedRoles = ['SPV', 'ADMIN', 'SALES'];
        $allowedStatuses = ['ACTIVE', 'INACTIVE', 'ALL'];
        $allowedPerPage = [5, 10, 25, 50];

        if (!in_array($status, $allowedStatuses)) {
            $status = 'ACTIVE';
        }

        if (!in_array((int) $perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = User::whereIn('role', $allowedRoles);

        if ($status !== 'ALL') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('role', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%');
            });
        }

        if (!empty($roles)) {
            $filteredRoles = array_intersect($roles, $allowedRoles);

            if (!empty($filteredRoles)) {
                $query->whereIn('role', $filteredRoles);
            }
        }

        if ($nameSort === 'asc') {
            $query->orderBy('name', 'asc');
        } elseif ($nameSort === 'desc') {
            $query->orderBy('name', 'desc');
        } else {
            if ($dateSort === 'oldest') {
                $query->oldest();
            } else {
                $query->latest();
            }
        }

        $users = $query->paginate((int) $perPage)->withQueryString();

        return view('internal.users.index', compact(
            'users',
            'search',
            'roles',
            'status',
            'nameSort',
            'dateSort',
            'perPage'
        ));
    }

    public function create()
    {
        $this->authorizeRoles(['SPV']);

        $roles = ['SPV', 'ADMIN', 'SALES'];

        return view('internal.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $this->authorizeRoles(['SPV']);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', Rule::in(['SPV', 'ADMIN', 'SALES'])],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => 'ACTIVE',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'User internal berhasil dibuat.',
                'data' => $user,
            ], 201);
        }

        return redirect()
            ->route('internal.users.index')
            ->with('success', 'User internal berhasil ditambahkan.');
    }

    public function show(Request $request, $id)
    {
        $this->authorizeRoles(['SPV']);

        $user = User::whereIn('role', ['SPV', 'ADMIN', 'SALES'])
            ->findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Detail user internal berhasil diambil.',
                'data' => $user,
            ]);
        }

        return view('internal.users.show', compact('user'));
    }

    public function edit($id)
    {
        $this->authorizeRoles(['SPV']);

        $user = User::whereIn('role', ['SPV', 'ADMIN', 'SALES'])
            ->findOrFail($id);

        $roles = ['SPV', 'ADMIN', 'SALES'];

        return view('internal.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $this->authorizeRoles(['SPV']);

        $user = User::whereIn('role', ['SPV', 'ADMIN', 'SALES'])
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['SPV', 'ADMIN', 'SALES'])],
            'status' => ['required', Rule::in(['ACTIVE', 'INACTIVE'])],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('internal.users.index')
            ->with('success', 'User internal berhasil diperbarui.');
    }

    public function changePassword($id)
    {
        $this->authorizeRoles(['SPV']);

        $user = User::whereIn('role', ['SPV', 'ADMIN', 'SALES'])
            ->findOrFail($id);

        return view('internal.users.change-password', compact('user'));
    }

    public function updatePassword(Request $request, $id)
    {
        $this->authorizeRoles(['SPV']);

        $user = User::whereIn('role', ['SPV', 'ADMIN', 'SALES'])
            ->findOrFail($id);

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('internal.users.show', $user->id)
            ->with('success', 'Password user berhasil diperbarui.');
    }

    public function archive(Request $request, $id)
    {
        $this->authorizeRoles(['SPV']);

        $user = User::whereIn('role', ['SPV', 'ADMIN', 'SALES'])
            ->findOrFail($id);

        if (auth()->id() === $user->id) {
            return redirect()
                ->route('internal.users.index')
                ->with('error', 'User yang sedang login tidak dapat diarsipkan.');
        }

        $user->update([
            'status' => 'INACTIVE',
        ]);

        return redirect()
            ->route('internal.users.index')
            ->with('success', 'User internal berhasil diarsipkan.');
    }

    public function restore(Request $request, $id)
    {
        $this->authorizeRoles(['SPV']);

        $user = User::whereIn('role', ['SPV', 'ADMIN', 'SALES'])
            ->findOrFail($id);

        $user->update([
            'status' => 'ACTIVE',
        ]);

        return redirect()
            ->route('internal.users.index')
            ->with('success', 'User internal berhasil diaktifkan kembali.');
    }
}
