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
        Schema::create('transacciones', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
    $table->enum('tipo', ['ingreso', 'gasto']);
    $table->decimal('monto', 12, 2);
    $table->dateTime('fecha');
    $table->text('descripcion')->nullable();
    $table->timestamps();
    $table->index(['user_id', 'fecha']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transacciones');
    }
};
