<?php

namespace App\Services\Inventory;

use App\Models\DailyEntry;
use App\Models\StockMovement;

class InventoryService
{
    public function syncFromDailyEntry(DailyEntry $entry): void
    {
        // حذف أي حركة مخزون قديمة لنفس اليومية
        $this->deleteDailyEntryMovements($entry->id);

        if ($entry->kind === 'sale' && $entry->order_id) {
    return;
}

        // الحركات المالية فقط لا تؤثر على المخزون
        if (!in_array($entry->kind, [
            'sale',
            'purchase',
            'sales_return',
            'purchase_return',
        ])) {
            return;
        }

        $entry->loadMissing('items');

        foreach ($entry->items as $line) {
            if (!$line->item_id || $line->quantity <= 0) {
                continue;
            }

            $movementData = $this->buildMovementData($entry, $line);

            if (!$movementData) {
                continue;
            }

            StockMovement::create($movementData);
        }
    }

    public function deleteDailyEntryMovements(int $dailyEntryId): void
    {
        StockMovement::where('source_type', 'daily_entry')
            ->where('source_id', $dailyEntryId)
            ->delete();
    }

    protected function buildMovementData(DailyEntry $entry, $line): ?array
    {
        $qtyIn = 0;
        $qtyOut = 0;
        $type = null;

        if ($entry->kind === 'purchase') {
            $qtyIn = $line->quantity;
            $type = 'purchase_in';
        }

        if ($entry->kind === 'sale') {
            $qtyOut = $line->quantity;
            $type = 'sale_out';
        }

        if ($entry->kind === 'sales_return') {
            $qtyIn = $line->quantity;
            $type = 'sales_return_in';
        }

        if ($entry->kind === 'purchase_return') {
            $qtyOut = $line->quantity;
            $type = 'purchase_return_out';
        }

        if (!$type) {
            return null;
        }

        return [
            'item_id'       => $line->item_id,
            'movement_date' => $entry->entry_date,
            'type'          => $type,
            'qty_in'        => $qtyIn,
            'qty_out'       => $qtyOut,
            'unit_cost'     => $line->unit_price,
            'source_type'   => 'daily_entry',
            'source_id'     => $entry->id,
            'notes'         => $entry->description,
            'created_by'    => $entry->created_by,
        ];
    }
}