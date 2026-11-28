<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceItemController;
use App\Http\Controllers\ServiceOrderController;
use App\Http\Middleware\StaffAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// مسارات النزلاء (إرسال طلب جديد وعرض طلبات الغرفة)
Route::post('/orders', [ServiceOrderController::class, 'store']);
Route::post('/guest/orders', [ServiceOrderController::class, 'store']);

Route::get('/orders/room/{roomNumber}', function (Request $request, string $roomNumber, ServiceOrderController $controller) {
    $request->merge(['room_number' => $roomNumber]);
    return $controller->index($request);
});

Route::get('/guest/orders', function (Request $request, ServiceOrderController $controller) {
    $roomNumber = $request->query('room_number', $request->query('room'));

    if (!empty($roomNumber)) {
        $request->merge(['room_number' => (string) $roomNumber]);
        return $controller->index($request);
    }

    return response()->json(['message' => 'رقم الغرفة مطلوب'], 400);
});

// عرض الخدمات والمنتجات والأسعار
Route::get('/service-items', [ServiceItemController::class, 'index']);

// مسار جلب الطلبات للإدارة بتوكن الموظف
Route::get('/orders', function (Request $request, ServiceOrderController $controller) {
    if ($request->filled('room_number') || $request->filled('room')) {
        return $controller->index($request);
    }

    return app(StaffAuth::class)->handle($request, function ($req) use ($controller) {
        return $controller->index($req);
    });
});

// مسارات تسجيل الدخول للموظفين
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(StaffAuth::class)->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // تحديث حالة الطلب أو القسم للموظفين
    Route::patch('/orders/{serviceOrder}', [ServiceOrderController::class, 'update']);

    // إدارة الخدمات والمنتجات والأسعار
    Route::post('/service-items', [ServiceItemController::class, 'store']);
    Route::patch('/service-items/{serviceItem}', [ServiceItemController::class, 'update']);
    Route::delete('/service-items/{serviceItem}', [ServiceItemController::class, 'destroy']);
});