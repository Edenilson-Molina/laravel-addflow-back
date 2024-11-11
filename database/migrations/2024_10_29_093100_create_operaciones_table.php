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
        Schema::create('operaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cuenta_bancaria_id');
            $table->unsignedBigInteger('categoria_id');
            $table->unsignedBigInteger('flujo_caja_diario_id')->nullable();
            $table->decimal('monto', 10, 2);
            $table->string('descripcion');
            $table->boolean('estado')->default(1);
            $table->unsignedBigInteger('creado_por');
            $table->timestamps();
            $table->softDeletes('deleted_at', 0);
            $table->foreign('cuenta_bancaria_id')->references('id')->on('cuentas_bancarias');
            $table->foreign('categoria_id')->references('id')->on('categorias');
            $table->foreign('flujo_caja_diario_id')->references('id')->on('flujos_caja_diarios');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('operaciones');
    }
};
