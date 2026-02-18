<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('agent_id')
                ->nullable()
                ->after('product_id')
                ->constrained('agents')
                ->nullOnDelete();
            
            $table->decimal('agent_profit', 10, 2)
                ->nullable()
                ->after('price')
                ->comment('Profit earned by agent on this order');
            
            $table->index('agent_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['agent_id']);
            $table->dropColumn(['agent_id', 'agent_profit']);
        });
    }
};