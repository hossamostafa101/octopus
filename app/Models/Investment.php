<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Investment extends Model
{
    protected $table = 'investments';

    protected $fillable = [
        'investor_id',
        'amount_paid',
        'profit_mode',
        'profit_value',
        'expected_total_return',
        'status',
        'entry_date',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'profit_value' => 'decimal:4',
        'expected_total_return' => 'decimal:2',
        'entry_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function investor()
    {
        return $this->belongsTo(Investor::class, 'investor_id');
    }

    public function fundings()
    {
        return $this->hasMany(DealFunding::class, 'investment_id');
    }

    public function deals()
    {
        return $this->belongsToMany(Deal::class, 'deal_fundings', 'investment_id', 'deal_id')
            ->withPivot(['amount_allocated','notes','created_by','created_at','updated_at']);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'investment_id');
    }

    public function returns()
    {
        return $this->hasMany(ReturnPayment::class, 'investment_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Helper: حساب المتوقع لو profit_mode = percent
    public function calcExpectedTotal(): ?string
    {
        if ($this->profit_mode === 'percent') {
            $profit = (float)$this->amount_paid * ((float)$this->profit_value / 100);
            return number_format(((float)$this->amount_paid + $profit), 2, '.', '');
        }

        if ($this->profit_mode === 'fixed_amount') {
            return number_format(((float)$this->amount_paid + (float)$this->profit_value), 2, '.', '');
        }

        return $this->expected_total_return;
    }
}
