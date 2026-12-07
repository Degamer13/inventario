<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega la columna "proyecto" a cada renglón de la requisición
     * (código del proyecto seleccionado, para saber a qué proyecto va cada ítem).
     */
    public function up(): void
    {
        Schema::table('detalles_requisicion', function (Blueprint $table) {
            $table->string('proyecto')->nullable()->after('descripcion');
        });
    }

    public function down(): void
    {
        Schema::table('detalles_requisicion', function (Blueprint $table) {
            $table->dropColumn('proyecto');
        });
    }
};
