<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\MembershipTier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    private function authorizeRoles(array $roles): void
    {
        if (!auth()->check() || !in_array(auth()->user()->role, $roles)) {
            abort(403, 'Akses ditolak.');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeRoles(['SPV', 'ADMIN', 'SALES']);

        $search = $request->get('search');
        $categories = $request->get('categories', []);
        $status = $request->get('status', 'ACTIVE');
        $nameSort = $request->get('name_sort');
        $dateSort = $request->get('date_sort', 'latest');
        $perPage = $request->get('per_page', 10);

        if (!is_array($categories)) {
            $categories = [];
        }

        $allowedCategories = ['INDIVIDU', 'BADAN_USAHA'];
        $allowedStatuses = ['ACTIVE', 'INACTIVE', 'ALL'];
        $allowedPerPage = [5, 10, 25, 50];

        if (!in_array($status, $allowedStatuses)) {
            $status = 'ACTIVE';
        }

        if (!in_array((int) $perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = Customer::with(['user', 'membershipTier']);

        if ($status !== 'ALL') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('phone_number', 'like', '%' . $search . '%')
                    ->orWhere('category', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('membershipTier', function ($tierQuery) use ($search) {
                        $tierQuery->where('tier_name', 'like', '%' . $search . '%');
                    });
            });
        }

        if (!empty($categories)) {
            $filteredCategories = array_intersect($categories, $allowedCategories);

            if (!empty($filteredCategories)) {
                $query->whereIn('category', $filteredCategories);
            }
        }

        if ($nameSort === 'asc') {
            $query->join('users', 'customers.user_id', '=', 'users.id')
                ->select('customers.*')
                ->orderBy('users.name', 'asc');
        } elseif ($nameSort === 'desc') {
            $query->join('users', 'customers.user_id', '=', 'users.id')
                ->select('customers.*')
                ->orderBy('users.name', 'desc');
        } else {
            if ($dateSort === 'oldest') {
                $query->oldest('customers.created_at');
            } else {
                $query->latest('customers.created_at');
            }
        }

        $customers = $query->paginate((int) $perPage)->withQueryString();

        return view('internal.customers.index', compact(
            'customers',
            'search',
            'categories',
            'status',
            'nameSort',
            'dateSort',
            'perPage'
        ));
    }

    public function create()
    {
        $this->authorizeRoles(['ADMIN']);

        $membershipTiers = MembershipTier::orderBy('tier_rank')->get();

        return view('internal.customers.create', compact('membershipTiers'));
    }

    public function store(Request $request)
    {
        $this->authorizeRoles(['ADMIN']);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'category' => ['required', Rule::in(['INDIVIDU', 'BADAN_USAHA'])],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'membership_tier_id' => ['nullable', 'exists:membership_tiers,id'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'CUSTOMER',
            'status' => 'ACTIVE',
        ]);

        Customer::create([
            'user_id' => $user->id,
            'category' => $validated['category'],
            'phone_number' => $validated['phone_number'] ?? null,
            'address' => $validated['address'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'membership_tier_id' => $validated['membership_tier_id'] ?? null,
            'points_balance' => 0,
            'status' => 'ACTIVE',
        ]);

        return redirect()
            ->route('internal.customers.index')
            ->with('success', 'Customer berhasil ditambahkan.');
    }

    public function show($id)
    {
        $this->authorizeRoles(['SPV', 'ADMIN', 'SALES']);

        $customer = Customer::with(['user', 'membershipTier', 'transactions'])
            ->findOrFail($id);

        return view('internal.customers.show', compact('customer'));
    }

    public function edit($id)
    {
        $this->authorizeRoles(['ADMIN']);

        $customer = Customer::with(['user', 'membershipTier'])
            ->findOrFail($id);

        $membershipTiers = MembershipTier::orderBy('tier_rank')->get();

        return view('internal.customers.edit', compact('customer', 'membershipTiers'));
    }

    public function update(Request $request, $id)
    {
        $this->authorizeRoles(['ADMIN']);

        $customer = Customer::with('user')->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($customer->user_id),
            ],
            'category' => ['required', Rule::in(['INDIVIDU', 'BADAN_USAHA'])],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'membership_tier_id' => ['nullable', 'exists:membership_tiers,id'],
            'status' => ['required', Rule::in(['ACTIVE', 'INACTIVE'])],
        ]);

        $customer->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'status' => $validated['status'],
        ]);

        $customer->update([
            'category' => $validated['category'],
            'phone_number' => $validated['phone_number'] ?? null,
            'address' => $validated['address'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'membership_tier_id' => $validated['membership_tier_id'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('internal.customers.show', $customer->id)
            ->with('success', 'Data customer berhasil diperbarui.');
    }

    public function archive($id)
    {
        $this->authorizeRoles(['ADMIN']);

        $customer = Customer::with('user')->findOrFail($id);

        $customer->update([
            'status' => 'INACTIVE',
        ]);

        if ($customer->user) {
            $customer->user->update([
                'status' => 'INACTIVE',
            ]);
        }

        return redirect()
            ->route('internal.customers.index')
            ->with('success', 'Customer berhasil diarsipkan.');
    }

    public function restore($id)
    {
        $this->authorizeRoles(['ADMIN']);

        $customer = Customer::with('user')->findOrFail($id);

        $customer->update([
            'status' => 'ACTIVE',
        ]);

        if ($customer->user) {
            $customer->user->update([
                'status' => 'ACTIVE',
            ]);
        }

        return redirect()
            ->route('internal.customers.index')
            ->with('success', 'Customer berhasil diaktifkan kembali.');
    }
}
