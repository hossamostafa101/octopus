<?php

namespace App\Services\Accounting;

use App\Models\Customer;
use App\Models\DailyEntry;
use App\Models\Supplier;

class PartyBalanceService
{
    public function syncFromDailyEntry(DailyEntry $entry): void
    {
        if ($entry->customer_id) {
            $this->recalculateCustomerBalance($entry->customer_id);
        }

        if ($entry->supplier_id) {
            $this->recalculateSupplierBalance($entry->supplier_id);
        }
    }

    public function recalculateCustomerBalance(int $customerId): void
    {
        $customer = Customer::find($customerId);

        if (!$customer) {
            return;
        }

        $opening = (float) $customer->opening_balance;

        $debit = DailyEntry::query()
            ->where('customer_id', $customerId)
            ->whereIn('kind', ['sale'])
            ->sum('total_amount');

        $credit = DailyEntry::query()
            ->where('customer_id', $customerId)
            ->whereIn('kind', ['sale_collection', 'customer_payment', 'sales_return'])
            ->sum('total_amount');

        $customer->update([
            'current_balance' => $opening + $debit - $credit,
        ]);
    }

    public function recalculateSupplierBalance(int $supplierId): void
    {
        $supplier = Supplier::find($supplierId);

        if (!$supplier) {
            return;
        }

        $opening = (float) $supplier->opening_balance;

        $credit = DailyEntry::query()
            ->where('supplier_id', $supplierId)
            ->whereIn('kind', ['purchase'])
            ->sum('total_amount');

        $debit = DailyEntry::query()
            ->where('supplier_id', $supplierId)
            ->whereIn('kind', ['supplier_payment', 'purchase_return'])
            ->sum('total_amount');

        $supplier->update([
            'current_balance' => $opening + $credit - $debit,
        ]);
    }
}