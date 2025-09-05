<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySalesCloseDetail extends Model
{
    protected $fillable = [
        'daily_sales_close_id',
        'product_name',
        'in_stock',
        'sold',
        'cost_price',
        'selling_price',
        'discount',
        'profit',
        'status',
    ];

    public function dailyClose()
    {
        // Explicitly specify foreign key to avoid query issues
        return $this->belongsTo(DailySalesClose::class, 'daily_sales_close_id', 'id');
    }
}
