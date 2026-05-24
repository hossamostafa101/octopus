<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\VendorProfile;
use Illuminate\Http\Request;

class VendorRequestController extends Controller
{
    // طلبات الموردين pending
    public function index()
    {
        $vendors = VendorProfile::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.sections.vendor_requests.index', compact('vendors'));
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
}
