<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    /**
     * رصيد المخزون لكل صنف
     */
    public function index(Request $request)
    {
        $q = trim((string)$request->get('q', ''));

        $items = Item::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%");
            })
            ->select(['id', 'name', 'avg_cost'])
            ->orderBy('name')
            ->paginate(25);

        // هنجمع أرصدة المخزون لكل العناصر الظاهرة بالصفحة (بدون تعقيد)
        $itemIds = $items->getCollection()->pluck('id')->all();

        $balances = StockMovement::query()
            ->whereIn('item_id', $itemIds)
            ->selectRaw('item_id, COALESCE(SUM(qty_in),0) as in_sum, COALESCE(SUM(qty_out),0) as out_sum')
            ->groupBy('item_id')
            ->get()
            ->keyBy('item_id');

        return view('admin.sections.inventory.index', compact('items', 'balances', 'q'));
    }

    /**
     * حركات المخزون
     */
    public function movements(Request $request)
    {
        $type = $request->get('type'); // optional
        $itemId = $request->get('item_id'); // optional

        $movements = StockMovement::with('item')
            ->when($type, fn($q) => $q->where('type', $type))
            ->when($itemId, fn($q) => $q->where('item_id', $itemId))
            ->orderByDesc('movement_date')
            ->orderByDesc('id')
            ->paginate(30);

        $items = Item::select(['id','name'])->orderBy('name')->get();

        $types = [
            'purchase_in' => 'شراء (دخول)',
            'sale_out'    => 'بيع (خروج)',
            'adjust_in'   => 'تسوية زيادة',
            'adjust_out'  => 'تسوية نقص',
            'return_in'   => 'مرتجع (دخول)',
            'return_out'  => 'مرتجع (خروج)',
        ];

        return view('admin.sections.inventory.movements', compact('movements', 'items', 'types', 'type', 'itemId'));
    }

    /**
     * تسوية / جرد
     * - direction: in / out
     * - qty
     * - unit_cost (اختياري للزيادة)
     */
    public function adjust(Request $request)
    {
        $request->validate([
            'item_id'       => 'required|exists:items,id',
            'movement_date' => 'required|date',
            'direction'     => 'required|in:in,out',
            'qty'           => 'required|numeric|min:0.001',
            'unit_cost'     => 'nullable|numeric|min:0',
            'notes'         => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $item = Item::lockForUpdate()->findOrFail($request->item_id);

            $qty = (float)$request->qty;
            $unitCost = $request->unit_cost !== null ? (float)$request->unit_cost : 0.0;

            $isIn = $request->direction === 'in';

            // سجل حركة المخزون
            StockMovement::create([
                'item_id'       => $item->id,
                'movement_date' => $request->movement_date,
                'type'          => $isIn ? 'adjust_in' : 'adjust_out',
                'qty_in'        => $isIn ? $qty : 0,
                'qty_out'       => $isIn ? 0 : $qty,
                'unit_cost'     => $unitCost,
                'notes'         => $request->notes,
                'created_by'    => Auth::id(),
            ]);

            // تحديث avg_cost فقط في حالة الزيادة ومع وجود unit_cost
            // (أبسط شيء: نخلي avg_cost يتساوى unit_cost لو كان 0 أو لو حبيت)
            if ($isIn && $unitCost > 0) {
                if ((float)$item->avg_cost <= 0) {
                    $item->avg_cost = $unitCost;
                    $item->save();
                }
                // لو عايز Average Cost حقيقي يتطلب رصيد سابق وتكلفة.. ده هنضيفه لاحقًا
            }

            DB::commit();

            return redirect()
                ->route('admin.inventory.index')
                ->with('success', 'تم تسجيل التسوية بنجاح');

        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}