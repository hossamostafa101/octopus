<?php

use App\Http\Controllers\admin\AccountController;
use App\Http\Controllers\admin\AdminHomeController;
use App\Http\Controllers\admin\AdminNotifyController;
use App\Http\Controllers\admin\AttachmentController;
use App\Http\Controllers\admin\CustomerController;
use App\Http\Controllers\admin\DailyEntryController;
use App\Http\Controllers\admin\DealController;
use App\Http\Controllers\admin\DriverController;
use App\Http\Controllers\admin\DriverRequestController;
use App\Http\Controllers\admin\EmployeeController;
use App\Http\Controllers\admin\InvestmentController;
use App\Http\Controllers\admin\InvestorController;
use App\Http\Controllers\admin\ItemController;
use App\Http\Controllers\admin\OrderMonitorController;
use App\Http\Controllers\admin\PermissionController;
use App\Http\Controllers\admin\ReturnController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\SupplierController;
use App\Http\Controllers\admin\ThirdPartyController;
use App\Http\Controllers\admin\TransactionController;
use App\Http\Controllers\admin\VendorController;
use App\Http\Controllers\admin\VendorRequestController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\OrderExpenseController;
use App\Http\Controllers\admin\InventoryController;
use App\Http\Controllers\admin\PaymentController;
use App\Http\Controllers\admin\PriceApprovalController;
use App\Http\Controllers\admin\QuotationController;
use App\Http\Controllers\admin\TaskController;
use App\Http\Controllers\admin\ReportController;
use App\Http\Controllers\admin\SupplyOperationController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;



