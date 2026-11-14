<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    protected $model = Property::class;

    public function definition(): array
    {
        $cities = ['دمشق', 'حلب', 'إدلب'];

        $city = $this->faker->randomElement($cities);

        $streets = [
            'دمشق' => [
                'شارع المزة، الأوتوستراد',
                'حي أبو رمانة',
                'حي المالكي',
                'شارع بغداد',
            ],

            'حلب' => [
                'حي الفرقان',
                'حي الشهباء الجديدة',
                'حلب الجديدة',
                'شارع القوتلي',
            ],

            'إدلب' => [
                'شارع الثلاثين',
                'حي القصور',
                'الكورنيش الشمالي',
                'حي الضبيط',
            ],
        ];

        $types = [
            'شقة سكنية',
            'فيلا',
            'محل تجاري',
            'أرض عقارية',
        ];

        $purpose = $this->faker->randomElement([
            'sale',
            'rent',
        ]);

        $status = $purpose === 'sale'
            ? $this->faker->randomElement([
                'متاح',
                'مباع',
            ])
            : $this->faker->randomElement([
                'متاح',
                'مؤجر',
            ]);

        return [
            // user_id يمر من PropertySeeder

            'type' => $this->faker->randomElement($types),
            'purpose' => $purpose,
            'status' => $status,

            'approval_status' => $this->faker->randomElement([
                'approved',
                'approved',
                'approved',
                'pending',
            ]),

            'address' => $this->faker->randomElement(
                $streets[$city]
            ),

            'city' => $city,

           'price' => $status === 'للإيجار'
    ? fake()->numberBetween(
        1_500_000,
        8_000_000
    )
    : fake()->numberBetween(
        250_000_000,
        2_000_000_000
    ),

            'area' => $this->faker->numberBetween(85, 400),
            'rooms' => $this->faker->numberBetween(1, 6),
            'bathrooms' => $this->faker->numberBetween(1, 4),
            'floors' => $this->faker->numberBetween(1, 3),

            'description' =>
                'عقار بتصميم هندسي حديث، إطلالة ممتازة، وطابو نظامي.',
        ];
    }
}