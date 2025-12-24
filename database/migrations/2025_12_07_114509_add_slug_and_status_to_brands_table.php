<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            if (! Schema::hasColumn('brands', 'slug')) {
                $table->string('slug')->unique()->after('brand_name');
            }

            if (! Schema::hasColumn('brands', 'status')) {
                $table->boolean('status')->default(1)->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->dropColumn(['slug', 'status']);
        });
    }
};
