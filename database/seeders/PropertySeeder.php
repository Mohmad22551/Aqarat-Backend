<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $owners = User::query()
            ->where('role', 'owner')
            ->get();

        if ($owners->isEmpty()) {
            throw new RuntimeException(
                'لا يوجد حساب مالك. شغّل UserSeeder قبل PropertySeeder.'
            );
        }

        foreach (range(1, 12) as $number) {
            Property::factory()->create([
                'user_id' => $owners->random()->id,
            ]);
        }

        $this->command?->info(
            'تم إنشاء 12 عقارًا بنجاح.'
        );
    }
}