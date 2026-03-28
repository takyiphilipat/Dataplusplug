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
    Schema::table('orders', function (Blueprint $table) {
        $table->string('payment_channel')->nullable()->after('payment_reference');
        $table->decimal('payment_fees', 10, 2)->nullable()->after('payment_channel');
        $table->string('receipt_number')->nullable()->after('payment_fees');
        $table->timestamp('paid_at')->nullable()->after('receipt_number');
        $table->string('payment_message')->nullable()->after('paid_at');
        $table->string('customer_email')->nullable()->after('payment_message');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};
