<?php

namespace App\Services;

use App\Models\DailyEntry;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function getAvailableQty(int $itemId): float
    {
        $in = StockMovement::where('item_id', $itemId)->sum('qty_in');
        $out = StockMovement::where('item_id', $itemId)->sum('qty_out');

        return (float) $in - (float) $out;
    }

    public function ensureCanSell(int $itemId, float $qty, ?int $ignoreDailyEntryId = null): void
    {
        $available = $this->getAvailableQty($itemId);

        // لو بنعدل نفس الحركة، نسترجع كمياتها القديمة مؤقتًا
        if ($ignoreDailyEntryId) {
            $oldOut = StockMovement::where('item_id', $itemId)
                ->where('source_type', DailyEntry::class)
                ->where('source_id', $ignoreDailyEntryId)
                ->sum('qty_out');

            $oldIn = StockMovement::where('item_id', $itemId)
                ->where('source_type', DailyEntry::class)
                ->where('source_id', $ignoreDailyEntryId)
                ->sum('qty_in');

            $available += ((float) $oldOut - (float) $oldIn);
        }

        if ($qty > $available) {
            $item = Item::find($itemId);

            throw ValidationException::withMessages([
                'items' => 'الكمية المطلوبة للصنف "' . ($item?->name ?? $itemId) . '" أكبر من المتاح في المخزون. المتاح: ' . number_format($available, 3),
            ]);
        }
    }

    public function postDailyEntry(DailyEntry $dailyEntry): void
    {
        $dailyEntry->loadMissing('items');

        foreach ($dailyEntry->items as $line) {
            if (!$line->item_id || $line->qty <= 0) {
                continue;
            }

            if ($dailyEntry->kind === 'purchase') {
                StockMovement::create([
                    'item_id'       => $line->item_id,
                    'movement_date' => $dailyEntry->entry_date,
                    'type'          => 'purchase_in',
                    'qty_in'        => $line->qty,
                    'qty_out'       => 0,
                    'unit_cost'     => $line->unit_price,
                    'source_type'   => DailyEntry::class,
                    'source_id'     => $dailyEntry->id,
                    'notes'         => $dailyEntry->description,
                    'created_by'    => Auth::id(),
                ]);
            }

            if ($dailyEntry->kind === 'sale') {
                $this->ensureCanSell((int) $line->item_id, (float) $line->qty);

                StockMovement::create([
                    'item_id'       => $line->item_id,
                    'movement_date' => $dailyEntry->entry_date,
                    'type'          => 'sale_out',
                    'qty_in'        => 0,
                    'qty_out'       => $line->qty,
                    'unit_cost'     => $line->unit_price,
                    'source_type'   => DailyEntry::class,
                    'source_id'     => $dailyEntry->id,
                    'notes'         => $dailyEntry->description,
                    'created_by'    => Auth::id(),
                ]);
            }
        }
    }

    public function syncDailyEntry(DailyEntry $dailyEntry): void
    {
        $dailyEntry->loadMissing('items');

        // أولًا امسح الحركات القديمة المرتبطة بالحركة
        StockMovement::where('source_type', DailyEntry::class)
            ->where('source_id', $dailyEntry->id)
            ->delete();

        // بعدين أعد الإنشاء
        foreach ($dailyEntry->items as $line) {
            if (!$line->item_id || $line->qty <= 0) {
                continue;
            }

            if ($dailyEntry->kind === 'purchase') {
                StockMovement::create([
                    'item_id'       => $line->item_id,
                    'movement_date' => $dailyEntry->entry_date,
                    'type'          => 'purchase_in',
                    'qty_in'        => $line->qty,
                    'qty_out'       => 0,
                    'unit_cost'     => $line->unit_price,
                    'source_type'   => DailyEntry::class,
                    'source_id'     => $dailyEntry->id,
                    'notes'         => $dailyEntry->description,
                    'created_by'    => Auth::id(),
                ]);
            }

            if ($dailyEntry->kind === 'sale') {
                $this->ensureCanSell((int) $line->item_id, (float) $line->qty, $dailyEntry->id);

                StockMovement::create([
                    'item_id'       => $line->item_id,
                    'movement_date' => $dailyEntry->entry_date,
                    'type'          => 'sale_out',
                    'qty_in'        => 0,
                    'qty_out'       => $line->qty,
                    'unit_cost'     => $line->unit_price,
                    'source_type'   => DailyEntry::class,
                    'source_id'     => $dailyEntry->id,
                    'notes'         => $dailyEntry->description,
                    'created_by'    => Auth::id(),
                ]);
            }
        }
    }

    public function deleteDailyEntryMovements(int $dailyEntryId): void
    {
        StockMovement::where('source_type', DailyEntry::class)
            ->where('source_id', $dailyEntryId)
            ->delete();
    }
}