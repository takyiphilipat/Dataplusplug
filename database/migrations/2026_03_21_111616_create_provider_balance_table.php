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
    Schema::create('provider_balance', function (Blueprint $table) {
        $table->id();
        $table->decimal('balance', 10, 2)->default(0.00);
        $table->timestamps();
    });

    DB::table('provider_balance')->insert([
        'balance'    => 0.00,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

public function down(): void
{
    Schema::dropIfExists('provider_balance');
}
};
