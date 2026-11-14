<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // مسح الكاش الخاص بالصلاحيات لتجنب الأخطاء
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view properties',
            'create properties',
            'edit properties',
            'delete properties',
            'manage users', // صلاحية إضافية للمدير
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $ownerRole = Role::firstOrCreate(['name' => 'owner']); // صاحب العقار
        $userRole  = Role::firstOrCreate(['name' => 'user']);  // المستخدم العادي

        $adminRole->givePermissionTo(Permission::all());

        $ownerRole->givePermissionTo([
            'view properties',
            'create properties',
            'edit properties',
            'delete properties'
        ]);

        $userRole->givePermissionTo([
            'view properties'
        ]);

        // 💡 التعديل هنا: استخدام firstOrCreate للمدير
        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'], // نبحث عن هذا الإيميل أولاً
            [ // إذا لم نجده، ننشئه بهذه البيانات
                'name' => 'المدير العام',
                'password' => bcrypt('12345678'),
            ]
        );
        $admin->assignRole($adminRole);

        // 💡 التعديل هنا: استخدام firstOrCreate للمالك
       $owner = User::updateOrCreate(
    [
        'email' => 'owner@owner.com',
    ],
    [
        'name' => 'مالك العقار',
        'password' => Hash::make('12345678'),
        'role' => 'owner',
        'email_verified_at' => now(),
    ]
);
        $owner->assignRole($ownerRole);

        // 💡 التعديل هنا: استخدام firstOrCreate للمستخدم العادي
        $normalUser = User::firstOrCreate(
            ['email' => 'user@user.com'],
            [
                'name' => 'مستخدم عادي',
                'password' => bcrypt('12345678'),
            ]
        );
        $normalUser->assignRole($userRole);
    }
}