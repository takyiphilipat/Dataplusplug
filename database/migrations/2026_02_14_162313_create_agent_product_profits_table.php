<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agent_product_profits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->decimal('profit_amount', 10, 2); // Extra amount agent adds
            $table->timestamps();

            // One profit setting per agent per product
            $table->unique(['agent_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_product_profits');
    }
};
