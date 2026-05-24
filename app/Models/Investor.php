<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Investor extends Model
{
    protected $table = 'investors';

    protected $fillable = [
        'name','phone','email','national_id','address','notes','status','created_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function investments()
    {
        return $this->hasMany(Investment::class, 'investor_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'investor_id');
    }

    public function returns()
    {
        return $this->hasMany(ReturnPayment::class, 'investor_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
