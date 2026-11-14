<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoMonthlyPropertiesSeeder extends Seeder
{
    public function run(): void
    {
        $ownerId = User::query()
            ->where('role', 'owner')
            ->value('id');

        if (! $ownerId) {
            $ownerId = User::query()
                ->where('role', 'admin')
                ->value('id');
        }

        if (! $ownerId) {
            throw new \RuntimeException(
                'يجب وجود مستخدم owner أو admin قبل إنشاء بيانات العقارات التجريبية.'
            );
        }

        $types = [
            'شقة',
            'فيلا',
            'أرض',
            'مكتب',
            'محل',
        ];

        $cities = [
            'دمشق',
            'ريف دمشق',
            'حمص',
            'حلب',
            'اللاذقية',
            'طرطوس',
        ];

        for ($month = 1; $month <= 8; $month++) {

            for ($i = 1; $i <= 10; $i++) {

                $type = $types[
                    ($month + $i) % count($types)
                ];

                $city = $cities[
                    ($month + $i) % count($cities)
                ];

                $purpose =
                    $i % 2 === 0
                        ? 'rent'
                        : 'sale';

                $date = Carbon::create(
                    2026,
                    $month,
                    min($i + 3, 25),
                    10,
                    0,
                    0
                );

                DB::table('properties')->insert([
                    'user_id' => $ownerId,

                    'type' => $type,

                    'purpose' => $purpose,

                    'address' =>
                        '[DEMO] '
                        . $city
                        . ' - منطقة تجريبية '
                        . $i,

                    'city' => $city,

                    'price' =>
                        $purpose === 'sale'
                            ? 150000000 + ($i * 10000000)
                            : 1000000 + ($i * 250000),

                    'currency' => 'ل.س',

                    'area' =>
                        70 + ($i * 10),

                    'rooms' =>
                        ($i % 5) + 1,

                    'bathrooms' =>
                        ($i % 3) + 1,

                    'floors' =>
                        ($i % 6) + 1,

                    'description' =>
                        'عقار تجريبي مخصص لاختبار التقارير الشهرية.',

                    'status' => 'متاح',

                    'approval_status' => 'approved',

                    'created_at' => $date,

                    'updated_at' => $date,
                ]);
            }
        }
    }
}