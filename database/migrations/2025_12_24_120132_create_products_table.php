<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('code')->unique();          // SP001
            $table->string('name');                    // Tên hàng
            $table->string('category_code')->nullable(); // LH001
            $table->decimal('price', 15, 2);           // Giá bán
            $table->decimal('cost_price', 15, 2);      // Giá vốn
            $table->integer('stock')->default(0);      // Tồn kho

            $table->date('expired_at')->nullable();    // Dự kiến hết
            $table->timestamps();
            $table->softDeletes();                     // Xóa mềm
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
};
