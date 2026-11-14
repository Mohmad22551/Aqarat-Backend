<?php

namespace Database\Seeders;

use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Property;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DemoContractsInvoicesSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | المستخدمون العاديون
        |--------------------------------------------------------------------------
        */

        $users = User::query()
            ->where('role', 'user')
            ->orderBy('id')
            ->get();

        if ($users->isEmpty()) {
            $this->command->error(
                'لا يوجد مستخدم role=user. أنشئ مستخدم عادي أولاً.'
            );

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | العقارات
        |--------------------------------------------------------------------------
        |
        | نأخذ عقارات لا يوجد لها عقد حالياً.
        | نحددها بـ 3 حتى لا نحول كل عقارات المشروع إلى مؤجرة/مباعة.
        |
        */

        $usedPropertyIds = Contract::query()
            ->pluck('property_id');

        $properties = Property::query()
            ->whereNotIn('id', $usedPropertyIds)
            ->orderBy('id')
            ->take(3)
            ->get();

        if ($properties->isEmpty()) {
            $this->command->warn(
                'كل العقارات لديها عقود بالفعل.'
            );

            return;
        }

        foreach ($properties as $index => $property) {

            $user = $users[
                $index % $users->count()
            ];

            $startDate = Carbon::now()
                ->subMonths($index + 1)
                ->startOfDay();

            /*
            |--------------------------------------------------------------------------
            | العقد
            |--------------------------------------------------------------------------
            */

            $contract = Contract::create([
                'property_id' => $property->id,
                'user_id' => $user->id,

                'rental_details' =>
                    $property->purpose === 'rent'
                        ? 'عقد إيجار تجريبي مرتبط بالعقار رقم '
                            . $property->id
                        : 'عقد بيع تجريبي مرتبط بالعقار رقم '
                            . $property->id,

                'financial_terms' =>
                    'بيانات مالية تجريبية لأغراض عرض المشروع.',

                'start_date' => $startDate->toDateString(),

                'end_date' =>
                    $property->purpose === 'rent'
                        ? $startDate
                            ->copy()
                            ->addYear()
                            ->toDateString()
                        : null,

                'status' => 'active',
            ]);

            /*
            |--------------------------------------------------------------------------
            | تحديث حالة العقار بما يتوافق مع العقد
            |--------------------------------------------------------------------------
            */

            $property->update([
                'status' =>
                    $property->purpose === 'sale'
                        ? 'مباع'
                        : 'مؤجر',
            ]);

            /*
            |--------------------------------------------------------------------------
            | مبلغ الفاتورة
            |--------------------------------------------------------------------------
            |
            | نستخدم سعر العقار نفسه حتى تكون بيانات العرض منطقية.
            |
            */

            $demoAmounts = [
    500000,
    750000,
    1000000,
];

$amount = $demoAmounts[$index] ?? 500000;

            /*
            |--------------------------------------------------------------------------
            | الفاتورة
            |--------------------------------------------------------------------------
            |
            | بالتناوب:
            | الأولى مدفوعة
            | الثانية غير مدفوعة
            | الثالثة مدفوعة
            |
            */

            $isPaid = $index % 2 === 0;

            Invoice::create([
                'contract_id' => $contract->id,

                'amount' => $amount,

                'payment_date' => $isPaid
                    ? Carbon::now()
                        ->subDays(($index + 1) * 4)
                        ->toDateString()
                    : null,

                'status' => $isPaid
                    ? 'paid'
                    : 'unpaid',
            ]);

            $this->command->info(
                'تم إنشاء عقد وفاتورة للعقار #'
                . $property->id
                . ' للمستخدم '
                . $user->name
            );
        }

        $this->command->newLine();

        $this->command->info(
            'تم إنشاء بيانات العقود والفواتير التجريبية بنجاح.'
        );
    }
}