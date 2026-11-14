<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
        protected $fillable = [
            'property_id',
            'user_id',
            'rental_details',
            'financial_terms',
            'start_date',
            'end_date',
            'status',
        ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
    public function invoices(): HasMany
{
    return $this->hasMany(Invoice::class);
}
}
