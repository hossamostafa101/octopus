<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class StockMovement extends Model
{
    protected $table = 'stock_movements';

    protected $fillable = [
        'item_id',
        'movement_date',
        'type',
        'qty_in',
        'qty_out',
        'unit_cost',
        'source_type',
        'source_id',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'movement_date' => 'date',
        'qty_in'        => 'decimal:3',
        'qty_out'       => 'decimal:3',
        'unit_cost'     => 'decimal:2',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Optional: ربط الحركة بأي مصدر (Order أو DailyEntry...)
     * لو مش هتستخدمه دلوقتي، سيبه عادي.
     */
    public function source(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'source_type', 'source_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }



    public function dailyEntry()
{
    return $this->belongsTo(\App\Models\DailyEntry::class, 'source_id')
        ->where('source_type', 'daily_entry');
}
}