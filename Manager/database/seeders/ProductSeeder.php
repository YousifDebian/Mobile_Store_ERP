<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

use Carbon\Carbon;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Read JSON file
        $jsonPath = database_path('data/products_data_large.json');
        $products = json_decode(file_get_contents($jsonPath), true);

        // Insert products
        foreach ($products as $product) {
            Product::create([
                'SKU' => $product['SKU'],
                'name' => $product['name'],
                'description' => $product['description'],
                'cost_price' => $product['cost_price'],
                'quantity' => $product['quantity'],
                'inventory_id' => $product['inventory_id'], // Inventory Manager ID (2)
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        $this->command->info('✅ Products seeded successfully!');
    }
}
