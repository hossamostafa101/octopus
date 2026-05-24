<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyEntryItem extends Model
{
    protected $table = 'daily_entry_items';

    protected $fillable = [
        'daily_entry_id',
    'order_line_id',
        'item_id',
        'description',
        'quantity',
        'unit',
        'unit_price',
            'vat_percent',
    'vat_amount',
        'line_total',
    ];

   protected $casts = [
    'quantity'    => 'decimal:3',
    'unit_price'  => 'decimal:4',
    'vat_percent' => 'decimal:2',
    'vat_amount'  => 'decimal:2',
    'line_total'  => 'decimal:2',
    'created_at'  => 'datetime',
    'updated_at'  => 'datetime',
];

    public function dailyEntry()
    {
        return $this->belongsTo(DailyEntry::class, 'daily_entry_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function orderLine()
{
    return $this->belongsTo(OrderLine::class, 'order_line_id');
}
}
