<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $tiers = DB::table('membership_tiers')
            ->orderBy('tier_rank')
            ->get()
            ->keyBy('tier_name');

        if ($tiers->isEmpty()) {
            return;
        }

        $defaultTierId = $tiers['Bronze']->id ?? $tiers->first()->id;

        $customers = [
            [
                'name' => 'Customer',
                'email' => 'cust@mail.com',
                'address' => 'Jl. XYZBCA',
                'phone_number' => '081234567891',
                'category' => 'INDIVIDU',
                'tier_name' => 'Bronze',
                'points_balance' => 100,
            ],

            [
                'name' => 'Veronica',
                'email' => 'veronica@mail.com',
                'address' => 'Jl. Melati Raya No. 12, Jakarta',
                'phone_number' => '081234567801',
                'category' => 'INDIVIDU',
                'tier_name' => 'Bronze',
                'points_balance' => 80,
            ],
            [
                'name' => 'Royce',
                'email' => 'royce@mail.com',
                'address' => 'Jl. Anggrek Indah No. 21, Tangerang',
                'phone_number' => '081234567802',
                'category' => 'INDIVIDU',
                'tier_name' => 'Silver',
                'points_balance' => 120,
            ],
            [
                'name' => 'Anjelica',
                'email' => 'anjelica@mail.com',
                'address' => 'Jl. Mawar Putih No. 9, Bekasi',
                'phone_number' => '081234567803',
                'category' => 'INDIVIDU',
                'tier_name' => 'Gold',
                'points_balance' => 150,
            ],
            [
                'name' => 'Clara',
                'email' => 'clara@mail.com',
                'address' => 'Jl. Kenanga Baru No. 7, Depok',
                'phone_number' => '081234567804',
                'category' => 'INDIVIDU',
                'tier_name' => 'Bronze',
                'points_balance' => 90,
            ],
            [
                'name' => 'Michael',
                'email' => 'michael@mail.com',
                'address' => 'Jl. Puri Kencana No. 18, Jakarta',
                'phone_number' => '081234567805',
                'category' => 'INDIVIDU',
                'tier_name' => 'Platinum',
                'points_balance' => 210,
            ],
            [
                'name' => 'Nathania',
                'email' => 'nathania@mail.com',
                'address' => 'Jl. Cempaka Raya No. 3, Bogor',
                'phone_number' => '081234567806',
                'category' => 'INDIVIDU',
                'tier_name' => 'Diamond',
                'points_balance' => 260,
            ],

            [
                'name' => 'PT Sumber Makmur Abadi',
                'email' => 'admin@sumbermakmurabadi.com',
                'address' => 'Jl. Industri Raya Blok A No. 10, Jakarta',
                'phone_number' => '0215551001',
                'category' => 'BADAN_USAHA',
                'tier_name' => 'Silver',
                'points_balance' => 130,
            ],
            [
                'name' => 'CV Berkat Teknik Mandiri',
                'email' => 'admin@berkatteknikmandiri.com',
                'address' => 'Jl. Niaga Selatan No. 15, Tangerang',
                'phone_number' => '0215551002',
                'category' => 'BADAN_USAHA',
                'tier_name' => 'Gold',
                'points_balance' => 180,
            ],
            [
                'name' => 'PT Cahaya Pompa Nusantara',
                'email' => 'admin@cahayapompanusantara.com',
                'address' => 'Jl. Raya Serpong No. 88, Tangerang Selatan',
                'phone_number' => '0215551003',
                'category' => 'BADAN_USAHA',
                'tier_name' => 'Platinum',
                'points_balance' => 230,
            ],
            [
                'name' => 'CV Tirta Jaya Perkasa',
                'email' => 'admin@tirtajayaperkasa.com',
                'address' => 'Jl. Pembangunan No. 19, Bekasi',
                'phone_number' => '0215551004',
                'category' => 'BADAN_USAHA',
                'tier_name' => 'Bronze',
                'points_balance' => 100,
            ],
            [
                'name' => 'PT Mega Distribusi Sentosa',
                'email' => 'admin@megadistribusisentosa.com',
                'address' => 'Jl. Kapuk Raya No. 33, Jakarta Utara',
                'phone_number' => '0215551005',
                'category' => 'BADAN_USAHA',
                'tier_name' => 'Diamond',
                'points_balance' => 300,
            ],
            [
                'name' => 'CV Prima Solusi Teknik',
                'email' => 'admin@primasolusiteknik.com',
                'address' => 'Jl. Veteran No. 41, Depok',
                'phone_number' => '0215551006',
                'category' => 'BADAN_USAHA',
                'tier_name' => 'Diamond VIP',
                'points_balance' => 350,
            ],
        ];

        foreach ($customers as $customer) {
            $user = User::updateOrCreate(
                ['email' => $customer['email']],
                [
                    'name' => $customer['name'],
                    'password' => Hash::make('321321'),
                    'role' => 'CUSTOMER',
                    'status' => 'ACTIVE',
                ]
            );

            $tierId = $tiers[$customer['tier_name']]->id ?? $defaultTierId;

            DB::table('customers')->updateOrInsert(
                ['user_id' => $user->id],
                [
                    'address' => $customer['address'],
                    'phone_number' => $customer['phone_number'],
                    'category' => $customer['category'],
                    'status' => 'ACTIVE',
                    'membership_tier_id' => $tierId,
                    'points_balance' => $customer['points_balance'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
