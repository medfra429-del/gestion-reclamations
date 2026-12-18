
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@demo.com'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
                'phone' => '0600000000',
                'address' => 'Taourirt',
            ]
        );
    }
}
