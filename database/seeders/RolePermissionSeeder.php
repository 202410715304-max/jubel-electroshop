<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Roles
        $admin = Role::create(['name' => 'admin']);
        $penjual = Role::create(['name' => 'penjual']);
        $pembeli = Role::create(['name' => 'pembeli']);
        $automation = Role::create(['name' => 'automation']);

        // Contoh: Beri izin (permission) jika perlu
        // Permission::create(['name' => 'edit products']);
    }
}