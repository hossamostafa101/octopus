<?php

namespace App\Services\Accounting;

use App\Models\DailyEntry;

class TaxService
{
    public function postFromDailyEntry(DailyEntry $entry): void
    {
        // الآن مجرد placeholder
        // التقارير هتقرأ vat_amount / withholding_amount من daily_entries
        // لاحقًا ممكن نعمل tax_ledgers لو العميل طلب تقرير ضريبة مفصل.
    }
}