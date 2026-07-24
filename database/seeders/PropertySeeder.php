<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Property;
use App\Models\User;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. جلب أول مستخدم متاح
        $user = User::first();

        // 2. إذا لم يكن هناك أي مستخدم (قاعدة البيانات فارغة)، قم بإنشاء واحد
        if (!$user) {
            $user = User::factory()->create();
        }

        // 3. إنشاء 10 عقارات وربطها بهذا المستخدم باستخدام 'user_id'
        Property::factory(10)->create([
            'user_id' => $user->id,
        ]);
    }
}