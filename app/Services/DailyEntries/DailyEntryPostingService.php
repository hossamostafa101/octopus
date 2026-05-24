<?php

namespace App\Services\DailyEntries;

use App\Models\DailyEntry;
use App\Services\Inventory\InventoryService;
use App\Services\Accounting\AccountBalanceService;
use App\Services\Accounting\PartyBalanceService;
use Illuminate\Support\Facades\DB;

class DailyEntryPostingService
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected AccountBalanceService $accountBalanceService,
        protected PartyBalanceService $partyBalanceService,
    ) {}

    public function post(DailyEntry $entry): void
    {
        DB::transaction(function () use ($entry) {
            $entry->load(['items', 'customer', 'supplier', 'account']);

            // 1. المخزون
            $this->inventoryService->syncFromDailyEntry($entry);

            // 2. الحسابات / البنك / الخزنة
            $this->accountBalanceService->syncFromDailyEntry($entry);

            // 3. أرصدة العميل والمورد
            $this->partyBalanceService->syncFromDailyEntry($entry);
        });
    }
}