<?php

// database/seeders/PermisosRolesSeeder.php
// Reproduce el estado COMPLETO de permisos por rol (02/12/2026):
// admin, planificador, procura y user.
// Idempotente: puede ejecutarse sobre una base existente.
// Ejecutar con:  php artisan db:seed --class=PermisosRolesSeeder

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermisosRolesSeeder extends Seeder
{
    public function run(): void
    {
        // ===== TODOS los permisos del sistema =====
        $todosLosPermisos = [
            // Dashboard
            'view dashboard',
            // Usuarios
            'list user', 'create user', 'edit user', 'delete user', 'show user',
            // Roles y permisos
            'list role', 'create role', 'edit role', 'delete role', 'show role',
            'list permission', 'create permission', 'edit permission', 'delete permission', 'show permission',
            // Backups
            'list backup', 'crear backup', 'delete backup', 'restaurar backup',
            // Responsables
            'list responsable', 'create responsable', 'edit responsable', 'delete responsable', 'show responsable', 'pdf responsable',
            // Materiales
            'list material', 'create material', 'edit material', 'delete material', 'show material', 'pdf material',
            // Facilidades
            'list facilidad', 'create facilidad', 'edit facilidad', 'delete facilidad', 'show facilidad', 'pdf facilidad',
            // Maquinarias fijas
            'list maquinaria-fija', 'create maquinaria-fija', 'edit maquinaria-fija', 'delete maquinaria-fija', 'show maquinaria-fija', 'pdf maquinaria-fija',
            // Sistemas
            'list sistema', 'create sistema', 'edit sistema', 'delete sistema', 'show sistema', 'pdf sistema',
            // Vehículos
            'list vehiculo', 'create vehiculo', 'edit vehiculo', 'delete vehiculo', 'show vehiculo', 'pdf vehiculo',
            // Salidas (notas de salida)
            'list salida', 'create salida', 'edit salida', 'delete salida', 'show salida', 'pdf salida',
            'list detalle-salida', 'edit detalle-salida', 'delete detalle-salida', 'show detalle-salida', 'pdf detalle-salida',
            // Requisiciones
            'create requisicion', 'list requisicion', 'show requisicion', 'edit requisicion',
            'delete requisicion', 'verify requisicion', 'approve requisicion', 'reject requisicion',
            'pdf requisicion', 'entregar requisicion',
        ];

        foreach ($todosLosPermisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
        }

        // ===== Permisos por rol (estado actual del sistema) =====
        $matriz = [
            'admin' => [
                'view dashboard',
                'list user', 'create user', 'edit user', 'delete user', 'show user',
                'list role', 'create role', 'edit role', 'delete role', 'show role',
                'list permission', 'create permission', 'edit permission', 'delete permission', 'show permission',
                'list backup', 'crear backup', 'delete backup', 'restaurar backup',
                'list responsable', 'create responsable', 'edit responsable', 'delete responsable', 'show responsable', 'pdf responsable',
                'list material', 'create material', 'edit material', 'delete material', 'show material', 'pdf material',
                'list facilidad', 'create facilidad', 'edit facilidad', 'delete facilidad', 'show facilidad', 'pdf facilidad',
                'list maquinaria-fija', 'create maquinaria-fija', 'edit maquinaria-fija', 'delete maquinaria-fija', 'show maquinaria-fija', 'pdf maquinaria-fija',
                'list sistema', 'create sistema', 'edit sistema', 'delete sistema', 'show sistema', 'pdf sistema',
                'list vehiculo', 'create vehiculo', 'edit vehiculo', 'delete vehiculo', 'show vehiculo', 'pdf vehiculo',
                'list salida', 'create salida', 'edit salida', 'delete salida', 'show salida', 'pdf salida',
                'list detalle-salida', 'edit detalle-salida', 'delete detalle-salida', 'show detalle-salida', 'pdf detalle-salida',
                'create requisicion', 'list requisicion', 'show requisicion', 'edit requisicion',
                'delete requisicion', 'verify requisicion', 'approve requisicion', 'reject requisicion',
                'pdf requisicion', 'entregar requisicion',
            ],
            'planificador' => [
                'view dashboard',
                'list material', 'show material',
                'list requisicion', 'create requisicion', 'edit requisicion', 'show requisicion',
                'verify requisicion', 'approve requisicion', 'reject requisicion', 'pdf requisicion',
            ],
            'procura' => [
                'view dashboard',
                'list material', 'show material',
                'list requisicion', 'create requisicion', 'edit requisicion', 'show requisicion',
                'verify requisicion', 'entregar requisicion', 'pdf requisicion',
            ],
            'user' => [
                'view dashboard',
                'list material', 'show material',
                'list facilidad', 'show facilidad',
                'list maquinaria-fija', 'show maquinaria-fija',
                'list sistema', 'show sistema',
                'list vehiculo', 'show vehiculo',
                'list requisicion', 'create requisicion', 'edit requisicion', 'show requisicion', 'pdf requisicion',
            ],
        ];

        foreach ($matriz as $nombreRol => $permisos) {
            $rol = Role::firstOrCreate(['name' => $nombreRol, 'guard_name' => 'web']);
            // syncPermissions deja al rol EXACTAMENTE con estos permisos
            $rol->syncPermissions($permisos);
        }

        // Limpia la caché de permisos para que el cambio se vea de inmediato
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $this->command?->info('PermisosRolesSeeder: permisos sincronizados para admin, planificador, procura y user.');
    }
}
