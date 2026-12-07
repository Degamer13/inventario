<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Catálogo de proyectos (código + nombre) por empresa.
     * El centro de costos de cada proyecto se llena automáticamente
     * con el código asignado al proyecto.
     */
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();

            // Código del proyecto (también se usa como centro de costos)
            $table->string('codigo')->unique();

            // Nombre del proyecto
            $table->string('nombre');

            // Centro de costos asociado (por defecto el mismo código)
            $table->string('centro_costos');

            // Empresa a la que pertenece el proyecto
            $table->enum('empresa', ['fabweld', 'sarcos_porras'])->default('fabweld');

            // Permite ocultar proyectos sin borrarlos
            $table->boolean('activo')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
