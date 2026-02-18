<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('delivery_status', ['pending', 'processing', 'delivered', 'failed'])
                ->default('pending')
                ->after('payment_status');
            $table->text('delivery_response')->nullable()->after('delivery_status');
            $table->timestamp('delivered_at')->nullable()->after('delivery_response');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['delivery_status', 'delivery_response', 'delivered_at']);
        });
    }
};
