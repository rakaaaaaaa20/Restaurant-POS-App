<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Cek dulu kolom mana yang belum ada, tambahkan semuanya
            if (!Schema::hasColumn('transactions', 'customer_name')) {
                $table->string('customer_name')->nullable()->after('id');
            }
            if (!Schema::hasColumn('transactions', 'table_number')) {
                $table->integer('table_number')->nullable()->after('customer_name');
            }
            if (!Schema::hasColumn('transactions', 'people_count')) {
                $table->integer('people_count')->nullable()->after('table_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['customer_name', 'table_number', 'people_count']);
        });
    }
};