<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'account_id', 'payment_date', 'amount', 'method', 'notes', 'created_by'
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    // استرجاع المدفوعات المرتبطة بالطلبية وحساب إجمالي المدفوعات
    public function scopeTotalAmountForOrder($query, $orderId)
    {
        return $query->where('order_id', $orderId)->sum('amount');
    }
}