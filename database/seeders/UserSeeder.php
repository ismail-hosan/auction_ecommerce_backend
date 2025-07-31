<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@admin.com',
            'password' => Hash::make('12345678'),
            'is_admin' => true,
        ]);
        // seller
        User::create([
            'name'              => 'Seller',
            'email'             => 'seller@seller.com',
            'password'          => Hash::make('12345678'),
            'country'           => 'country',
            'city'              => 'city',
            'state'              => 'New York',
            'zip_code'              => '07008',
            'address'           => '25D address',
            'phone'             => '01234567890',
            'email_verified_at' => now(),
        ]);

    }
}
