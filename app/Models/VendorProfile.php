<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class VendorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'owner_name',
        'business_name',
        'logo_path', 
        'pickup_address',
        'gate',
        'region_letter',
        'building_number',
        'notes',
        'lat',
        'lng',
        'status',
        'approved_at',
        'rejected_at',
        'rejection_reason',
    ];

    protected $appends = ['logo_url'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // public function orders(): HasMany
    // {
    //     return $this->hasMany(Order::class);
    // }
     public function orders()
    {
        return $this->hasMany(Order::class, 'vendor_id');
    }

    // public function getLogoUrlAttribute()
    // {
    //     if (!$this->logo_path) {
    //         return null;
    //     }
    //     return asset('storage/'.$this->logo_path);
    // }

     public function getLogoUrlAttribute()
    {
        if (! $this->logo_path) {
            return null;
        }

        if (Storage::disk('public')->exists($this->logo_path)) {
            return Storage::url($this->logo_path); // /storage/vendor_logos/...
        }

        // لو زمان كنت مخزن "app/public/..."
        $path = str_replace('app/public/', '', $this->logo_path);
        return asset('storage/' . $path);
    }
}
