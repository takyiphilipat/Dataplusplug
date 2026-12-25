<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */


    public function up(): void
{
    Schema::create('feature_items', function (Blueprint $table) {
        $table->id();
        $table->string('icon');
        $table->string('title');
        $table->string('text');
        $table->unsignedInteger('sort_order')->default(0);
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });

    // Seed your four existing items so the bar doesn't go empty
    DB::table('feature_items')->insert([
        ['icon' => 'fas fa-truck-fast',       'title' => 'Fast Delivery',       'text' => 'Faster data delivery for all networks.', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
        ['icon' => 'fas fa-credit-card',      'title' => 'Secured Payment',     'text' => '100% secured payment.',                  'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
        ['icon' => 'fas fa-headset',          'title' => 'Customer Support',    'text' => '24/7 Customer support.',                 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
        ['icon' => 'fas fa-money-bill-wave',  'title' => 'Affordable Packages', 'text' => 'Access cheap data bundles easily.',      'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
    ]);
}

public function down(): void
{
    Schema::dropIfExists('feature_items');
}
};
