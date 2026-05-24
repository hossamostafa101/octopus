<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'items';

    protected $fillable = [
        'name',
        'sku',
        'unit',
        'category',
        'notes',
        'vat_percent',
        'is_vat_applicable',
        'created_by',
        'minimum_qty',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function dailyEntryItems()
    {
        return $this->hasMany(DailyEntryItem::class, 'item_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }



    

    public function stockMovements()
{
    return $this->hasMany(\App\Models\StockMovement::class);
}

public function getCurrentStockAttribute(): float
{
    $in = $this->stockMovements()->sum('qty_in');
    $out = $this->stockMovements()->sum('qty_out');
    return (float)$in - (float)$out;
}


public function suppliers()
{
    return $this->belongsToMany(Supplier::class, 'item_supplier')
        ->withPivot(['is_preferred', 'notes'])
        ->withTimestamps();
}

public function items()
{
    return $this->belongsToMany(Item::class, 'item_supplier')
        ->withPivot(['is_preferred', 'notes'])
        ->withTimestamps();
}
}
