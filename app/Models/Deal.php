<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    protected $table = 'deals';

    protected $fillable = [
        'name','company_name','start_date','end_date','status','notes',
        'capital_used','profit_total','created_by',
    'deal_handler_user_id',
    'operation_id',
    ];

    protected $casts = [
        'capital_used' => 'decimal:2',
        'profit_total' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function fundings()
    {
        return $this->hasMany(DealFunding::class, 'deal_id');
    }

    public function investments()
    {
        return $this->belongsToMany(Investment::class, 'deal_fundings', 'deal_id', 'investment_id')
            ->withPivot(['amount_allocated','notes','created_by','created_at','updated_at']);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'deal_id');
    }

    public function dealHandler()
{
    return $this->belongsTo(User::class, 'deal_handler_user_id');
}

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function dailyEntries()
{
    return $this->hasMany(DailyEntry::class, 'deal_id');
}

public function operation()
{
    return $this->belongsTo(SupplyOperation::class, 'operation_id');
}
}
