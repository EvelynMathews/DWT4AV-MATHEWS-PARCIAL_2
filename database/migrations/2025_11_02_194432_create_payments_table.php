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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->enum('method', ['Tarjeta', 'Transferencia', 'Efectivo']);
            $table->enum('status', ['Pendiente', 'Pagado', 'Fallido', 'Reembolsado'])->default('Pendiente');
            $table->string('card_holder')->nullable();
            $table->string('card_last4', 4)->nullable();
            $table->string('card_expiry', 5)->nullable();
            $table->string('transaction_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
