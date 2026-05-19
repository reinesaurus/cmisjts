<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('transactions')->delete();

        $customers = Customer::with('user')
            ->where('status', 'ACTIVE')
            ->orderBy('id')
            ->get();

        $admins = User::where('role', 'ADMIN')
            ->orderBy('id')
            ->get();

        $salesUsers = User::where('role', 'SALES')
            ->orderBy('id')
            ->get();

        if ($customers->isEmpty() || $admins->isEmpty() || $salesUsers->isEmpty()) {
            return;
        }

        $transactions = [
            ['invoice' => 'INV-JTS-0001', 'total' => 1250000, 'notes' => 'Pembelian sparepart pompa.', 'days' => 1],
            ['invoice' => 'INV-JTS-0002', 'total' => 2300000, 'notes' => 'Pembelian unit dan aksesoris.', 'days' => 2],
            ['invoice' => 'INV-JTS-0003', 'total' => 1750000, 'notes' => 'Service dan penggantian komponen.', 'days' => 3],
            ['invoice' => 'INV-JTS-0004', 'total' => 4200000, 'notes' => 'Pembelian pompa industri.', 'days' => 4],
            ['invoice' => 'INV-JTS-0005', 'total' => 980000, 'notes' => 'Pembelian aksesoris tambahan.', 'days' => 5],
            ['invoice' => 'INV-JTS-0006', 'total' => 3100000, 'notes' => 'Pembelian produk pompa pilihan.', 'days' => 6],
            ['invoice' => 'INV-JTS-0007', 'total' => 1500000, 'notes' => 'Transaksi pembelian rutin customer.', 'days' => 7],
            ['invoice' => 'INV-JTS-0008', 'total' => 2750000, 'notes' => 'Pembelian sparepart dan jasa teknisi.', 'days' => 8],
            ['invoice' => 'INV-JTS-0009', 'total' => 5100000, 'notes' => 'Pembelian unit pompa proyek.', 'days' => 9],
            ['invoice' => 'INV-JTS-0010', 'total' => 1890000, 'notes' => 'Pembelian komponen pendukung.', 'days' => 10],
            ['invoice' => 'INV-JTS-0011', 'total' => 3650000, 'notes' => 'Transaksi customer badan usaha.', 'days' => 11],
            ['invoice' => 'INV-JTS-0012', 'total' => 720000, 'notes' => 'Pembelian aksesoris ringan.', 'days' => 12],
        ];

        foreach ($transactions as $index => $item) {
            $customer = $customers[$index % $customers->count()];
            $admin = $admins[$index % $admins->count()];
            $sales = $salesUsers[$index % $salesUsers->count()];

            $totalPurchased = $item['total'];
            $pointsEarned = round($totalPurchased / 1000000, 2);

            $data = [
                'invoice_number' => $item['invoice'],
                'customer_id' => $customer->id,
                'handled_by' => $sales->id,
                'notes' => $item['notes'],
                'created_by' => $admin->id,
                'transaction_date' => now()->subDays($item['days']),
                'total_purchased' => $totalPurchased,
                'points_earned' => $pointsEarned,
                'status' => $index === 11 ? 'ARCHIVED' : 'VALID',
            ];

            if (Schema::hasColumn('transactions', 'created_at')) {
                $data['created_at'] = now();
            }

            if (Schema::hasColumn('transactions', 'updated_at')) {
                $data['updated_at'] = now();
            }

            DB::table('transactions')->updateOrInsert(
                ['invoice_number' => $item['invoice']],
                $data
            );
        }
    }
}
