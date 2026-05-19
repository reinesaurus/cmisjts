<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\MembershipTier;
use App\Models\Transaction;
use Illuminate\Validation\Rule;

class CustomerProfileController extends Controller
{
    private function authorizeCustomer(): void
    {
        if (!auth()->check() || auth()->user()->role !== 'CUSTOMER') {
            abort(403, 'Akses ditolak.');
        }
    }

    private function currentCustomer()
    {
        $customer = auth()->user()->customer;

        if (!$customer) {
            abort(403, 'Data customer tidak ditemukan.');
        }

        return $customer;
    }

    public function show()
    {
        $this->authorizeCustomer();

        $user = auth()->user();

        $customer = $this->currentCustomer()->load(['membershipTier']);

        $currentTier = $customer->membershipTier;

        $totalValidPurchase = Transaction::where('customer_id', $customer->id)
            ->where('status', 'VALID')
            ->sum('total_purchased');

        $nextTier = null;

        if ($currentTier) {
            $nextTier = MembershipTier::where('tier_rank', '>', $currentTier->tier_rank)
                ->orderBy('tier_rank', 'asc')
                ->first();
        }

        $nextTierTarget = $nextTier?->minimum_annual_purchase ?? null;

        $remainingPurchase = $nextTierTarget !== null
            ? max($nextTierTarget - $totalValidPurchase, 0)
            : null;

        $membershipProgress = 100;

        if ($nextTierTarget && $nextTierTarget > 0) {
            $membershipProgress = min(($totalValidPurchase / $nextTierTarget) * 100, 100);
        }

        return view('customer.profile.show', compact(
            'user',
            'customer',
            'currentTier',
            'nextTier',
            'totalValidPurchase',
            'remainingPurchase',
            'membershipProgress'
        ));
    }

    public function edit()
    {
        $this->authorizeCustomer();

        $user = auth()->user();

        $customer = $this->currentCustomer()->load(['membershipTier']);

        return view('customer.profile.edit', compact(
            'user',
            'customer'
        ));
    }

    public function update(Request $request)
    {
        $this->authorizeCustomer();

        $user = auth()->user();

        $customer = $this->currentCustomer();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone_number' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'current_password' => ['nullable', 'required_with:new_password', 'current_password'],
            'new_password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'phone_number.required' => 'No. telepon wajib diisi.',
            'address.required' => 'Alamat wajib diisi.',
            'current_password.required_with' => 'Password saat ini wajib diisi untuk mengganti password.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'new_password.min' => 'Password baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => !empty($validated['new_password'])
                ? Hash::make($validated['new_password'])
                : $user->password,
        ]);

        $customer->update([
            'phone_number' => $validated['phone_number'],
            'address' => $validated['address'],
        ]);

        return redirect()
            ->route('customer.profile.show')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function logout(Request $request)
    {
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
