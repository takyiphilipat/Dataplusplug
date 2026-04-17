<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('settings')->upsert([
            [
                'key'   => 'afa_price',
                'value' => '17.00',
                'label' => 'AFA Registration Price (GHS)',
            ],
        ], ['key'], ['value', 'label']);
    }
}
