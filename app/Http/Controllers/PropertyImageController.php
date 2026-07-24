<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\PropertyImage;

class PropertyImageController extends Controller
{
    public function destroy($propertyId, $imageId)
    {
        $property = Property::find($propertyId);
        $image = PropertyImage::find($imageId); // تعديل الاسم ليكون منطقياً

        if (!$property || !$image) {
            return redirect()->back()->with('error', 'خطأ في حذف الصورة.');
        }

        if (file_exists(public_path('images/properties/' . $image->filename))) {
            unlink(public_path('images/properties/' . $image->filename));
        }

        // حفظ حالة الصورة (هل هي رئيسية أم لا) قبل حذفها
        $isMain = $image->is_main; 
        
        $image->delete();

        // إذا كانت الصورة المحذوفة هي الرئيسية، اجعل أول صورة متبقية هي الرئيسية
        if ($isMain && $property->images()->count() > 0) {
            $property->images()->first()->update(['is_main' => 1]);
        } 
        // 💡 إغلاق قوس الـ if هنا، بحيث يكون الـ return خارجه!

        // هذا السطر سيعمل دائماً الآن ويعيدك لصفحة العقار
        return redirect()->route('properties.show', ['property' => $propertyId])
                         ->with('success', 'تم حذف الصورة بنجاح.');
    }

    public function setMainImage($propertyId, $imageId)
    {
        $property = Property::find($propertyId);
        $image = PropertyImage::find($imageId);

        if (!$property || !$image) {
            return redirect()->back()->with('error', 'خطأ في تعيين الصورة الرئيسية.'); 
        }

        // Reset all images to not main
        $property->images()->update(['is_main' => 0]);

        // Set the selected image as main
        $image->is_main = 1;
        $image->save();

        return redirect()->route('properties.show', ['property' => $propertyId])
                         ->with('success', 'الصورة الرئيسية تم تعيينها بنجاح.'); 
    }
}