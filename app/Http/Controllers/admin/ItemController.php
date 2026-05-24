<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\DailyEntryItem;
use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::query()->orderByDesc('id');

        if ($search = $request->get('q')) {
            $query->where(function ($q2) use ($search) {
                $q2->where('name', 'like', "%{$search}%")
                   ->orWhere('sku', 'like', "%{$search}%")
                   ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $items = $query->paginate(20);

        return view('admin.sections.items.index', compact('items'));
    }

    public function create()
    {
        $suppliers = Supplier::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.sections.items.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $data = $this->validateItem($request);

        $data['created_by'] = Auth::id();

        $item = Item::create($data);

        $item->suppliers()->sync($request->input('supplier_ids', []));

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'تم إضافة الصنف بنجاح');
    }

    public function show(Item $item)
    {
        $item->load('suppliers');

        return view('admin.sections.items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        $suppliers = Supplier::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        $item->load('suppliers');

        return view('admin.sections.items.edit', compact('item', 'suppliers'));
    }

    public function update(Request $request, Item $item)
    {
        $data = $this->validateItem($request);

        $item->update($data);

        $item->suppliers()->sync($request->input('supplier_ids', []));

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'تم تعديل بيانات الصنف بنجاح');
    }

    public function destroy(Item $item)
    {
        $hasLines = DailyEntryItem::where('item_id', $item->id)->exists();

        if ($hasLines) {
            return redirect()
                ->route('admin.items.index')
                ->with('error', 'لا يمكن حذف الصنف لوجود حركات مرتبطة به في اليومية');
        }

        $item->suppliers()->detach();
        $item->delete();

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'تم حذف الصنف بنجاح');
    }

    protected function validateItem(Request $request): array
    {
        $data = $request->validate([
            'name'              => ['required', 'string', 'max:255'],
            'sku'               => ['nullable', 'string', 'max:100'],
            'unit'              => ['nullable', 'string', 'max:30'],
            'category'          => ['nullable', 'string', 'max:100'],
            'is_vat_applicable' => ['required', 'boolean'],
            'vat_percent'       => ['nullable', 'numeric', 'min:0', 'max:100'],
            'notes'             => ['nullable', 'string'],

            'supplier_ids'      => ['nullable', 'array'],
            'supplier_ids.*'    => ['integer', 'exists:suppliers,id'],
        ]);

        $data['is_vat_applicable'] = (bool) $data['is_vat_applicable'];
        $data['vat_percent'] = $data['is_vat_applicable']
            ? (float) ($data['vat_percent'] ?? 14)
            : 0;

        return $data;
    }
}