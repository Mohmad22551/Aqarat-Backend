<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyImage extends Model
{
    protected $table = 'property_images';
    protected $fillable = [
        'property_id',
        'image_path',
        'is_main',
        'sort_order',
    ];


    public function property()
    {
        return $this->belongsTo(Property::class);
    }
    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }
}
