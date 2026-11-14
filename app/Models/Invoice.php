<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'contract_id',
        'amount',
        'status',
        'payment_date',
    ];
    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];
    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }
}
