<?php

namespace App\Services\Accounting;

use App\Models\Account;
use App\Models\DailyEntry;

class AccountBalanceService
{
    public function syncFromDailyEntry(DailyEntry $entry): void
    {
        // مبدئيًا بنعيد حساب كل الحسابات المتأثرة من اليومية
        // عشان نتجنب مشكلة التعديل أو الحذف يعمل double count

        if (!$entry->account_id) {
            return;
        }

        $this->recalculateAccountBalance($entry->account_id);
    }

    public function recalculateAccountBalance(int $accountId): void
    {
        $account = Account::find($accountId);

        if (!$account) {
            return;
        }

        $opening = (float) $account->opening_balance;

        $in = DailyEntry::query()
            ->where('account_id', $accountId)
            ->where('is_credit', 0)
            ->whereIn('kind', [
                'sale',
                'sale_collection',
                'customer_payment',
                'investor_funding',
            ])
            ->sum('total_amount');

        $out = DailyEntry::query()
            ->where('account_id', $accountId)
            ->where('is_credit', 0)
            ->whereIn('kind', [
                'purchase',
                'expense',
                'supplier_payment',
                'investor_return',
                'purchase_return',
            ])
            ->sum('total_amount');

        $account->update([
            'current_balance' => $opening + $in - $out,
        ]);
    }
}