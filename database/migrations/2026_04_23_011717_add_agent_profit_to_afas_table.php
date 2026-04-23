<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('afas', function (Blueprint $table) {
        $table->decimal('base_price', 10, 2)->default(0)->after('amount');
        $table->decimal('agent_profit', 10, 2)->default(0)->after('base_price');
    });
}

public function down(): void
{
    Schema::table('afas', function (Blueprint $table) {
        $table->dropColumn(['base_price', 'agent_profit']);
    });
}

};
