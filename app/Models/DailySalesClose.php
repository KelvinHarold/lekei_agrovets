<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySalesClose extends Model
{
    protected $fillable = [
        'date', 'transactions_count', 'total_amount',
        'total_discount', 'total_profit',
    ];

    // ✅ Cast the 'date' column to Carbon
    protected $casts = [
        'date' => 'datetime',
    ];

    public function details()
{
    return $this->hasMany(DailySalesCloseDetail::class)
                ->orderByDesc('created_at'); // newest first
}

}
