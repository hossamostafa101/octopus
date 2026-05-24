<?php

use App\Http\Controllers\api\ApiHomeController;
use App\Http\Controllers\api\ApiNotifyController;
use App\Http\Controllers\api\DriverLocationController;
use App\Http\Controllers\api\DriverOrderController;
use App\Http\Controllers\api\DriverProfileController;
use App\Http\Controllers\api\EmojiNotifyController;
use App\Http\Controllers\api\VendorOrderController;
use App\Http\Controllers\api\VendorProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Http;

/*
|--------------------------------------------------------------------------
| Auth routes (JWT)
|--------------------------------------------------------------------------
| Public: register / login / refresh / logout
*/

Route::post('/emoji/notify', [EmojiNotifyController::class, 'notifyParent']);


Route::prefix('auth')->group(function () {
    // Route::post('register', [AuthController::class, 'register']);
    // Route::post('login',    [AuthController::class, 'login']);
    Route::post('refresh',  [AuthController::class, 'refresh']);
    Route::post('logout',   [AuthController::class, 'logout']);
    Route::post('vendor/register', [AuthController::class, 'registerVendor']);
    Route::post('driver/register', [AuthController::class, 'registerDriver']);
    Route::post('login', [AuthController::class, 'login']);
});


// ========= VENDOR API =========
Route::prefix('vendor')->group(function () {
    Route::post('register', [AuthController::class, 'vendorRegister']);
    Route::post('login',    [AuthController::class, 'vendorLogin']);
});

// ========= DRIVER API =========
Route::prefix('driver')->group(function () {
    Route::post('register', [AuthController::class, 'registerDriver']);
    Route::post('login',    [AuthController::class, 'driverLogin']);
    Route::post('location/ping', [DriverLocationController::class, 'ping']);
    Route::post('location', [DriverLocationController::class, 'updateLocation']);


});

// ========= SHARED JWT ROUTES =========
Route::post('refresh', [AuthController::class, 'refresh']);
Route::post('logout',  [AuthController::class, 'logout']);
/*
|--------------------------------------------------------------------------
| Protected routes (need Authorization: Bearer <token>)
|--------------------------------------------------------------------------
*/

// api test
Route::get('test', function () {
    return response()->json([
        'status'  => 'success',
        'message' => 'API is working fine.',
    ]);
});

Route::middleware('auth:api')->group(function () {

    // ----- generic user info -----
    Route::get('me', [AuthController::class, 'me']);
    Route::put('me', [AuthController::class, 'update']); // optional generic update
    Route::post('me/name-phone', [AuthController::class, 'updateNameAndPhone']);

    // If you still want /user for compatibility:
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    /*
    |--------------------------------------------------------------------------
    | Vendor app (restaurant side)
    | user.type = 'vendor' (we'll check this later in controllers/middleware)
    |--------------------------------------------------------------------------
    */

    Route::prefix('vendor')->name('vendor.')->group(function () {

        // Vendor profile (joins users + vendors table)
        Route::get('profile',  [VendorProfileController::class, 'show']);
        Route::put('profile',  [VendorProfileController::class, 'update']);

        // Vendor orders (the “add order” screen in the app)
        Route::get('orders',        [VendorOrderController::class, 'index']);   // list vendor orders
        Route::post('orders',       [VendorOrderController::class, 'store']);   // create new delivery request
        Route::get('orders/{order}', [VendorOrderController::class, 'show']);
        Route::put('orders/{order}', [VendorOrderController::class, 'update']);
        Route::delete('orders/{order}', [VendorOrderController::class, 'destroy']);
          Route::post('orders/{order}/cancel', [VendorOrderController::class, 'cancel'])
            ->name('orders.cancel');
    });

    /*
    |--------------------------------------------------------------------------
    | Driver app
    | user.type = 'driver'  (we’ll also enforce this later)
    |--------------------------------------------------------------------------
    */

    Route::prefix('driver')->name('driver.')->group(function () {

        // Driver profile (users + driver_profiles table)
        Route::get('profile', [DriverProfileController::class, 'show']);
        Route::post('profile', [DriverProfileController::class, 'update']);

        // Orders for drivers
        Route::get('orders/available', [DriverOrderController::class, 'available']); // list open jobs
        Route::get('orders/current',   [DriverOrderController::class, 'current']);   // accepted but not finished
        Route::get('orders/history',   [DriverOrderController::class, 'history']);   // finished/cancelled

        Route::post('orders/{order}/pickup',  [DriverOrderController::class, 'pickup']);
        Route::post('orders/{order}/complete',[DriverOrderController::class, 'complete']);

        // Actions on a specific order
        Route::post('orders/{order}/accept',   [DriverOrderController::class, 'accept']);
        Route::post('orders/{order}/start',    [DriverOrderController::class, 'markAsDelivering']);
        // Route::post('orders/{order}/complete', [DriverOrderController::class, 'markAsDelivered']);
        Route::post('orders/{order}/cancel',   [DriverOrderController::class, 'cancel']);
    });

    
    Route::post('/set_fcm_token', [AuthController::class, 'setFcmToken']);










    Route::get('get_access_token', function(){
        $keyFilePath = storage_path('app/firebase/quickmart-af5b6-firebase-adminsdk-fbsvc-3367f8756e.json');

        $googleAuthUrl = "https://oauth2.googleapis.com/token";
    
        // Load service account JSON
        $serviceAccount = json_decode(file_get_contents($keyFilePath), true);
    
        $jwtHeader = base64_encode(json_encode(["alg" => "RS256", "typ" => "JWT"]));
        
        $iat = time();
        $exp = $iat + 3600;
        
        $jwtPayload = base64_encode(json_encode([
            "iss" => $serviceAccount["client_email"],
            "scope" => "https://www.googleapis.com/auth/firebase.messaging",
            "aud" => $googleAuthUrl,
            "exp" => $exp,
            "iat" => $iat
        ]));

        if (!file_exists($keyFilePath)) {
            return response()->json(['error' => 'Service account JSON file not found'], 404);
        }
    
        $signature = "";
        openssl_sign("$jwtHeader.$jwtPayload", $signature, openssl_pkey_get_private($serviceAccount["private_key"]), OPENSSL_ALGO_SHA256);
        $jwtAssertion = "$jwtHeader.$jwtPayload." . base64_encode($signature);
    
        // Send request to get access token
        $response = Http::post($googleAuthUrl, [
            "grant_type" => "urn:ietf:params:oauth:grant-type:jwt-bearer",
            "assertion" => $jwtAssertion
        ]);
    
        return $response->json()["access_token"] ?? null;
    });
    

    Route::post('send_notification', [ApiHomeController::class, 'sendNotification']);
    Route::post('send_notification_to_topic', [ApiHomeController::class, 'sendNotificationToTopic']);

});


     // إرسال إلى Topic
        Route::post('push-notifications/topic', [ApiNotifyController::class, 'sendToTopic'])
            ->name('api.push_notifications.topic');

        // إرسال إلى جهاز عن طريق FCM token
        Route::post('push-notifications/device', [ApiNotifyController::class, 'sendToDevice'])
            ->name('api.push_notifications.device');