<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('afas', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('phone_number', 15);
        $table->date('date_of_birth');
        $table->string('location');
        $table->string('ghana_card_number');
        $table->decimal('amount', 10, 2);
        $table->string('paystack_reference')->nullable()->unique();
        $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
        $table->enum('registration_status', ['pending', 'completed', 'failed'])->default('pending');
        $table->string('referral_code')->nullable();
        $table->timestamps();
    });

    Schema::create('settings', function (Blueprint $table) {
        $table->id();
        $table->string('key')->unique();
        $table->string('value');
        $table->string('label')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('afas');
    Schema::dropIfExists('settings');
}
};
