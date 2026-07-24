<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Property extends Model
{
    use HasFactory;
    protected $fillable = [
        // 'admin_id',
        'user_id',
        'type',
        'address',
        'price',
        'status',
        'description',
        'city',
        'area',
        'rooms',
        'bathrooms',
        'floors',
    ];
    protected $table = 'properties';
    protected $primaryKey = 'id';

    /**
     * Get the user (admin) that owns the property.
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
    public function images()
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order');
    }
    public function mainImage()
    {
        return $this->hasOne(PropertyImage::class)->where('is_main', true);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
