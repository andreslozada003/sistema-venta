<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
        
        public function up(): void
        {
                Schema::create('repairs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('client_id')->constrained();

            $table->string('telefono');
            $table->enum('tipo', ['reparacion', 'revision']);
            $table->text('motivo');
            $table->text('estado_ingreso');

            $table->decimal('precio', 10, 2)->default(0);

            $table->integer('garantia_meses')->default(0);

            $table->dateTime('fecha_ingreso');
            $table->dateTime('fecha_salida')->nullable();

            $table->enum('estado', ['en_proceso', 'entregado'])->default('en_proceso');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('repairs');
    }
};
