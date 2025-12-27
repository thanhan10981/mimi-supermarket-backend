<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::table('products', function (Blueprint $table) {

      // bỏ cột cũ
      $table->dropColumn('category_code');

      // thêm FK chuẩn
      $table->foreignId('category_id')
            ->nullable()
            ->constrained('categories')
            ->after('name');
    });
  }

  public function down(): void
  {
    Schema::table('products', function (Blueprint $table) {

      // rollback FK
      $table->dropConstrainedForeignId('category_id');

      // phục hồi cột cũ
      $table->string('category_code')->nullable();
    });
  }
};
