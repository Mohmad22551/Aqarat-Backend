<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyFactory extends Factory
{
    public function definition(): array
    {
        // تعريف المدن بشكل منفصل ومريح للـ Faker
        $cities = ['دمشق', 'حلب', 'إدلب'];
        $city = $this->faker->randomElement($cities);

        // شوارع خاصة بكل مدينة لتجنب أي خطأ في المصفوفات
        $streets = [
            'دمشق' => ['شارع المزة، الأوتوستراد', 'حي أبو رمانة', 'حي المالكي', 'شارع بغداد'],
            'حلب' => ['حي الفرقان', 'حي الشهباء الجديدة', 'حلب الجديدة', 'شارع القوتلي'],
            'إدلب' => ['شارع الثلاثين', 'حي القصور', 'الكورنيش الشمالي', 'حي الضبيط']
        ];

        $types = ['شقة سكنية', 'فيلا', 'محل تجاري', 'أرض عقارية'];
        $statuses = ['متاح', 'مباع', 'مؤجر'];

        return [
            'user_id' => 1,
            'type' => $this->faker->randomElement($types),
            'status' => $this->faker->randomElement($statuses),
            'address' => $this->faker->randomElement($streets[$city]), // اختيار حي يتبع للمدينة المختارة حصرياً
            'city' => $city,
            'price' => $this->faker->numberBetween(15000000, 350000000), 
            'area' => $this->faker->numberBetween(85, 400),
            'rooms' => $this->faker->numberBetween(1, 6),
            'bathrooms' => $this->faker->numberBetween(1, 4),
            'floors' => $this->faker->numberBetween(1, 3),
            'description' => 'عقار بتصميم هندسي حديث، إطلالة ممتازة، طابو نظامي.',
        ];
    }
}