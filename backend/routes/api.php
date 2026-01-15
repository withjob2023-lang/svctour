<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TourController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\InquiryController;
use App\Http\Controllers\PaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Next.js 프론트엔드와 연동할 API 엔드포인트
|
*/

// 공개 API
Route::prefix('api')->group(function () {
    // 투어 조회 (인증 불필요)
    Route::get('/tours', [TourController::class, 'index']);
    Route::get('/tours/{id}', [TourController::class, 'show']);
    
    // 문의하기 (인증 불필요)
    Route::post('/inquiries', [InquiryController::class, 'store']);
    
    // 인증
    Route::post('/login', [AuthController::class, 'login']);
    
    // 인증 필요 API
    Route::middleware('auth:sanctum')->group(function () {
        // 사용자 정보
        Route::get('/user', function (Request $request) {
            return $request->user();
        });
        
        Route::post('/logout', [AuthController::class, 'logout']);
        
        // 주문
        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::get('/orders/{id}', [OrderController::class, 'show']);
    });
});

// PG 결제 콜백 (웹훅)
// 주의: 인증은 PG사에서 제공하는 검증 로직으로 처리해야 함
Route::post('/pg/callback', [PaymentController::class, 'callback'])
    ->name('payment.callback');

// PG 결제 콜백 테스트 (개발용)
Route::post('/pg/callback/test', [PaymentController::class, 'testCallback'])
    ->middleware('auth:sanctum');
