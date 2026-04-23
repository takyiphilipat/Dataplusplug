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
        $table->date('date_of_birth')->nullable()->change();
        $table->string('location')->nullable()->change();
        $table->string('ghana_card_number')->nullable()->change();
    });
}

public function down(): void
{
    Schema::table('afas', function (Blueprint $table) {
        $table->date('date_of_birth')->nullable(false)->change();
        $table->string('location')->nullable(false)->change();
        $table->string('ghana_card_number')->nullable(false)->change();
    });
}
};
