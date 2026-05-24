<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuotationLine extends Model
{
    protected $table = 'quotation_lines';

    protected $fillable = [
        'quotation_id','item_id','qty','unit_price','discount',
        'direct_cost','cost_snapshot','line_total'
    ];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function approvals()
    {
        return $this->hasMany(PriceApproval::class, 'quotation_line_id');
    }

    // السعر الأدنى المسموح: (cost_snapshot + direct_cost_per_unit) أو item.min_sale_price إن وجد أكبر
    public function getMinAllowedPriceAttribute()
    {
        $perUnitDirect = ($this->qty > 0) ? ((float)$this->direct_cost / (float)$this->qty) : 0;
        $costFloor = (float)$this->cost_snapshot + $perUnitDirect;

        $itemMin = (float)($this->item->min_sale_price ?? 0);

        return max($costFloor, $itemMin);
    }
}