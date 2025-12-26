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
    Schema::create('bills', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique();
        $table->string('customer_name');
        $table->string('customer_phone')->nullable();
        $table->string('service_name');
        $table->string('staff_name')->nullable();

        $table->unsignedBigInteger('total')->default(0);
        $table->unsignedBigInteger('paid')->default(0);

        $table->enum('status', ['PAID', 'PARTIAL', 'UNPAID'])->default('UNPAID');

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
