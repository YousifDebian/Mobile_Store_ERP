<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Read JSON file
        $jsonPath = database_path('data/orders_data_large.json');
        $orders = json_decode(file_get_contents($jsonPath), true);

        // Insert orders
        foreach ($orders as $order) {
            Order::create([
                'order_status' => $order['order_status'],
                'total_price' => $order['total_price'],
                'total_amount' => $order['total_amount'],
                'order_date' => $order['order_date'],
                'user_id' => $order['user_id'], 
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        $this->command->info('✅ Orders seeded successfully!');
    }
}
