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
        Schema::table('invoices', function (Blueprint $table) {
            $table->foreign(['customer_id'], 'fk_invoice_customer')->references(['customer_id'])->on('customers')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['employee_id'], 'fk_invoice_employee')->references(['employee_id'])->on('employees')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign('fk_invoice_customer');
            $table->dropForeign('fk_invoice_employee');
        });
    }
};
