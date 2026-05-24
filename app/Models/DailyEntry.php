<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyEntry extends Model
{
    protected $table = 'daily_entries';

    protected $fillable = [
        'entry_date',
        'kind',
        'description',
        'customer_id',
        'supplier_id',
        'deal_id',
        'account_id',
        'amount',
        'vat_amount',
        'total_amount',
        'payment_method',
        'is_credit',
        'due_date',
        'is_collected',
        'collected_at',
        'internal_ref',
        'notes',
        'created_by',
        'order_id',
        'source_type'.
        'source_id',

    ];

    protected $casts = [
        'entry_date'   => 'date',
        'due_date'     => 'date',
        'collected_at' => 'date',

        'amount'       => 'decimal:2',
        'vat_amount'   => 'decimal:2',
        'total_amount' => 'decimal:2',

        'is_credit'    => 'boolean',
        'is_collected' => 'boolean',

        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    // علاقات

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function deal()
    {
        return $this->belongsTo(Deal::class, 'deal_id');
    }

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function items()
    {
        return $this->hasMany(DailyEntryItem::class, 'daily_entry_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class, 'entity_id')
            ->where('entity_type', 'daily_entry');
    }

    public function order()
{
    return $this->belongsTo(\App\Models\Order::class, 'order_id');
}


public function sellerEmployee()
{
    return $this->belongsTo(Employee::class, 'seller_employee_id');
}

public function quotationEmployee()
{
    return $this->belongsTo(Employee::class, 'quotation_employee_id');
}
}
