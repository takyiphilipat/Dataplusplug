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
    Schema::table('products', function (Blueprint $table) {
        $table->string('nagonu_service_name')->nullable()->after('price');
        $table->string('nagonu_network')->nullable()->after('nagonu_service_name');
        $table->unsignedInteger('nagonu_offer_id')->nullable()->after('nagonu_network');
    });
}

    /**
     * Reverse the migrations.
     */
   public function down(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn(['nagonu_service_name', 'nagonu_network', 'nagonu_offer_id']);
    });
}
};
