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
    Schema::table('agents', function (Blueprint $table) {
        $table->decimal('afa_price', 10, 2)->nullable()->after('referral_code');
        // null means agent hasn't set a custom price — fall back to default
    });
}

    /**
     * Reverse the migrations.
     */

    public function down(): void
{
    Schema::table('agents', function (Blueprint $table) {
        $table->dropColumn('afa_price');
    });
}

};
