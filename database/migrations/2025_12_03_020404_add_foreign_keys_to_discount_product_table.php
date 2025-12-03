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
        Schema::table('discount_product', function (Blueprint $table) {
            $table->foreign(['discount_id'], 'discount_product_ibfk_1')->references(['discount_id'])->on('discounts')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['product_id'], 'discount_product_ibfk_2')->references(['product_id'])->on('products')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('discount_product', function (Blueprint $table) {
            $table->dropForeign('discount_product_ibfk_1');
            $table->dropForeign('discount_product_ibfk_2');
        });
    }
};
