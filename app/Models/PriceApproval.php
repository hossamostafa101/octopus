<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceApproval extends Model
{
    protected $table = 'price_approvals';

    protected $fillable = [
        'quotation_id','quotation_line_id',
        'requested_price','min_allowed_price',
        'status','requested_by','reviewed_by','reviewed_at','note'
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'requested_price' => 'decimal:2',
        'min_allowed_price' => 'decimal:2',
    ];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }

    public function line()
    {
        return $this->belongsTo(QuotationLine::class, 'quotation_line_id');
    }
}