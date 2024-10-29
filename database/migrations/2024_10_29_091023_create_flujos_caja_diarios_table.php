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
        Schema::create('flujos_caja_diarios', function (Blueprint $table) {
            $table->id();
            $table->decimal('saldo_inicial', 10, 2);
            $table->decimal('saldo_final', 10, 2);
            $table->unsignedBigInteger('creado_por');
            $table->timestamps();
            $table->softDeletes('deleted_at', 0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flujos_caja_diarios');
    }
};
