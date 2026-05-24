<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class VendorController extends Controller
{
    /**
     * عرض قائمة البائعين
     */
   public function index(Request $request)
{
    $query = VendorProfile::with('user');

    // 🔍 بحث عام (اسم/بريد/موبايل/نشاط/عنوان)
    if ($search = $request->get('search')) {
        $query->where(function ($q) use ($search) {
            $q->where('owner_name', 'like', "%{$search}%")
              ->orWhere('business_name', 'like', "%{$search}%")
              ->orWhere('pickup_address', 'like', "%{$search}%");
        })->orWhereHas('user', function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    // فلتر الحالة (pending / approved / rejected)
    if ($status = $request->get('status')) {
        $query->where('status', $status);
    }

    // فلتر حرف المنطقة
    if ($region = $request->get('region_letter')) {
        $query->where('region_letter', $region);
    }

    // فلتر رقم العمارة
    if ($building = $request->get('building_number')) {
        $query->where('building_number', $building);
    }

    // فلترة بتاريخ الإنشاء
    if ($dateFrom = $request->get('date_from')) {
        $query->whereDate('created_at', '>=', $dateFrom);
    }

    if ($dateTo = $request->get('date_to')) {
        $query->whereDate('created_at', '<=', $dateTo);
    }

    // ترتيب حسب اختيار المستخدم
    switch ($request->get('sort')) {
        case 'oldest':
            $query->orderBy('created_at', 'asc');
            break;
        case 'name':
            $query->orderBy('owner_name', 'asc'); // أو business_name حسب ما تحب
            break;
        case 'building':
            $query->orderBy('region_letter')
                  ->orderBy('building_number');
            break;
        case 'status':
            $query->orderBy('status')
                  ->orderBy('created_at', 'desc');
            break;
        default:
            $query->orderByDesc('id'); // latest
    }

    // فلاتر المناطق (للدروب داون)
    $regions = VendorProfile::select('region_letter')
        ->whereNotNull('region_letter')
        ->distinct()
        ->orderBy('region_letter')
        ->pluck('region_letter');

    $vendors = $query->paginate(20)->appends($request->query());

    return view('admin.sections.vendors.index', compact('vendors', 'regions'));
}


    /**
     * عرض فورم إضافة بائع جديد (User + Vendor معاً)
     */
    public function create()
    {
        // تقدر تبعت هنا أي Lists للـ selects (أبواب حدائق الأهرام، حروف المناطق.. إلخ)
        // $regionLetters = ['أ', 'ب', 'ج', 'د', 'هـ', 'و', 'ز', 'ح', 'ط', 'ي', 'ك', 'ل', 'م', 'ن', 'ر', 'س'];
        $regionLetters = [
            'أ',
    'ب',
    'ج',
    'د',
    'هـ',
    'و',
    'ز',
    'ح',
    'ط',
    'ك',
    'ل',
    'م',
    'ن',
    'س',
    'ع',
    'ص',
    'مساكن الظباط',
    // 'الإستثماري',
    'مساكن الشباب',
        ];

        return view('admin.sections.vendors.create', compact('regionLetters'));
    }

    /**
     * حفظ بائع جديد: إنشاء User + Vendor في نفس الوقت
     */
    public function store(Request $request)
{
    $rules = [
        // USER
        'user_name'   => 'required|string|max:255',  // صاحب النشاط
        'username'    => 'required|string|max:255|unique:users,username',
        'email'       => 'required|email|max:255|unique:users,email',
        'phone'       => 'nullable|string|max:255',
        'password'    => 'required|string|min:8|confirmed',

        // VENDOR PROFILE
        'vendor_name'     => 'required|string|max:255',  // اسم النشاط (المحل)
        'pickup_address'  => 'required|string|max:255',
        'gate'            => 'nullable|string|max:50',
        'region_letter'   => 'nullable|string|max:5',
        'building_number' => 'nullable|string|max:50',
        'notes'           => 'nullable|string',
        'section'         => 'nullable|string|max:50', // لو عندك عمود section

        // logo اختياري
        'logo'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ];

    $validated = $request->validate($rules);

    DB::beginTransaction();

    try {
        // 1) إنشاء المستخدم
        $user = User::create([
            'name'      => $validated['user_name'],          // صاحب النشاط
            'username'  => $validated['username'],
            'email'     => $validated['email'],
            'phone'     => $validated['phone'] ?? null,
            'password'  => Hash::make($validated['password']),
            'type'      => 'vendor',
            'title'     => $validated['vendor_name'],       // اسم المحل
            'is_admin'  => 0,
        ]);

        // 2) رفع اللوجو (اختياري)
        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('vendor_logos', 'public');
        }

        // 3) إنشاء VendorProfile مطابق للـ API
        VendorProfile::create([
            'user_id'        => $user->id,
            'owner_name'     => $validated['user_name'],      // نفس name في الـ app
            'business_name'  => $validated['vendor_name'],    // business_name
            'logo_path'      => $logoPath,
            'pickup_address' => $validated['pickup_address'],
            'lat'            => null,
            'lng'            => null,
            'gate'           => $validated['gate'] ?? null,
            'region_letter'  => $validated['region_letter'] ?? null,
            'building_number'=> $validated['building_number'] ?? null,
            'notes'          => $validated['notes'] ?? null,
            'status'         => 'approved', // من لوحة التحكم
            // 'section'     => $validated['section'] ?? null, لو العمود موجود
        ]);

        DB::commit();

        return redirect()
            ->route('admin.vendors.index')
            ->with('success', 'تم إنشاء البائع والمستخدم بنجاح.');
    } catch (\Throwable $e) {
        DB::rollBack();
        report($e);

        return back()
            ->withInput()
            ->with('error', 'حدث خطأ أثناء حفظ البائع. حاول مرة أخرى.');
    }
}


    /**
     * فورم تعديل بائع (يعدل user + vendor)
     */
    public function edit(VendorProfile $vendor)
    {
        $vendor->load('user');

        $regionLetters = [
            'أ',
    'ب',
    'ج',
    'د',
    'هـ',
    'و',
    'ز',
    'ح',
    'ط',
    'ك',
    'ل',
    'م',
    'ن',
    'س',
    'ع',
    'ص',
    'مساكن الظباط',
    // 'الإستثماري',
    'مساكن الشباب',
        ];

        return view('admin.sections.vendors.edit', compact('vendor', 'regionLetters'));
    }

    /**
     * تحديث بيانات البائع + المستخدم
     */
    public function update(Request $request, VendorProfile $vendor)
{
    $vendor->load('user');
    $userId = $vendor->user->id;

    $rules = [
        // USER
        'user_name'   => 'required|string|max:255',
        'username'    => 'required|string|max:255|unique:users,username,' . $userId,
        'email'       => 'required|email|max:255|unique:users,email,' . $userId,
        'phone'       => 'nullable|string|max:255',
        'password'    => 'nullable|string|min:8|confirmed',

        // VENDOR
        'vendor_name'     => 'required|string|max:255',
        'pickup_address'  => 'required|string|max:255',
        'gate'            => 'nullable|string|max:50',
        'region_letter'   => 'nullable|string|max:5',
        'building_number' => 'nullable|string|max:50',
        'notes'           => 'nullable|string',
        'section'         => 'nullable|string|max:50',

        // logo اختياري في التعديل
        'logo'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ];

    $validated = $request->validate($rules);

    DB::beginTransaction();

    try {
        // 1) تحديث user
        $vendor->user->name     = $validated['user_name'];
        $vendor->user->username = $validated['username'];
        $vendor->user->email    = $validated['email'];
        $vendor->user->phone    = $validated['phone'] ?? null;
        $vendor->user->type     = 'vendor';
        $vendor->user->title    = $validated['vendor_name'];

        if (!empty($validated['password'])) {
            $vendor->user->password = Hash::make($validated['password']);
        }

        $vendor->user->save();

        // 2) بيانات VendorProfile
        $data = [
            'owner_name'     => $validated['user_name'],
            'business_name'  => $validated['vendor_name'],
            'pickup_address' => $validated['pickup_address'],
            'gate'           => $validated['gate'] ?? null,
            'region_letter'  => $validated['region_letter'] ?? null,
            'building_number'=> $validated['building_number'] ?? null,
            'notes'          => $validated['notes'] ?? null,
            // 'section'     => $validated['section'] ?? null,
        ];

        // 3) لو فيه لوجو جديد
        if ($request->hasFile('logo')) {
            $newLogo = $request->file('logo')->store('vendor_logos', 'public');

            // حذف القديم لو موجود
            if ($vendor->logo_path) {
                Storage::disk('public')->delete($vendor->logo_path);
            }

            $data['logo_path'] = $newLogo;
        }

        $vendor->update($data);

        DB::commit();

        return redirect()
            ->route('admin.vendors.index')
            ->with('success', 'تم تحديث بيانات البائع بنجاح.');
    } catch (\Throwable $e) {
        DB::rollBack();
        report($e);

        return back()
            ->withInput()
            ->with('error', 'حدث خطأ أثناء تحديث البائع.');
    }
}


    /**
     * حذف البائع (واختياريًا حذف المستخدم المرتبط)
     */
    public function destroy(VendorProfile $vendor)
    {
        DB::beginTransaction();

        try {
            $user = $vendor->user;

            $vendor->delete();

            // لو هذا الـ user ملوش علاقات أخرى تقدر تحذفه
            if ($user && $user->type === 'vendor') {
                $user->delete();
            }

            DB::commit();

            return redirect()
                ->route('admin.vendors.index')
                ->with('success', 'تم حذف البائع بنجاح.');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()
                ->with('error', 'حدث خطأ أثناء حذف البائع.');
        }
    }


 // الموردين المقبولين (اختياري)
    public function approvedIndex()
    {
        $vendors = VendorProfile::with('user')
            ->where('status', 'approved')
            ->orderBy('approved_at', 'desc')
            ->paginate(20);

        return view('admin.sections.vendor_requests.approved', compact('vendors'));
    }

    // عرض تفاصيل طلب واحد
    public function show(VendorProfile $vendorProfile)
    {
        $vendorProfile->load('user');

        return view('admin.sections.vendor_requests.show', [
            'vendor' => $vendorProfile,
        ]);
    }

    // قبول الطلب
    public function approve(VendorProfile $vendorProfile, Request $request)
    {
        if ($vendorProfile->status === 'approved') {
            return redirect()
                ->back()
                ->with('info', 'تم قبول هذا المورد مسبقًا.');
        }

        $vendorProfile->update([
            'status'      => 'approved',
            'approved_at' => now(),
            'rejected_at' => null,
            'rejection_reason' => null,
        ]);

        // ممكن تحوّل نوع المستخدم لو حابب:
        // $vendorProfile->user->update(['type' => 'vendor']);

        return redirect()
            ->route('admin.vendor_requests.index')
            ->with('success', 'تم قبول طلب المورد بنجاح.');
    }

    // رفض الطلب
    public function reject(VendorProfile $vendorProfile, Request $request)
    {
        $data = $request->validate([
            'reason' => 'nullable|string|max:2000',
        ]);

        $vendorProfile->update([
            'status'           => 'rejected',
            'rejected_at'      => now(),
            'rejection_reason' => $data['reason'] ?? null,
        ]);

        return redirect()
            ->route('admin.vendor_requests.index')
            ->with('success', 'تم رفض طلب المورد.');
    }

    public function toggleActiveStatus(VendorProfile $vendor)
    {
        $vendor->is_active = $vendor->is_active ? 0 : 1;
        $vendor->save();

        return redirect()
            ->route('admin.vendors.index')
            ->with('success', 'تم تحديث حالة نشاط السائق بنجاح.');
    }
}
