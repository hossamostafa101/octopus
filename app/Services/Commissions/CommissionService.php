<?php

namespace App\Services\Commissions;

use App\Models\DailyEntry;

class CommissionService
{
    public function postFromDailyEntry(DailyEntry $entry): void
    {
        if (!in_array($entry->kind, ['sale', 'sale_collection'])) {
            return;
        }

        // لا نحسب عمولات نهائيًا الآن
        // بس نجهز المكان
        // لاحقًا هنضيف جدول employee_commissions
    }
}