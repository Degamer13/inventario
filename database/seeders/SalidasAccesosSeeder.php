<?php

// database/seeders/SalidasAccesosSeeder.php
// Las Notas de Salida son SOLO del administrador: este seeder revoca
// el acceso de salidas a los roles planificador, procura y user.
// Ejecutar con:  php artisan db:seed --class=SalidasAccesosSeeder

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SalidasAccesosSeeder extends Seeder
{
    public function run(): void
    {
        // Permisos del módulo de salidas (los conserva únicamente el admin)
        $permisosSalida = [
            'list salida',
            'show salida',
            'pdf salida',
        ];

        foreach ($permisosSalida as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
        }

        // Roles SIN acceso a las notas de salida (solo consulta del resto del inventario)
        $roles = ['planificador', 'procura', 'user'];

        foreach ($roles as $nombreRol) {
            $rol = Role::firstOrCreate(['name' => $nombreRol, 'guard_name' => 'web']);
            $rol->revokePermissionTo($permisosSalida);
        }

        // Limpia la caché de permisos para que el cambio se vea de inmediato
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $this->command?->info('SalidasAccesosSeeder: notas de salida dejadas SOLO para el administrador.');
    }
}
