<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. تشغيل ملف المستخدمين
        $this->call([
            UserSeeder::class,
        ]);

        if (Property::count() === 0) {
            
            $owner = User::where('email', 'owner@owner.com')->first();

            // إنشاء مجلد properties إذا لم يكن موجوداً
            if (!Storage::disk('public')->exists('properties')) {
                Storage::disk('public')->makeDirectory('properties');
            }

            $this->command->info('جاري إنشاء العقارات وتحميل صور عقارية احترافية...');

            // قائمة مخصصة تضم 20 صورة حقيقية لعقارات وفيلات
            $realEstateImages = [
                'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1583608205776-bfd35f0d9f83?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1600585154526-990dced4ea0d?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1600573472591-ee6b68d14c68?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1502672260266-1c1f5660a5ad?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1502005097973-6a7082348e28?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1460317442991-0ec209397118?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1605146769289-440113cc3d00?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?auto=format&fit=crop&w=800&q=80'
            ];

            // إنشاء 12 عقاراً
            Property::factory(12)->create([
                'user_id' => $owner->id
            ])->each(function ($property) use ($realEstateImages) {
                
                // إضافة صورتين لكل عقار
                for ($i = 0; $i < 2; $i++) {
                    
                    // اختيار رابط عشوائي من القائمة العقارية حصراً
                    $imageUrl = $realEstateImages[array_rand($realEstateImages)];
                    
                    $imageName = 'properties/' . Str::random(10) . '.jpg';
                    
                    // تحميل الصورة وحفظها
                    $imageContents = file_get_contents($imageUrl);
                    Storage::disk('public')->put($imageName, $imageContents);

                    // ربطها بقاعدة البيانات
                    $property->images()->create([
                        'image_path' => $imageName,
                        'is_main' => $i === 0 ? true : false,
                    ]);
                }
            });
            
            $this->command->info('تم التنفيذ بنجاح! واجهات موقعك أصبحت جاهزة.');
        } else {
            $this->command->info('العقارات موجودة بالفعل.');
        }
    }
}