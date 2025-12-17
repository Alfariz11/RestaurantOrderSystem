<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Enums\UserRole;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call(ProductSeeder::class);
        
        User::create([
            'name' => 'Owner Resto',
            'email' => 'admin@resto.com',
            'password' => Hash::make('password'),
            'role' => UserRole::ADMIN,
        ]);

        // 2. Akun Waiter (Staff)
        User::create([
            'name' => 'Budi Waiter',
            'email' => 'waiter@resto.com',
            'password' => Hash::make('password'),
            'role' => UserRole::WAITER,
        ]);
    }
}