Route::middleware('auth')->group(function () {});


Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', function () {
        return view('admin.login');
    })->name('login');

    Route::post('/loginPost', [AdminHomeController::class, 'login'])->name('login.post');

    Route::middleware('is_admin')->group(function () {
        // لوحة التحكم
        Route::get('/', [AdminHomeController::class, 'index'])
            ->name('dashboard');


        /**
         * =========================
         * Trading Core
         * الموردين / العملاء / الأصناف / اليومية / الحسابات
         * =========================
         */

        // الموردين
        Route::resource('suppliers', SupplierController::class);
        // كشف حساب مورد (اختياري – لما تعمله)
        Route::get('suppliers/{supplier}/statement', [SupplierController::class, 'statement'])
            ->name('suppliers.statement');
        // ->middleware('permission:manage_suppliers');

        // العملاء / الشركات
        Route::resource('customers', CustomerController::class);
        // كشف حساب عميل (اختياري)
        Route::get('customers/{customer}/statement', [CustomerController::class, 'statement'])
            ->name('customers.statement');
        // ->middleware('permission:manage_customers');

        // الأصناف
        Route::resource('items', ItemController::class);
        // ->middleware('permission:manage_items');

        // الحسابات (بنك / خزنة / عهدة...)
        Route::resource('accounts', AccountController::class);
        // ->middleware('permission:manage_accounts');
        Route::get('accounts/{account}/statement', [AccountController::class, 'statement'])
            ->name('accounts.statement');

        // اليومية (بيع / شراء / مصروفات...):
        Route::resource('daily_entries', DailyEntryController::class);
        // تقرير / ملخص اليومية (مثلاً حسب الفترة)
        Route::get('daily-entries/report', [DailyEntryController::class, 'report'])
            ->name('daily_entries.report');
    // ->middleware('permission:view_reports');







    /**
 * =========================
 * Supply Operations
 * عمليات التوريد
 * =========================
 */
Route::resource('supply-operations', SupplyOperationController::class)
    ->parameters(['supply-operations' => 'operation'])
    ->names('supply_operations');

Route::get('supply-operations/{supply_operation}/timeline', [SupplyOperationController::class, 'timeline'])
    ->name('supply_operations.timeline');

Route::get('supply-operations/{supply_operation}/financial-summary', [SupplyOperationController::class, 'financialSummary'])
    ->name('supply_operations.financial_summary');

Route::post('supply-operations/{supply_operation}/close', [SupplyOperationController::class, 'close'])
    ->name('supply_operations.close');

Route::post('supply-operations/{supply_operation}/reopen', [SupplyOperationController::class, 'reopen'])
    ->name('supply_operations.reopen');





        /**
         * =========================
         * Orders (طلبات التوريد)
         * =========================
         */
        Route::resource('orders', OrderController::class);

        // مصاريف الطلبية
        Route::post('orders/{order}/expenses', [OrderExpenseController::class, 'store'])
            ->name('orders.expenses.store');

        Route::delete('orders/{order}/expenses/{expense}', [OrderExpenseController::class, 'destroy'])
            ->name('orders.expenses.destroy');

        // ربح الطلبية
        Route::get('orders/{order}/profit', [OrderController::class, 'profit'])
            ->name('orders.profit');


        Route::post('orders/{order}/deliver', [OrderController::class, 'deliver'])
            ->name('orders.deliver');


            Route::post('orders/{order}/create-sale-entry', [OrderController::class, 'createSaleEntry'])
    ->name('orders.create_sale_entry');

    Route::post('orders/{order}/create-collection-entry', [OrderController::class, 'createCollectionEntry'])
    ->name('orders.create_collection_entry');

        /**
         * =========================
         * Inventory (المخزون)
         * =========================
         */

        // رصيد المخزون
        Route::get('inventory', [InventoryController::class, 'index'])
            ->name('inventory.index');

        // حركات المخزون
        Route::get('inventory/movements', [InventoryController::class, 'movements'])
            ->name('inventory.movements');

        // تسوية / جرد
        Route::post('inventory/adjustments', [InventoryController::class, 'adjust'])
            ->name('inventory.adjustments');


        /**
         * =========================
         * Tasks (تاسكات الموظفين)
         * =========================
         */

        Route::resource('employees', EmployeeController::class)
            ->names('employees');


        Route::resource('tasks', TaskController::class);

        // تاسكاتي
        Route::get('my-tasks', [TaskController::class, 'myTasks'])
            ->name('my-tasks');



        Route::post('tasks/{task}/timeline', [TaskController::class, 'addTimelineItem'])
            ->name('tasks.timeline.add');

        Route::post('tasks/{task}/timeline/{item}/complete', [TaskController::class, 'completeTimelineItem'])
            ->name('tasks.timeline.complete');

        Route::post('tasks/{task}/timeline/{item}/reopen', [TaskController::class, 'reopenTimelineItem'])
            ->name('tasks.timeline.reopen');


        /**
         * =========================
         * Reports
         * =========================
         */

        // تحليل عام (مبيعات / أرباح)
        Route::get('reports/analysis', [ReportController::class, 'analysis'])
            ->name('reports.analysis');

        // الآجل والمتأخرات
        Route::get('reports/aging', [ReportController::class, 'aging'])
            ->name('reports.aging');

        // تحميل المصروفات العامة
        Route::get('reports/overhead', [ReportController::class, 'overhead'])
            ->name('reports.overhead');

        // تقرير أرباح الطلبيات
        Route::get('reports/orders-profit', [ReportController::class, 'ordersProfit'])
            ->name('reports.orders_profit');






        Route::resource('quotations', QuotationController::class);

        // طلب موافقة للسعر
        Route::post('quotations/{quotation}/lines/{line}/request-approval', [QuotationController::class, 'requestApproval'])
            ->name('quotations.lines.requestApproval');

        // اعتماد/رفض موافقة (للأدمن)
        Route::post('price-approvals/{approval}/approve', [PriceApprovalController::class, 'approve'])
            ->name('price_approvals.approve');

        Route::post('price-approvals/{approval}/reject', [PriceApprovalController::class, 'reject'])
            ->name('price_approvals.reject');

        // تحويل عرض سعر إلى Order
        Route::post('quotations/{quotation}/convert', [QuotationController::class, 'convertToOrder'])
            ->name('quotations.convert');





        // مسار إدارة المدفوعات
        Route::resource('payments', PaymentController::class);

        // إضافة الدفع للطلبية
        Route::post('orders/{order}/add-payment', [PaymentController::class, 'addPayment'])
            ->name('orders.addPayment');


        /**
         * =========================
         * Investors CRUD
         * إدارة المستثمرين
         * =========================
         */

        // 👈 أولاً: راوت الـ print و الـ csv
        Route::get('investors/print', [InvestorController::class, 'print'])
            ->name('investors.print');

        Route::get('investors/export/csv', [InvestorController::class, 'exportCsv'])
            ->name('investors.exportCsv');

        Route::resource('investors', InvestorController::class);
        // ->middleware('permission:manage_investors');

        // Investor relationships
        Route::get('investors/{investor}/investments', [InvestorController::class, 'investments'])
            ->name('investors.investments');
        // ->middleware('permission:manage_investors');

        Route::get('investors/{investor}/transactions', [InvestorController::class, 'transactions'])
            ->name('investors.transactions');
        // ->middleware('permission:manage_transactions');

        Route::get('investors/{investor}/returns', [InvestorController::class, 'returns'])
            ->name('investors.returns');
        // ->middleware('permission:manage_transactions');

        Route::get('investors/{investor}/statement', [InvestorController::class, 'statement'])
            ->name('investors.statement');
    // ->middleware('permission:view_reports');



        /**
         * =========================
         * Investments CRUD
         * =========================
         */
        Route::resource('investments', InvestmentController::class);
        // ->middleware('permission:manage_investments');

        // Investment relationships
        Route::get('investments/{investment}/deals', [InvestmentController::class, 'deals'])
            ->name('investments.deals');
        // ->middleware('permission:manage_investments');

        Route::get('investments/{investment}/transactions', [InvestmentController::class, 'transactions'])
            ->name('investments.transactions');
        // ->middleware('permission:manage_transactions');

        // Create return for an investment (workflow)
        Route::get('investments/{investment}/returns/create', [ReturnController::class, 'createForInvestment'])
            ->name('investments.returns.create');
        // ->middleware('permission:manage_transactions');

        Route::post('investments/{investment}/returns', [ReturnController::class, 'storeForInvestment'])
            ->name('investments.returns.store');
    // ->middleware('permission:manage_transactions');



        /**
         * =========================
         * Deals CRUD
         * =========================
         */
        Route::resource('deals', DealController::class);
        // ->middleware('permission:manage_investments');

        // Deal relationships
        Route::get('deals/{deal}/fundings', [DealController::class, 'fundings'])
            ->name('deals.fundings');
        // ->middleware('permission:manage_investments');

        Route::get('deals/{deal}/transactions', [DealController::class, 'transactions'])
            ->name('deals.transactions');
    // ->middleware('permission:manage_transactions');

        /**
         * Allocate investment money to a deal (pivot: deal_fundings)
         */
        Route::post('deals/{deal}/allocate', [DealController::class, 'allocateFunding'])
            ->name('deals.allocate');
        // ->middleware('permission:manage_investments');

        Route::delete('deals/{deal}/allocate/{funding}', [DealController::class, 'removeFunding'])
            ->name('deals.allocate.remove');
    // ->middleware('permission:manage_investments');

        /**
         * Deal profit registration (creates transaction type: deal_profit)
         */
        Route::post('deals/{deal}/profit', [DealController::class, 'addProfit'])
            ->name('deals.profit');
    // ->middleware('permission:manage_transactions');

        /**
         * Profit distribution (optional advanced): distribute profit to linked investments
         */
        Route::post('deals/{deal}/distribute-profit', [DealController::class, 'distributeProfit'])
            ->name('deals.distribute_profit');
    // ->middleware('permission:manage_transactions');



        /**
         * =========================
         * Transactions CRUD (optional)
         * الحركات المالية (جانب الاستثمار)
         * =========================
         */
        Route::resource('transactions', TransactionController::class)
            ->only(['index', 'show', 'create', 'store']);
        // ->middleware('permission:manage_transactions');

        // إنشاء تسوية يدوية
        Route::get('transactions/adjustments/create', [TransactionController::class, 'createAdjustment'])
            ->name('transactions.adjustments.create');
        // ->middleware('permission:manage_transactions');

        // حفظ تسوية يدوية
        Route::post('transactions/adjustments', [TransactionController::class, 'storeAdjustment'])
            ->name('transactions.adjustments.store');
        // ->middleware('permission:manage_transactions');

        // حذف تسوية (فقط لو type = adjustment)
        Route::delete('transactions/{transaction}', [TransactionController::class, 'destroy'])
            ->name('transactions.destroy');
    // ->middleware('permission:manage_transactions');



        /**
         * =========================
         * Returns CRUD
         * =========================
         */
        Route::resource('returns', ReturnController::class)
            ->only(['index', 'show', 'create', 'store']);
        // ->middleware('permission:manage_transactions');

        // Approval flow (optional)
        Route::post('returns/{return}/approve', [ReturnController::class, 'approve'])
            ->name('returns.approve');
        // ->middleware('permission:approve_returns');

        Route::post('returns/{return}/reject', [ReturnController::class, 'reject'])
            ->name('returns.reject');
    // ->middleware('permission:approve_returns');


        /**
         * =========================
         * Attachments
         * =========================
         */
        Route::post('attachments', [AttachmentController::class, 'store'])
            ->name('attachments.store');
        // ->middleware('permission:manage_transactions');

        Route::delete('attachments/{attachment}', [AttachmentController::class, 'destroy'])
            ->name('attachments.destroy');
        // ->middleware('permission:manage_transactions');


        // الأدوار والصلاحيات
        Route::resource('permissions', PermissionController::class)->only(['index', 'create', 'store', 'destroy']);
        Route::resource('roles', RoleController::class);
    });
});

require __DIR__ . '/auth.php';
