<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Proyecto;

class ProyectoSeeder extends Seeder
{
    /**
     * Catálogo de proyectos extraído del PDF de la empresa.
     *
     * Cada proyecto tiene: código, nombre, centro de costos (= código)
     * y empresa (fabweld | sarcos_porras).
     *
     * El seeder usa updateOrCreate por código, así que puede volver a
     * ejecutarse para corregir la lista sin duplicar registros.
     */
    public function run(): void
    {
        $proyectos = [
            // ================= SARCOS PORRAS =================
            ['codigo' => '1',  'nombre' => 'PETROMONAGAS',                         'empresa' => 'sarcos_porras'],
            ['codigo' => '2',  'nombre' => 'SUPEROCTANO BUTANO',                   'empresa' => 'sarcos_porras'],
            ['codigo' => '3',  'nombre' => 'PETROPIAR ALQUILER DE CALDERA',        'empresa' => 'sarcos_porras'],
            ['codigo' => '4',  'nombre' => 'PETROPIAR CALDERA 100',                'empresa' => 'sarcos_porras'],
            ['codigo' => '5',  'nombre' => 'VENMACA',                              'empresa' => 'sarcos_porras'],
            ['codigo' => '6',  'nombre' => 'PETROCEDEÑO',                          'empresa' => 'sarcos_porras'],
            ['codigo' => '7',  'nombre' => 'SINOVENSA',                            'empresa' => 'sarcos_porras'],
            ['codigo' => '8',  'nombre' => 'PETRO RORAIMA 2026',                    'empresa' => 'sarcos_porras'],
            ['codigo' => '9',  'nombre' => 'SUPERMETANOL',                         'empresa' => 'sarcos_porras'],
            ['codigo' => '10', 'nombre' => 'SUPEROCTANO CALDERA',                  'empresa' => 'sarcos_porras'],
            ['codigo' => '11', 'nombre' => 'PETROPIAR, S.A.',                      'empresa' => 'sarcos_porras'],
            ['codigo' => '12', 'nombre' => 'PETROPIAR, S.A. CHEVRON PROCURA',      'empresa' => 'sarcos_porras'],
            ['codigo' => '13', 'nombre' => 'SUPERMETANOL (PROCURA)',               'empresa' => 'sarcos_porras'],

            // ================= FABWELD =================
            ['codigo' => '14', 'nombre' => 'METOR CALDERA',                        'empresa' => 'fabweld'],
            ['codigo' => '15', 'nombre' => 'METOR MANTENIMIENTO RUTINARIO',        'empresa' => 'fabweld'],
            ['codigo' => '16', 'nombre' => 'METOR INTERCAMBIADOR CATIONICO',       'empresa' => 'fabweld'],
            ['codigo' => '17', 'nombre' => 'METOR LECHO',                          'empresa' => 'fabweld'],
        ];

        foreach ($proyectos as $proyecto) {
            Proyecto::updateOrCreate(
                ['codigo' => $proyecto['codigo']],
                [
                    'nombre' => $proyecto['nombre'],
                    'centro_costos' => $proyecto['codigo'],
                    'empresa' => $proyecto['empresa'],
                    'activo' => true,
                ]
            );
        }

        $this->command?->info('ProyectoSeeder: ' . count($proyectos) . ' proyectos cargados.');
    }
}
