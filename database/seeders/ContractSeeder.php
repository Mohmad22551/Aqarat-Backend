<?php

namespace Database\Seeders;

use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ContractSeeder extends Seeder
{
    public function run(): void
    {
        // استبعاد العقارات التي لديها عقود مسبقاً
        $usedPropertyIds = Contract::pluck('property_id');

        // اختيار عقارات غير مباعة وليس لديها عقود
        $properties = Property::query()
            ->whereNotIn('id', $usedPropertyIds)
            ->where('status', '!=', 'مباع')
            ->take(10)
            ->get();

        $users = User::all();

        if ($properties->isEmpty()) {
            $this->command?->warn('لا توجد عقارات متاحة لإضافة عقود وهمية.');
            return;
        }

        if ($users->isEmpty()) {
            $this->command?->warn('لا يوجد مستخدمون لربطهم بالعقود.');
            return;
        }

        $statuses = [
            'draft',
            'active',
            'completed',
            'expired',
            'cancelled',
        ];

        foreach ($properties as $index => $property) {
            $status = $statuses[$index % count($statuses)];

            [$startDate, $endDate] = $this->getDatesByStatus($status);

            Contract::create([
                'property_id' => $property->id,
                'user_id' => $users->random()->id,
                'rental_details' => $this->getRentalDetails($index),
                'financial_terms' => $this->getFinancialTerms($index),
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => $status,
            ]);

            // تحديث حالة العقار بحسب حالة العقد
            if ($status === 'active') {
                $property->update([
                    'status' => 'مؤجر',
                ]);
            } else {
                $property->update([
                    'status' => 'متاح',
                ]);
            }
        }

        $this->command?->info('تمت إضافة العقود الوهمية بنجاح.');
    }

    private function getDatesByStatus(string $status): array
    {
        return match ($status) {
            'draft' => [
                Carbon::today()->addDays(10),
                Carbon::today()->addYear()->addDays(10),
            ],

            'active' => [
                Carbon::today()->subMonths(2),
                Carbon::today()->addMonths(10),
            ],

            'completed' => [
                Carbon::today()->subYear(),
                Carbon::today()->subMonth(),
            ],

            'expired' => [
                Carbon::today()->subYear(),
                Carbon::today()->subDays(20),
            ],

            'cancelled' => [
                Carbon::today()->subMonths(3),
                Carbon::today()->addMonths(9),
            ],

            default => [
                Carbon::today(),
                Carbon::today()->addYear(),
            ],
        };
    }

    private function getRentalDetails(int $index): string
    {
        $details = [
            'عقد إيجار سنوي لعقار سكني مع إمكانية التجديد.',
            'عقد إيجار لمحل تجاري للاستخدام التجاري فقط.',
            'يتم تسليم العقار بحالته الحالية مع كامل التجهيزات.',
            'مدة الإيجار سنة واحدة قابلة للتجديد باتفاق الطرفين.',
            'يتحمل المستأجر تكاليف الكهرباء والماء والخدمات.',
        ];

        return $details[$index % count($details)];
    }

    private function getFinancialTerms(int $index): string
    {
        $terms = [
            'الدفع شهرياً في بداية كل شهر.',
            'تأمين يعادل قيمة شهرين يُعاد عند انتهاء العقد.',
            'الدفع كل ثلاثة أشهر مقدماً.',
            'يتم دفع نصف القيمة عند توقيع العقد.',
            'غرامة تأخير بنسبة 5% عند تجاوز موعد الدفع.',
        ];

        return $terms[$index % count($terms)];
    }
}