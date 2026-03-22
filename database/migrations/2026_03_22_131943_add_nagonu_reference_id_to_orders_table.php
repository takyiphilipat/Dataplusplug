<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::table('orders', function (Blueprint $table) {
        if (!Schema::hasColumn('orders', 'nagonu_reference_id')) {
            $table->string('nagonu_reference_id')->nullable()->after('payment_reference');
        }
    });
}

public function down(): void
{
    Schema::table('orders', function (Blueprint $table) {
        if (Schema::hasColumn('orders', 'nagonu_reference_id')) {
            $table->dropColumn('nagonu_reference_id');
        }
    });
}
};
