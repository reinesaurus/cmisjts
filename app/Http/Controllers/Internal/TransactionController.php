<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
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
        $status = $request->get('status', 'VALID');
        $dateSort = $request->get('date_sort', 'latest');
        $perPage = $request->get('per_page', 10);

        $allowedStatuses = ['VALID', 'ARCHIVED', 'ALL'];
        $allowedPerPage = [5, 10, 25, 50];

        if (!in_array($status, $allowedStatuses)) {
            $status = 'VALID';
        }

        if (!in_array((int) $perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $query = Transaction::with(['customer.user', 'creator', 'handler']);

        if ($status !== 'ALL') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', '%' . $search . '%')
                    ->orWhere('notes', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%')
                    ->orWhereHas('customer.user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('creator', function ($creatorQuery) use ($search) {
                        $creatorQuery->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('handler', function ($handlerQuery) use ($search) {
                        $handlerQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($dateSort === 'oldest') {
            $query->oldest('transaction_date');
        } else {
            $query->latest('transaction_date');
        }

        $transactions = $query->paginate((int) $perPage)->withQueryString();

        return view('internal.transactions.index', compact(
            'transactions',
            'search',
            'status',
            'dateSort',
            'perPage'
        ));
    }

    public function create()
    {
        $this->authorizeRoles(['ADMIN']);

        $customers = Customer::with(['user', 'membershipTier'])
            ->whereHas('user', function ($query) {
                $query->where('role', 'CUSTOMER');
            })
            ->where(function ($query) {
                $query->where('status', 'ACTIVE')
                    ->orWhereNull('status');
            })
            ->get();

        $internalUsers = User::where('role', 'SALES')
            ->where(function ($query) {
                $query->where('status', 'ACTIVE')
                    ->orWhereNull('status');
            })
            ->get();

        $nextTransactionId = (Transaction::max('id') ?? 0) + 1;

        return view('internal.transactions.create', compact(
            'customers',
            'internalUsers',
            'nextTransactionId'
        ));
    }

    public function store(Request $request)
    {
        $this->authorizeRoles(['ADMIN']);

        $validated = $request->validate([
            'invoice_number' => ['required', 'string', 'max:100', 'unique:transactions,invoice_number'],
            'customer_id' => ['required', 'exists:customers,id'],
            'handled_by' => ['nullable', 'exists:users,id'],
            'notes' => ['nullable', 'string'],
            'transaction_date' => ['required', 'date'],
            'total_purchased' => ['required', 'numeric', 'min:0'],
            'points_earned' => ['nullable', 'numeric', 'min:0'],
        ]);

        $pointRate = 1000000;
        $pointsEarned = round($validated['total_purchased'] / $pointRate, 2);

        Transaction::create([
            'invoice_number' => $validated['invoice_number'],
            'customer_id' => $validated['customer_id'],
            'handled_by' => $validated['handled_by'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'created_by' => auth()->id(),
            'transaction_date' => $validated['transaction_date'],
            'total_purchased' => $validated['total_purchased'],
            'points_earned' => $pointsEarned,
            'status' => 'VALID',
        ]);

        return redirect()
            ->route('internal.transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function show($id)
    {
        $this->authorizeRoles(['SPV', 'ADMIN', 'SALES']);

        $transaction = Transaction::with(['customer.user', 'creator', 'handler'])
            ->findOrFail($id);

        return view('internal.transactions.show', compact('transaction'));
    }

    public function archive($id)
    {
        $this->authorizeRoles(['ADMIN']);

        $transaction = Transaction::findOrFail($id);

        $transaction->update([
            'status' => 'ARCHIVED',
        ]);

        return redirect()
            ->route('internal.transactions.index')
            ->with('success', 'Transaksi berhasil diarsipkan.');
    }

    public function restore($id)
    {
        $this->authorizeRoles(['ADMIN']);

        $transaction = Transaction::findOrFail($id);

        $transaction->update([
            'status' => 'VALID',
        ]);

        return redirect()
            ->route('internal.transactions.index')
            ->with('success', 'Transaksi berhasil diaktifkan kembali.');
    }
}
