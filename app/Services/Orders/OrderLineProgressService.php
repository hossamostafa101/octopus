<?php

namespace App\Services\Orders;

use App\Models\Order;
use App\Models\OrderLine;
use App\Models\DailyEntryItem;

class OrderLineProgressService
{
    public function recalculateOrder(Order $order): void
    {
        $order->loadMissing('lines');

        foreach ($order->lines as $line) {
            $this->recalculateLine($line);
        }
    }

    public function recalculateLine(OrderLine $line): void
    {
        $purchasedQty = DailyEntryItem::query()
            ->where('order_line_id', $line->id)
            ->whereHas('dailyEntry', function ($q) {
                $q->where('kind', 'purchase');
            })
            ->sum('quantity');

        $deliveredQty = DailyEntryItem::query()
            ->where('order_line_id', $line->id)
            ->whereHas('dailyEntry', function ($q) {
                $q->whereIn('kind', ['sale', 'sales_return']);
            })
            ->sum('quantity');

        $line->update([
            'purchased_qty' => $purchasedQty,
            'delivered_qty' => $deliveredQty,
        ]);
    }
}