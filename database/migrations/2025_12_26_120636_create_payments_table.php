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
        Schema::create('payments', function (Blueprint $table) {
    $table->id();

    // ID hóa đơn bên Bill Service
    $table->unsignedBigInteger('bill_id');

    $table->unsignedBigInteger('amount');
    $table->enum('method', ['cash', 'bank', 'momo', 'vnpay']);
    $table->enum('status', ['PENDING', 'SUCCESS', 'FAILED']);

    $table->string('transaction_code')->nullable();
    $table->json('raw_response')->nullable();

    $table->timestamps();

    $table->index('bill_id');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
