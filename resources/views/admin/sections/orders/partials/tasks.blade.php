<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0">تاسكات الطلبية</h6>

    <a href="{{ route('admin.tasks.create', ['related_type' => 'order', 'related_id' => $order->id]) }}"
       class="btn btn-sm btn-primary">
        + إضافة تاسك
    </a>
</div>

<form action="{{ route('admin.tasks.store') }}" method="POST" class="row g-2 mb-3">
    @csrf

    <input type="hidden" name="related_type" value="order">
    <input type="hidden" name="related_id" value="{{ $order->id }}">

    <div class="col-md-3">
        <input type="text" name="title" class="form-control" placeholder="عنوان التاسك" required>
    </div>

    <div class="col-md-2">
        <select name="type" class="form-control" required>
            <option value="buy">شراء</option>
            <option value="price_check">استعلام سعر</option>
            <option value="quotation">عرض سعر</option>
            <option value="invoice">فاتورة</option>
            <option value="delivery">تسليم</option>
            <option value="other">أخرى</option>
        </select>
    </div>

    <div class="col-md-3">
        <select name="assigned_to" class="form-control">
            <option value="">-- تعيين لموظف --</option>
            @foreach(\App\Models\User::orderBy('name')->get() as $u)
                <option value="{{ $u->id }}">{{ $u->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <input type="date" name="due_date" class="form-control">
    </div>

    <div class="col-md-2">
        <button class="btn btn-success w-100">إرسال</button>
    </div>

    <div class="col-12">
        <textarea name="description" class="form-control" placeholder="تفاصيل اختيارية"></textarea>
    </div>
</form>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>العنوان</th>
            <th>النوع</th>
            <th>الموظف</th>
            <th>الحالة</th>
            <th>الاستحقاق</th>
            <th>إجراء</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tasks as $t)
            <tr>
                <td>{{ $t->title }}</td>
                <td>{{ $t->type }}</td>
                <td>{{ $t->assignee->name ?? '-' }}</td>
                <td>{{ $t->status }}</td>
                <td>{{ $t->due_date ?? '-' }}</td>
                <td>
                    <a class="btn btn-sm btn-info" href="{{ route('admin.tasks.show', $t->id) }}">
                        عرض
                    </a>

                    <a class="btn btn-sm btn-warning" href="{{ route('admin.tasks.edit', $t->id) }}">
                        تعديل
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">لا توجد تاسكات لهذه الطلبية</td>
            </tr>
        @endforelse
    </tbody>
</table>