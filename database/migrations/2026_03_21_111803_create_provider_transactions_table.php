<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
{
    Schema::create('provider_transactions', function (Blueprint $table) {
        $table->id();
        $table->enum('type', ['deposit', 'deduction']);
        $table->decimal('amount', 10, 2);
        $table->decimal('balance_before', 10, 2);
        $table->decimal('balance_after', 10, 2);
        $table->string('reference')->nullable();
        $table->string('description')->nullable();
        $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('provider_transactions');
}


};
