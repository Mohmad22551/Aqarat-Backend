<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Property extends Model
{
    use HasFactory;

    protected $table = 'properties';

    protected $fillable = [
        'user_id',
        'status',
        'approval_status',
        'type',
        'purpose',
        'address',
        'city',
        'price',
        'currency',
        'area',
        'rooms',
        'bathrooms',
        'floors',
        'description',
        'rent_period',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'area' => 'integer',
        'rooms' => 'integer',
        'bathrooms' => 'integer',
        'floors' => 'integer',
    ];

    /**
     * مالك العقار.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    /**
     * اسم بديل لعلاقة مالك العقار.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    /**
     * جميع صور العقار، الرئيسية أولًا.
     */
    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)
            ->orderByDesc('is_main')
            ->orderBy('sort_order');
    }

    /**
     * الصورة الرئيسية للعقار.
     */
    public function mainImage(): HasOne
    {
        return $this->hasOne(PropertyImage::class)
            ->where('is_main', true);
    }
    public function maintenanceRequests()
{
    return $this->hasMany(
        \App\Models\MaintenanceRequest::class
    );
}
}