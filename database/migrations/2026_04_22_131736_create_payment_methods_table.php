<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed data default
        DB::table('payment_methods')->insert([
            ['name' => 'Cash',       'code' => 'cash',      'icon' => '💵', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Debit Card', 'code' => 'debit',     'icon' => '💳', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Credit Card','code' => 'credit',    'icon' => '💳', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'QRIS',       'code' => 'qris',      'icon' => '📱', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'DANA',       'code' => 'dana',      'icon' => '💙', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'ShopeePay', 'code' => 'shopeepay', 'icon' => '🧡', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};