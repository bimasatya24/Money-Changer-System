<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Fix: Memperpanjang kolom 'currency' dari VARCHAR(10) ke VARCHAR(50)
     * agar dapat menampung nama mata uang panjang seperti "KOREA SELATAN".
     */
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('currency', 50)->change();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('currency', 50)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('currency', 10)->change();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('currency', 10)->nullable()->change();
        });
    }
};
