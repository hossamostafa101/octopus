<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'employee_code',
        'full_name',
        'job_title',
        'department',
        'phone',
        'email',
        'national_id',
        'hire_date',
        'salary_type',
        'basic_salary',
        'commission_type',
        'commission_value',
        'status',
        'address',
        'notes',
        'created_by',
        'operation_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'hire_date' => 'date',
        'basic_salary' => 'decimal:2',
        'commission_value' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function customers()
    {
        return $this->hasMany(Customer::class, 'assigned_employee_id');
    }


    public function operation()
{
    return $this->belongsTo(SupplyOperation::class, 'operation_id');
}
}
