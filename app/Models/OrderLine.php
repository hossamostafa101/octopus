<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderLine extends Model
{
    protected $table = 'order_lines';

    protected $fillable = [
        'order_id',
        'item_id',
        'qty',
        'unit_price',
        'discount',
        'cost_snapshot',
        'line_total',

        'expected_cost',
'expected_sell_price',
'approved_cost',
'approved_sell_price',
'purchased_qty',
'delivered_qty',

'vat_percent',
'vat_amount',
'subtotal',
    ];

    protected $casts = [
    'qty'                 => 'decimal:3',
    'unit_price'          => 'decimal:2',
    'discount'            => 'decimal:2',
    'vat_percent'         => 'decimal:2',
    'vat_amount'          => 'decimal:2',
    'subtotal'            => 'decimal:2',
    'cost_snapshot'       => 'decimal:2',
    'line_total'          => 'decimal:2',
    'expected_cost'       => 'decimal:2',
    'expected_sell_price' => 'decimal:2',
    'approved_cost'       => 'decimal:2',
    'approved_sell_price' => 'decimal:2',
    'purchased_qty'       => 'decimal:3',
    'delivered_qty'       => 'decimal:3',
];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function dailyEntryItems()
{
    return $this->hasMany(DailyEntryItem::class, 'order_line_id');
}

public function getRemainingToPurchaseAttribute()
{
    return max(0, (float) $this->qty - (float) $this->purchased_qty);
}

public function getRemainingToDeliverAttribute()
{
    return max(0, (float) $this->qty - (float) $this->delivered_qty);
}
}