<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // إعادة تعيين الكاش الخاص بالصلاحيات
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. إنشاء الصلاحيات
        Permission::create(['name' => 'create properties']);
        Permission::create(['name' => 'edit properties']);
        Permission::create(['name' => 'delete properties']);
        Permission::create(['name' => 'approve properties']);

        // 2. إنشاء الأدوار وربطها بالصلاحيات
        Role::create(['name' => 'buyer']); 

        $agentRole = Role::create(['name' => 'agent']);
        $agentRole->givePermissionTo(['create properties', 'edit properties', 'delete properties']);

        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());
    }
}