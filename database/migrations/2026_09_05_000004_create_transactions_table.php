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
        if (!Schema::hasTable('transactions')) {
            Schema::create('transactions', function (Blueprint $table) {
                $table->id();
                $table->string('receipt_no')->nullable()->index();
                $table->foreignId('user_id')->constrained();
                $table->foreignId('currency_id')->constrained();
                $table->enum('type', ['buy', 'sell']);
                $table->bigInteger('amount');                     // Jumlah valas
                $table->bigInteger('amount_remaining')->default(0); // Sisa antrean FIFO untuk buy
                $table->boolean('is_adjustment')->default(false);  // Koreksi stok manual
                $table->decimal('rate', 20, 2);                   // Nilai tukar kurs
                $table->bigInteger('total_idr');                  // Total Rupiah
                $table->bigInteger('profit')->default(0);         // Laba bersih (IDR)
                $table->string('payment_method')->default('cash'); // cash, transfer
                $table->string('payment_status')->default('success'); // success, pending, verified
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
