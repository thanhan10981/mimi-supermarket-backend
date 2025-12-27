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
       Schema::create('bill_items', function (Blueprint $table) {
    $table->id();

    $table->foreignId('bill_id')->constrained()->cascadeOnDelete();

    // snapshot product
    $table->unsignedBigInteger('product_id'); // id từ Product Service
    $table->string('product_name');
    $table->unsignedBigInteger('price');
    $table->unsignedInteger('quantity');
    $table->unsignedBigInteger('subtotal');

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bill_items');
    }
};
