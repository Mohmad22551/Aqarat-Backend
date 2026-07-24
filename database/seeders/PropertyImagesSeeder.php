<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Property;
use Illuminate\Support\Facades\DB;

class PropertyImagesSeeder extends Seeder
{
    public function run(): void
    {
        $properties = Property::all();

        foreach ($properties as $property) {

            for ($i = 0; $i < rand(3, 5); $i++) {

                // صورة عشوائية عقارات من Unsplash
                $url = "https://source.unsplash.com/800x600/?house,apartment,real-estate";

                try {
                    $imageContent = Http::get($url)->body();

                    $fileName = 'properties/' . Str::uuid() . '.jpg';

                    Storage::disk('public')->put($fileName, $imageContent);

                    DB::table('property_images')->insert([
                        'property_id' => $property->id,
                        'image_path' => $fileName,
                        'is_main' => $i === 0,
                        'sort_order' => $i + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                } catch (\Exception $e) {
                    continue;
                }
            }
        }
    }
}