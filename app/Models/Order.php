<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'order_no',
        'customer_id',
        'status',
        'order_date',
        'is_credit',
        'credit_days',
        'due_date',
        'po_number',
        'notes',
        'created_by',
    'sold_by_user_id',
    ];

    protected $casts = [
        'order_date' => 'date',
        'due_date'   => 'date',
        'is_credit'  => 'boolean',
        'credit_days'=> 'integer',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function lines(): HasMany
    {
        return $this->hasMany(OrderLine::class, 'order_id');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(OrderExpense::class, 'order_id');
    }
    
    public function soldBy()
{
    return $this->belongsTo(User::class, 'sold_by_user_id');
}

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Helpers (حسابات سريعة) - اختيارية ومش بتعدل DB
     */
    public function getSalesTotalAttribute(): float
    {
        return (float) $this->lines()->sum('line_total');
    }

    public function getCogsTotalAttribute(): float
    {
        // COGS = sum(qty * cost_snapshot)
        return (float) $this->lines()
            ->selectRaw('COALESCE(SUM(qty * cost_snapshot),0) as total')
            ->value('total');
    }

    public function getDirectExpensesTotalAttribute(): float
    {
        return (float) $this->expenses()->sum('amount');
    }

    public function getProfitAttribute(): float
    {
        return $this->sales_total - $this->cogs_total - $this->direct_expenses_total;
    }

    public function dailyEntries()
{
    return $this->hasMany(\App\Models\DailyEntry::class, 'order_id');
}




public function payments() { return $this->hasMany(Payment::class, 'order_id'); }

public function tasks()
{
    return $this->hasMany(Task::class, 'related_id')
        ->where('related_type', 'order');
}

public function stockMovements()
{
    return $this->hasMany(StockMovement::class, 'source_id')
        ->where('source_type', 'order');
}





public function getSubtotalAttribute(): float
{
    return (float) $this->lines()->sum('subtotal');
}

public function getVatTotalAttribute(): float
{
    return (float) $this->lines()->sum('vat_amount');
}



public function quotations()
{
    return $this->hasMany(Quotation::class, 'order_id');
}
}