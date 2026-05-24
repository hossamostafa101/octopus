<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\PriceApproval;
use Illuminate\Support\Facades\Auth;

class PriceApprovalController extends Controller
{
    public function approve(PriceApproval $approval)
    {
        if (!$this->userCanReview()) {
            return back()->with('error', 'غير مسموح');
        }

        if ($approval->status !== 'pending') {
            return back()->with('error', 'الطلب ليس بحالة pending');
        }

        $approval->update([
            'status'      => 'approved',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'تم اعتماد الموافقة');
    }

    public function reject(PriceApproval $approval)
    {
        if (!$this->userCanReview()) {
            return back()->with('error', 'غير مسموح');
        }

        if ($approval->status !== 'pending') {
            return back()->with('error', 'الطلب ليس بحالة pending');
        }

        $approval->update([
            'status'      => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'تم رفض الموافقة');
    }

    private function userCanReview(): bool
    {
        $u = Auth::user();
        if ($u && isset($u->is_admin)) {
            return (bool)$u->is_admin;
        }
        return false;
    }
}