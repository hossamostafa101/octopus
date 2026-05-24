<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DealFunding extends Model
{
    protected $table = 'deal_fundings';

    protected $fillable = [
        'deal_id','investment_id','amount_allocated','notes','created_by',
    ];

    protected $casts = [
        'amount_allocated' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function deal()
    {
        return $this->belongsTo(Deal::class, 'deal_id');
    }

    public function investment()
    {
        return $this->belongsTo(Investment::class, 'investment_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
