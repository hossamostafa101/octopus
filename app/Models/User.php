<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [ 
        'name',
        'username',
        'email',
        'password',
        'type',
        'title',
        'coins',
        'is_admin',
        'nid_image',
        'license_image',
        'phone',
        'accept_gdpr',   
        'accept_terms',  
        'marketing_opt_in',
         'status',       // ✅ مهم
        'approved_at', 
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

  

    public function getJWTIdentifier()
    {
      return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
      return [
        'email'=>$this->email,
        'name'=>$this->name
      ];
    }
    public function isAdmin()
{
    return $this->is_admin;
}


    public const TYPE_VENDOR = 'vendor';
    public const TYPE_DRIVER = 'driver';

    // علاقات
    public function driverProfile()
    {
        return $this->hasOne(DriverProfile::class);
    }

  public function vendorProfile()
{
    return $this->hasOne(VendorProfile::class, 'user_id');
}

public function employeeProfile()
{
    return $this->hasOne(Employee::class);
}



    public function vendor()
    {
        return $this->hasOne(VendorProfile::class);
    }
    
    // Scopes
    public function scopeDrivers($query)
    {
        return $query->where('type', self::TYPE_DRIVER);
    }

    public function scopeVendors($query)
    {
        return $query->where('type', self::TYPE_VENDOR);
    }






    public function createdInvestors() { return $this->hasMany(\App\Models\Investor::class, 'created_by'); }
public function createdInvestments() { return $this->hasMany(\App\Models\Investment::class, 'created_by'); }
public function createdDeals() { return $this->hasMany(\App\Models\Deal::class, 'created_by'); }
public function createdTransactions() { return $this->hasMany(\App\Models\Transaction::class, 'created_by'); }
public function createdReturns() { return $this->hasMany(\App\Models\ReturnPayment::class, 'created_by'); }
public function approvedReturns() { return $this->hasMany(\App\Models\ReturnPayment::class, 'approved_by'); }

  }
