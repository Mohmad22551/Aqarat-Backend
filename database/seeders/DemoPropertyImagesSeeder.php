<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class DemoPropertyImagesSeeder extends Seeder
{
    public function run(): void
    {
        /*
         * نجلب صور حقيقية موجودة مسبقاً في المشروع
         * من العقارات الأصلية وليس عقارات DEMO.
         */
        $imagePaths = Property::query()
            ->where('address', 'not like', '[DEMO]%')
            ->with('images')
            ->get()
            ->flatMap(function ($property) {
                return $property->images->pluck('image_path');
            })
            ->filter()
            ->unique()
            ->values();

        if ($imagePaths->isEmpty()) {
            throw new \RuntimeException(
                'لا توجد صور أصلية في العقارات حتى يتم استخدامها للعقارات التجريبية.'
            );
        }

        /*
         * العقارات التجريبية التي أضفناها سابقاً
         */
        $demoProperties = Property::query()
            ->where('address', 'like', '[DEMO]%')
            ->with('images')
            ->get();

        foreach ($demoProperties as $index => $property) {

            /*
             * لا نضيف صورة ثانية إذا كان العقار لديه صورة أصلاً
             */
            if ($property->images->isNotEmpty()) {
                continue;
            }

            /*
             * توزيع الصور الموجودة بالتناوب
             */
            $imagePath = $imagePaths[
                $index % $imagePaths->count()
            ];

            $property->images()->create([
                'image_path' => $imagePath,
                'is_main' => true,
                'sort_order' => 1,
            ]);
        }

        $this->command?->info(
            'تمت إضافة صور للعقارات التجريبية بنجاح.'
        );
    }
}