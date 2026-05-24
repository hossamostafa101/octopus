<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\FcmService;
use Illuminate\Http\Request;

class ApiNotifyController extends Controller
{
    protected FcmService $fcm;

    public function __construct(FcmService $fcm)
    {
        $this->fcm = $fcm;
    }

    /**
     * إرسال إشعار إلى Topic من خلال الـ API
     */
    public function sendToTopic(Request $request)
    {
        $data = $request->validate([
            'head'   => 'required|string|max:255',
            'desc'   => 'required|string|max:2000',
            'topic'  => 'nullable|string|max:100',
            'mtopic' => 'nullable|string|max:100',
            'action' => 'nullable|string|max:50',
            'url'    => 'nullable|string|max:500',
        ]);

        // نفس اللوجيك اللي عندك في الـ Admin
        $topic = $data['topic'] ?: 'driver';

        $dataPayload = [
            'head'   => $data['head'],
            'desc'   => $data['desc'],
            'mtopic' => $data['mtopic'] ?? '',
            'action' => $data['action'] ?? 'open',
            'url'    => $data['url'] ?? '',
        ];

        // لو عايز ترسل كمان Notification حقيقية للنظام:
        // $notificationPayload = [
        //     'title' => $data['head'],
        //     'body'  => $data['desc'],
        // ];
        $notificationPayload = null;

        $result = $this->fcm->sendToTopic($topic, $dataPayload, $notificationPayload);

        if (empty($result['success'])) {
            return response()->json([
                'status'  => false,
                'message' => 'فشل إرسال الإشعار إلى الـ Topic.',
                'error'   => $result['error'] ?? null,
            ], 500);
        }

        return response()->json([
            'status'  => true,
            'message' => 'تم إرسال الإشعار إلى الـ Topic بنجاح.',
            'data'    => $result['response'] ?? null,
        ]);
    }

    /**
     * إرسال إشعار إلى جهاز محدد عبر FCM Token من خلال الـ API
     */
    public function sendToDevice(Request $request)
    {
        $data = $request->validate([
            'fcm_token' => 'required|string',
            'head'      => 'required|string|max:255',
            'desc'      => 'required|string|max:2000',
            'mtopic'    => 'nullable|string|max:100',
            'action'    => 'nullable|string|max:50',
            'url'       => 'nullable|string|max:500',
        ]);

        $dataPayload = [
            'head'   => $data['head'],
            'desc'   => $data['desc'],
            'mtopic' => $data['mtopic'] ?? '',
            'action' => $data['action'] ?? 'open',
            'url'    => $data['url'] ?? '',
        ];

        // $notificationPayload = [
        //     'title' => $data['head'],
        //     'body'  => $data['desc'],
        // ];
        $notificationPayload = null;

        $result = $this->fcm->sendToDevice($data['fcm_token'], $dataPayload, $notificationPayload);

        if (empty($result['success'])) {
            return response()->json([
                'status'  => false,
                'message' => 'فشل إرسال الإشعار للجهاز.',
                'error'   => $result['error'] ?? null,
            ], 500);
        }

        return response()->json([
            'status'  => true,
            'message' => 'تم إرسال الإشعار للجهاز بنجاح.',
            'data'    => $result['response'] ?? null,
        ]);
    }
}
