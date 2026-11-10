<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        User::where('role', 'buyer')->each(function (User $buyer) {
            if ($buyer->addresses()->exists()) {
                return;
            }

            Address::create([
                'user_id' => $buyer->id,
                'recipient' => $buyer->name,
                'phone' => $buyer->phone ?: '081234567890',
                'province' => 'Aceh',
                'city' => 'Pidie',
                'district' => 'Sigli',
                'address' => 'Jalan contoh, Sigli',
                'postal_code' => '24112',
                'is_default' => true,
            ]);
        });
    }
}
