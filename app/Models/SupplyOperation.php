<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplyOperation extends Model
{
    protected $fillable = [
        'code',
        'title',
        'customer_id',
        'assigned_employee_id',
        'status',
        'expected_sale_amount',
        'expected_cost_amount',
        'po_number',
        'po_file',
        'po_date',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'po_date' => 'date',
        'expected_sale_amount' => 'decimal:2',
        'expected_cost_amount' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function assignedEmployee()
    {
        return $this->belongsTo(Employee::class, 'assigned_employee_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function quotations()
    {
        return $this->hasMany(Quotation::class, 'operation_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'operation_id');
    }

    public function dailyEntries()
    {
        return $this->hasMany(DailyEntry::class, 'operation_id');
    }

    public function purchases()
    {
        return $this->hasMany(DailyEntry::class, 'operation_id')
            ->where('kind', 'purchase');
    }

    public function sales()
    {
        return $this->hasMany(DailyEntry::class, 'operation_id')
            ->where('kind', 'sale');
    }

    public function expenses()
    {
        return $this->hasMany(DailyEntry::class, 'operation_id')
            ->where('kind', 'expense');
    }

    public function collections()
    {
        return $this->hasMany(DailyEntry::class, 'operation_id')
            ->whereIn('kind', ['sale_collection', 'customer_payment']);
    }

    public function supplierPayments()
    {
        return $this->hasMany(DailyEntry::class, 'operation_id')
            ->where('kind', 'supplier_payment');
    }

    public function deals()
    {
        return $this->hasMany(Deal::class, 'operation_id');
    }

    public function getTotalPurchasesAttribute()
    {
        return (float) $this->purchases()->sum('total_amount');
    }

    public function getTotalSalesAttribute()
    {
        return (float) $this->sales()->sum('total_amount');
    }

    public function getTotalExpensesAttribute()
    {
        return (float) $this->expenses()->sum('total_amount');
    }

    public function getTotalCollectionsAttribute()
    {
        return (float) $this->collections()->sum('total_amount');
    }

    public function getEstimatedProfitAttribute()
    {
        return $this->total_sales - $this->total_purchases - $this->total_expenses;
    }

    public function getRemainingToCollectAttribute()
    {
        return $this->total_sales - $this->total_collections;
    }

    public function getHasMissingPoAttribute()
    {
        return empty($this->po_number);
    }

    public function getHasPendingInvoiceAttribute()
    {
        return $this->dailyEntries()
            ->where('invoice_status', 'pending_invoice')
            ->exists();
    }
}