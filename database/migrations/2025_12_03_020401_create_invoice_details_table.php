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
        Schema::create('invoice_details', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('invoice_id');
            $table->integer('product_id');
            $table->integer('quantity');
            $table->double('unit_price');
            $table->double('total_price')->nullable()->storedAs('(`quantity` * `unit_price`)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_details');
    }
};
