<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $table = 'accounts';

    protected $fillable = [
        'name',
        'code',
        'type',
        'related_user_id',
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

    public function relatedUser()
    {
        // لو الحساب عهدة موظف
        return $this->belongsTo(User::class, 'related_user_id');
    }

    public function dailyEntries()
    {
        return $this->hasMany(DailyEntry::class, 'account_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'account_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
