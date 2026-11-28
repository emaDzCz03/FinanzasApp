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
        Schema::create('presupuestos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('categoria_id')->constrained('categorias')->cascadeOnDelete();
    $table->decimal('monto_limite', 12, 2);
    $table->unsignedTinyInteger('mes');
    $table->unsignedSmallInteger('anio');
    $table->timestamps();
    $table->unique(['user_id', 'categoria_id', 'mes', 'anio']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presupuestos');
    }
};
