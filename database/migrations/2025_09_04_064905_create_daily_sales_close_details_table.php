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
        Schema::create('daily_sales_close_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_sales_close_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->string('product_name');
            $table->integer('in_stock');
            $table->integer('sold');
            $table->decimal('cost_price', 15, 2);
            $table->decimal('selling_price', 15, 2);
            $table->decimal('stock_value', 15, 2)->default(0); // ✅ default 0
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('profit', 15, 2)->default(0);
            $table->string('status')->default('Closed');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_sales_close_details');
    }
};
