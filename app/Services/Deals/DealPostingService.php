<?php
namespace App\Services\Deals;

use App\Models\DailyEntry;

class DealPostingService
{
    public function postFromDailyEntry(DailyEntry $entry): void
    {
        if (!$entry->deal_id) {
            return;
        }

        // هنا لاحقًا:
        // لو بيع مرتبط بصفقة واتحصل
        // نحسب نصيب المستثمر
    }
}