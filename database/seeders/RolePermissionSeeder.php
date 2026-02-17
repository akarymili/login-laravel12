<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear permisos
        Permission::create(['name' => 'ver dashboard']);
        Permission::create(['name' => 'gestionar usuarios']);
        Permission::create(['name' => 'ver usuarios deshabilitados']);
        Permission::create(['name' => 'editar informes']);
        Permission::create(['name' => 'solo lectura']);

        // Crear roles y asignar permisos
        $admin = Role::create(['name' => 'Administrador']);
        $admin->givePermissionTo(Permission::all());

        $supervisor = Role::create(['name' => 'Supervisor']);
        $supervisor->givePermissionTo(['ver dashboard', 'editar informes']);

        $pasante = Role::create(['name' => 'Pasante']);
        $pasante->givePermissionTo(['ver dashboard', 'solo lectura']);
    }
}
