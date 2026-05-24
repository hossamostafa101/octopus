<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnPayment extends Model
{
    protected $table = 'returns';

    protected $fillable = [
        'investor_id',
        'investment_id',
        'capital_amount',
        'profit_amount',
        'return_date',
        'status',
        'approved_by',
        'approved_at',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'capital_amount' => 'decimal:2',
        'profit_amount' => 'decimal:2',
        'return_date' => 'datetime',
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function investor()
    {
        return $this->belongsTo(Investor::class, 'investor_id');
    }

    public function investment()
    {
        return $this->belongsTo(Investment::class, 'investment_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
