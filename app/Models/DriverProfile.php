<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Support\Facades\Storage;

class DriverProfile extends Model
{
    protected $fillable = [
        'user_id',
        'vehicle_type',
        'plate_number',
        'area',
        'is_active',
        'status',
        'approved_at',
        'rejected_at',
        'rejection_reason',
        'photo_path',
        'driver_last_lat',
        'driver_last_lng',
        'driver_last_location_at',
    ];
    
    protected $casts = [
        'is_active'     => 'boolean',
        'approved_at'   => 'datetime',
        'rejected_at'   => 'datetime',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
        'driver_last_location_at' => 'datetime', 
    ];

    // لو حابب ينضاف تلقائيًا في toArray / JSON:
    protected $appends = ['photo_url'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // يخليك تقدر تستخدم $driverProfile->photo_url
    public function getPhotoUrlAttribute()
    {
        if (! $this->photo_path) {
            return null;
        }

        return Storage::disk('public')->url('app/public/'.$this->photo_path);
    }


    //     public function getPhotoUrlAttribute()
    // {
    //     if (! $this->photo_path) {
    //         return null;
    //     }

    //     // لو خزنتها زي ما في الكود الجديد (driver_avatars/...)
    //     if (Storage::disk('public')->exists($this->photo_path)) {
    //         return Storage::url($this->photo_path); // يعطيك /storage/driver_avatars/...
    //     }

    //     // fallback لو كانت متخزنة "app/public/..."
    //     $path = str_replace('app/public/', '', $this->photo_path);
    //     return asset('storage/' . $path);
    // }
}
