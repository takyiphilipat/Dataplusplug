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
    Schema::table('withdrawal_requests', function (Blueprint $table) {
        $table->decimal('charge_amount', 10, 2)->default(0)->after('amount');
        $table->decimal('net_amount', 10, 2)->default(0)->after('charge_amount');
    });
}

public function down(): void
{
    Schema::table('withdrawal_requests', function (Blueprint $table) {
        $table->dropColumn(['charge_amount', 'net_amount']);
    });
}


};
