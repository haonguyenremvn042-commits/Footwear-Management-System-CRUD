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
        Schema::table('order_items', function (Blueprint $table) {
            // Drop existing foreign key
            $table->dropForeign('order_items_ibfk_2');
            
            // Add new foreign key referencing products instead
            $table->foreign('variant_id', 'order_items_ibfk_2')
                  ->references('product_id')
                  ->on('products')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign('order_items_ibfk_2');
            
            // Restore original foreign key
            $table->foreign('variant_id', 'order_items_ibfk_2')
                  ->references('variant_id')
                  ->on('product_variants')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        });
    }
};
