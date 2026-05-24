<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'full_name','gender','birth_date','nationality',
        'phone','whatsapp','email',
        'id_type','id_number','id_expiry',
        'address','notes'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'id_expiry'  => 'date',
    ];

    // علاقات مستقبلية لو حبيت
    // public function bookings(){ ... }
}
