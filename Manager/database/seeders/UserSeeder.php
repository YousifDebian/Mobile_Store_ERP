<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Read JSON file
        $jsonPath = database_path('data/users_data_large.json');

        if (!file_exists($jsonPath)) {
            $this->command->error('❌ users_data.json not found!');
            return;
        }

        $users = json_decode(file_get_contents($jsonPath), true);

        // Insert users using Eloquent (better for authentication)
        foreach ($users as $userData) {
            $role = match($userData['role']) {
                'Sales-manager' => 'sales_manager',
                'inventory-manager' => 'inventory_manager',
                default => 'customer',
            };

            User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'phone' => $userData['phone'],
                'role' => $role,
                'email_verified_at' => $userData['email_verified_at'],
                'password' => Hash::make('password123'), // Same password for all
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        $this->command->info('✅ Users seeded successfully!');
        $this->command->info('📧 Login Email: ahmed.sales@ministore.com');
        $this->command->info('🔑 Password: password123');
    }
}
