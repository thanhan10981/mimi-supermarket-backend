<?php

// database/migrations/xxxx_xx_xx_create_inventory_logs_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('inventory_logs', function (Blueprint $table) {
      $table->id();
      $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
      $table->enum('type', ['import', 'export', 'adjust']);
      $table->integer('quantity');
      $table->string('note')->nullable();
      $table->timestamps(); // dùng created_at để hiển thị lịch sử
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('inventory_logs');
  }
};
