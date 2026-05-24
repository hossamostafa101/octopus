<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    protected $table = 'quotations';

    protected $fillable = [
        'quote_no','customer_id','quote_date','valid_until','status','notes','created_by',
    'quoted_by_user_id','order_id',
    ];

    protected $casts = [
        'quote_date' => 'date',
        'valid_until' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function lines()
    {
        return $this->hasMany(QuotationLine::class, 'quotation_id');
    }

    public function approvals()
    {
        return $this->hasMany(PriceApproval::class, 'quotation_id');
    }

    public function quotedBy()
{
    return $this->belongsTo(User::class, 'quoted_by_user_id');
}

public function creator()
{
    return $this->belongsTo(User::class, 'created_by');
}




    // إجمالي
    public function getTotalAttribute()
    {
        return (float) $this->lines()->sum('line_total');
    }



public function order()
{
    return $this->belongsTo(Order::class, 'order_id');
}
}