<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_sales_dailies', function (Blueprint $table) {
            $table->id();
            $table->date('report_date'); // YYYY-MM-DD
            $table->integer('total_orders');
            $table->bigInteger('total_revenue');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('report_sales_dailies');
    }
};
