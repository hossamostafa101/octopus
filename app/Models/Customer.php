<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';

    protected $fillable = [
        'name',
        'contact_person',
        'phone',
        'email',
        'tax_id',
        'address',
        'notes',
        'opening_balance',
        'current_balance',
        'status',
        'created_by',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];

    public function dailyEntries()
    {
        return $this->hasMany(DailyEntry::class, 'customer_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function contacts()
{
    return $this->hasMany(CustomerContact::class);
}

public function assignedEmployee()
{
    return $this->belongsTo(Employee::class, 'assigned_employee_id');
}


public function supplyOperations()
{
    return $this->hasMany(SupplyOperation::class);
}
}
