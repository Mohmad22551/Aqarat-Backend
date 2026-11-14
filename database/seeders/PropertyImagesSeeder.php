<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\File;
use App\Models\Property;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PropertyImagesSeeder extends Seeder
{
    public function run(): void
    {
        $properties = Property::query()
            ->orderBy('id')
            ->get();

        if ($properties->isEmpty()) {
            throw new RuntimeException(
                'لا توجد عقارات. شغّل PropertySeeder أولًا.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | الصور المناسبة لكل نوع عقار
        |--------------------------------------------------------------------------
        */

        $imagesByType = [
            'شقة سكنية' => [
                'apartment-1.jpg',
                'apartment-2.jpg',
            ],

            'فيلا' => [
                'villa-1.jpg',
                'villa-2.jpg',
            ],

            'محل تجاري' => [
                'shop-1.jpg',
                'shop-2.jpg',
            ],

            'أرض عقارية' => [
                'land-1.jpg',
                'land-2.jpg',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | تنظيف الصور التجريبية القديمة
        |--------------------------------------------------------------------------
        */

        DB::table('property_images')->delete();

        Storage::disk('public')->deleteDirectory(
            'properties/seeded'
        );

        Storage::disk('public')->makeDirectory(
            'properties/seeded'
        );

        /*
        |--------------------------------------------------------------------------
        | إضافة صور لكل عقار
        |--------------------------------------------------------------------------
        */

        foreach ($properties as $property) {
            $imageNames = $imagesByType[$property->type] ?? [
                'default.jpg',
            ];

            foreach ($imageNames as $index => $imageName) {
                $sourcePath = database_path(
                    "seeders/images/properties/{$imageName}"
                );

                if (!file_exists($sourcePath)) {
                    $this->command?->warn(
                        "الصورة غير موجودة: {$sourcePath}"
                    );

                    continue;
                }

                $extension = pathinfo(
                    $imageName,
                    PATHINFO_EXTENSION
                );

                $storedName =
                    "property-{$property->id}-"
                    . ($index + 1)
                    . ".{$extension}";

                $destination =
                    "properties/seeded/{$storedName}";

               $sourceSize = filesize($sourcePath);

if ($sourceSize === false || $sourceSize === 0) {
    $this->command?->warn(
        "الصورة فارغة أو غير قابلة للقراءة: {$sourcePath}"
    );

    continue;
}

$destinationPath = Storage::disk('public')
    ->path($destination);

File::ensureDirectoryExists(
    dirname($destinationPath)
);

if (!copy($sourcePath, $destinationPath)) {
    $this->command?->warn(
        "فشل نسخ الصورة: {$imageName}"
    );

    continue;
}

                DB::table('property_images')->insert([
                    'property_id' => $property->id,
                    'image_path' => $destination,
                    'is_main' => $index === 0,
                    'sort_order' => $index + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $this->command?->line(
                "تمت إضافة صور للعقار رقم {$property->id}."
            );
        }

        $this->command?->info(
            'تم ربط الصور بجميع العقارات بنجاح.'
        );
    }
}