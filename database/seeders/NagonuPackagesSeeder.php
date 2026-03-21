<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NagonuPackagesSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('agent_product_profits')->truncate();
        DB::table('products')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $products = [

            // MTN EXPRESS — category_id: 8
            ['category_id' => 8, 'name' => '1GB',   'nagonu_service_name' => 'MTN EXPRESS', 'nagonu_network' => 'MTN', 'nagonu_offer_id' => 1,  'nagonu_price' => 4.6,   'price' => 5.5],
            ['category_id' => 8, 'name' => '2GB',   'nagonu_service_name' => 'MTN EXPRESS', 'nagonu_network' => 'MTN', 'nagonu_offer_id' => 2,  'nagonu_price' => 9.2,   'price' => 10.5],
            ['category_id' => 8, 'name' => '3GB',   'nagonu_service_name' => 'MTN EXPRESS', 'nagonu_network' => 'MTN', 'nagonu_offer_id' => 3,  'nagonu_price' => 13.5,  'price' => 15.0],
            ['category_id' => 8, 'name' => '4GB',   'nagonu_service_name' => 'MTN EXPRESS', 'nagonu_network' => 'MTN', 'nagonu_offer_id' => 4,  'nagonu_price' => 18.3,  'price' => 20.0],
            ['category_id' => 8, 'name' => '5GB',   'nagonu_service_name' => 'MTN EXPRESS', 'nagonu_network' => 'MTN', 'nagonu_offer_id' => 5,  'nagonu_price' => 23.0,  'price' => 25.0],
            ['category_id' => 8, 'name' => '6GB',   'nagonu_service_name' => 'MTN EXPRESS', 'nagonu_network' => 'MTN', 'nagonu_offer_id' => 6,  'nagonu_price' => 27.0,  'price' => 29.0],
            ['category_id' => 8, 'name' => '8GB',   'nagonu_service_name' => 'MTN EXPRESS', 'nagonu_network' => 'MTN', 'nagonu_offer_id' => 8,  'nagonu_price' => 36.8,  'price' => 39.0],
            ['category_id' => 8, 'name' => '10GB',  'nagonu_service_name' => 'MTN EXPRESS', 'nagonu_network' => 'MTN', 'nagonu_offer_id' => 10, 'nagonu_price' => 42.5,  'price' => 45.0],
            ['category_id' => 8, 'name' => '15GB',  'nagonu_service_name' => 'MTN EXPRESS', 'nagonu_network' => 'MTN', 'nagonu_offer_id' => 15, 'nagonu_price' => 62.0,  'price' => 65.0],
            ['category_id' => 8, 'name' => '20GB',  'nagonu_service_name' => 'MTN EXPRESS', 'nagonu_network' => 'MTN', 'nagonu_offer_id' => 20, 'nagonu_price' => 82.0,  'price' => 86.0],
            ['category_id' => 8, 'name' => '25GB',  'nagonu_service_name' => 'MTN EXPRESS', 'nagonu_network' => 'MTN', 'nagonu_offer_id' => 14, 'nagonu_price' => 100.0, 'price' => 105.0],
            ['category_id' => 8, 'name' => '30GB',  'nagonu_service_name' => 'MTN EXPRESS', 'nagonu_network' => 'MTN', 'nagonu_offer_id' => 15, 'nagonu_price' => 120.0, 'price' => 125.0],
            ['category_id' => 8, 'name' => '40GB',  'nagonu_service_name' => 'MTN EXPRESS', 'nagonu_network' => 'MTN', 'nagonu_offer_id' => 17, 'nagonu_price' => 160.0, 'price' => 165.0],
            ['category_id' => 8, 'name' => '50GB',  'nagonu_service_name' => 'MTN EXPRESS', 'nagonu_network' => 'MTN', 'nagonu_offer_id' => 19, 'nagonu_price' => 199.0, 'price' => 205.0],
            ['category_id' => 8, 'name' => '100GB', 'nagonu_service_name' => 'MTN EXPRESS', 'nagonu_network' => 'MTN', 'nagonu_offer_id' => 20, 'nagonu_price' => 390.0, 'price' => 399.0],

            // AT iSHare — category_id: 11
            ['category_id' => 11, 'name' => '1GB',   'nagonu_service_name' => 'AT - iSHare', 'nagonu_network' => 'AT - iSHare', 'nagonu_offer_id' => 24, 'nagonu_price' => 3.95,  'price' => 5.0],
            ['category_id' => 11, 'name' => '2GB',   'nagonu_service_name' => 'AT - iSHare', 'nagonu_network' => 'AT - iSHare', 'nagonu_offer_id' => 25, 'nagonu_price' => 7.89,  'price' => 9.0],
            ['category_id' => 11, 'name' => '3GB',   'nagonu_service_name' => 'AT - iSHare', 'nagonu_network' => 'AT - iSHare', 'nagonu_offer_id' => 26, 'nagonu_price' => 11.85, 'price' => 13.0],
            ['category_id' => 11, 'name' => '4GB',   'nagonu_service_name' => 'AT - iSHare', 'nagonu_network' => 'AT - iSHare', 'nagonu_offer_id' => 27, 'nagonu_price' => 15.8,  'price' => 17.0],
            ['category_id' => 11, 'name' => '5GB',   'nagonu_service_name' => 'AT - iSHare', 'nagonu_network' => 'AT - iSHare', 'nagonu_offer_id' => 28, 'nagonu_price' => 19.75, 'price' => 21.0],
            ['category_id' => 11, 'name' => '6GB',   'nagonu_service_name' => 'AT - iSHare', 'nagonu_network' => 'AT - iSHare', 'nagonu_offer_id' => 29, 'nagonu_price' => 23.7,  'price' => 25.0],
            ['category_id' => 11, 'name' => '7GB',   'nagonu_service_name' => 'AT - iSHare', 'nagonu_network' => 'AT - iSHare', 'nagonu_offer_id' => 30, 'nagonu_price' => 27.65, 'price' => 29.0],
            ['category_id' => 11, 'name' => '8GB',   'nagonu_service_name' => 'AT - iSHare', 'nagonu_network' => 'AT - iSHare', 'nagonu_offer_id' => 31, 'nagonu_price' => 31.6,  'price' => 33.0],
            ['category_id' => 11, 'name' => '9GB',   'nagonu_service_name' => 'AT - iSHare', 'nagonu_network' => 'AT - iSHare', 'nagonu_offer_id' => 32, 'nagonu_price' => 35.55, 'price' => 37.0],
            ['category_id' => 11, 'name' => '10GB',  'nagonu_service_name' => 'AT - iSHare', 'nagonu_network' => 'AT - iSHare', 'nagonu_offer_id' => 33, 'nagonu_price' => 39.5,  'price' => 41.0],
            ['category_id' => 11, 'name' => '12GB',  'nagonu_service_name' => 'AT - iSHare', 'nagonu_network' => 'AT - iSHare', 'nagonu_offer_id' => 34, 'nagonu_price' => 47.4,  'price' => 49.0],
            ['category_id' => 11, 'name' => '15GB',  'nagonu_service_name' => 'AT - iSHare', 'nagonu_network' => 'AT - iSHare', 'nagonu_offer_id' => 35, 'nagonu_price' => 59.25, 'price' => 61.0],
            ['category_id' => 11, 'name' => '20GB',  'nagonu_service_name' => 'AT - iSHare', 'nagonu_network' => 'AT - iSHare', 'nagonu_offer_id' => 37, 'nagonu_price' => 79.0,  'price' => 82.0],

            // AT BigTime — category_id: 11
            ['category_id' => 11, 'name' => '20GB BigTime', 'nagonu_service_name' => 'AT - BigTime', 'nagonu_network' => 'AT - BigTime', 'nagonu_offer_id' => 52, 'nagonu_price' => 61.5,  'price' => 64.0],
            ['category_id' => 11, 'name' => '30GB BigTime', 'nagonu_service_name' => 'AT - BigTime', 'nagonu_network' => 'AT - BigTime', 'nagonu_offer_id' => 53, 'nagonu_price' => 70.0,  'price' => 73.0],
            ['category_id' => 11, 'name' => '40GB BigTime', 'nagonu_service_name' => 'AT - BigTime', 'nagonu_network' => 'AT - BigTime', 'nagonu_offer_id' => 54, 'nagonu_price' => 85.0,  'price' => 88.0],
            ['category_id' => 11, 'name' => '50GB BigTime', 'nagonu_service_name' => 'AT - BigTime', 'nagonu_network' => 'AT - BigTime', 'nagonu_offer_id' => 58, 'nagonu_price' => 95.0,  'price' => 98.0],
            ['category_id' => 11, 'name' => '60GB BigTime', 'nagonu_service_name' => 'AT - BigTime', 'nagonu_network' => 'AT - BigTime', 'nagonu_offer_id' => 61, 'nagonu_price' => 130.0, 'price' => 134.0],
            ['category_id' => 11, 'name' => '70GB BigTime', 'nagonu_service_name' => 'AT - BigTime', 'nagonu_network' => 'AT - BigTime', 'nagonu_offer_id' => 24, 'nagonu_price' => 145.0, 'price' => 149.0],
            ['category_id' => 11, 'name' => '80GB BigTime', 'nagonu_service_name' => 'AT - BigTime', 'nagonu_network' => 'AT - BigTime', 'nagonu_offer_id' => 25, 'nagonu_price' => 155.0, 'price' => 159.0],
            ['category_id' => 11, 'name' => '100GB BigTime','nagonu_service_name' => 'AT - BigTime', 'nagonu_network' => 'AT - BigTime', 'nagonu_offer_id' => 26, 'nagonu_price' => 175.0, 'price' => 179.0],
            ['category_id' => 11, 'name' => '200GB BigTime','nagonu_service_name' => 'AT - BigTime', 'nagonu_network' => 'AT - BigTime', 'nagonu_offer_id' => 27, 'nagonu_price' => 330.0, 'price' => 335.0],
            ['category_id' => 11, 'name' => '250GB BigTime','nagonu_service_name' => 'AT - BigTime', 'nagonu_network' => 'AT - BigTime', 'nagonu_offer_id' => 28, 'nagonu_price' => 415.0, 'price' => 420.0],

            // TELECEL — category_id: 12
            ['category_id' => 12, 'name' => '5GB',   'nagonu_service_name' => 'TELECEL', 'nagonu_network' => 'TELECEL', 'nagonu_offer_id' => 23, 'nagonu_price' => 21.5,  'price' => 23.0],
            ['category_id' => 12, 'name' => '10GB',  'nagonu_service_name' => 'TELECEL', 'nagonu_network' => 'TELECEL', 'nagonu_offer_id' => 24, 'nagonu_price' => 39.5,  'price' => 41.0],
            ['category_id' => 12, 'name' => '15GB',  'nagonu_service_name' => 'TELECEL', 'nagonu_network' => 'TELECEL', 'nagonu_offer_id' => 25, 'nagonu_price' => 58.5,  'price' => 61.0],
            ['category_id' => 12, 'name' => '20GB',  'nagonu_service_name' => 'TELECEL', 'nagonu_network' => 'TELECEL', 'nagonu_offer_id' => 26, 'nagonu_price' => 78.5,  'price' => 81.0],
            ['category_id' => 12, 'name' => '30GB',  'nagonu_service_name' => 'TELECEL', 'nagonu_network' => 'TELECEL', 'nagonu_offer_id' => 27, 'nagonu_price' => 113.5, 'price' => 116.0],
            ['category_id' => 12, 'name' => '40GB',  'nagonu_service_name' => 'TELECEL', 'nagonu_network' => 'TELECEL', 'nagonu_offer_id' => 28, 'nagonu_price' => 150.5, 'price' => 154.0],
            ['category_id' => 12, 'name' => '50GB',  'nagonu_service_name' => 'TELECEL', 'nagonu_network' => 'TELECEL', 'nagonu_offer_id' => 29, 'nagonu_price' => 185.5, 'price' => 189.0],
            ['category_id' => 12, 'name' => '100GB', 'nagonu_service_name' => 'TELECEL', 'nagonu_network' => 'TELECEL', 'nagonu_offer_id' => 30, 'nagonu_price' => 365.0, 'price' => 370.0],

            // AFA TALKTIME — category_id: 13
            ['category_id' => 13, 'name' => '250 mins',  'nagonu_service_name' => 'AFA TALKTIME', 'nagonu_network' => 'AFA TALKTIME', 'nagonu_offer_id' => 1, 'nagonu_price' => 10.5, 'price' => 12.0],
            ['category_id' => 13, 'name' => '500 mins',  'nagonu_service_name' => 'AFA TALKTIME', 'nagonu_network' => 'AFA TALKTIME', 'nagonu_offer_id' => 2, 'nagonu_price' => 21.0, 'price' => 23.0],
            ['category_id' => 13, 'name' => '750 mins',  'nagonu_service_name' => 'AFA TALKTIME', 'nagonu_network' => 'AFA TALKTIME', 'nagonu_offer_id' => 3, 'nagonu_price' => 31.5, 'price' => 34.0],
            ['category_id' => 13, 'name' => '1000 mins', 'nagonu_service_name' => 'AFA TALKTIME', 'nagonu_network' => 'AFA TALKTIME', 'nagonu_offer_id' => 4, 'nagonu_price' => 42.0, 'price' => 45.0],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert([
                'category_id'         => $product['category_id'],
                'name'                => $product['name'],
                'slug'                => Str::slug($product['category_id'] . '-' . $product['name'] . '-' . uniqid()),
                'price'               => $product['price'],
                'nagonu_price'        => $product['nagonu_price'],
                'nagonu_service_name' => $product['nagonu_service_name'],
                'nagonu_network'      => $product['nagonu_network'],
                'nagonu_offer_id'     => $product['nagonu_offer_id'],
                'is_active'           => true,
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);
        }

        $this->command->info('✅ Nagonu packages seeded successfully!');
        $this->command->info('📦 MTN Express: 15 packages');
        $this->command->info('📦 AT iSHare: 13 packages');
        $this->command->info('📦 AT BigTime: 10 packages');
        $this->command->info('📦 Telecel: 8 packages');
        $this->command->info('📦 AFA Talktime: 4 packages');
    }
}
