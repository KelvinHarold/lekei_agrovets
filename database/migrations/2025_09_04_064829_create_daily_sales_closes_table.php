<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('daily_sales_closes', function (Blueprint $table) {
        $table->id();
        $table->date('date'); 
        $table->integer('transactions_count'); 
        $table->decimal('total_amount', 15, 2)->default(0);
        $table->decimal('total_discount', 15, 2)->default(0);
        $table->decimal('total_profit', 15, 2)->default(0);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_sales_closes');
    }
};
