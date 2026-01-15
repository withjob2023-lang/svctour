<?php

use App\Http\Controllers\Web\AboutController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| 여행사 홈페이지 웹 라우트
|
*/

// 회사소개
Route::get('/about', [AboutController::class, 'index'])->name('about');

// 문의하기
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// 로그인 (인증 미들웨어 적용 전)
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return redirect('/api/login'); // API로 리다이렉트 또는 별도 페이지 제공
    })->name('login');
});

// 로그인 후 페이지
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/mypage', function () {
        return view('mypage');
    })->name('mypage');
    
    Route::post('/logout', function () {
        auth()->user()->tokens()->delete();
        return redirect('/');
    })->name('logout');
});

// 관리자 페이지
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    
    // 주문 관리
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [AdminController::class, 'orderDetail'])->name('orders.show');
    Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update-status');
    
    // 문의 관리
    Route::get('/inquiries', [AdminController::class, 'inquiries'])->name('inquiries');
    Route::get('/inquiries/{id}', [AdminController::class, 'inquiryDetail'])->name('inquiries.show');
    Route::post('/inquiries/{id}/status', [AdminController::class, 'updateInquiryStatus'])->name('inquiries.update-status');
    
    // 투어 관리
    Route::get('/tours', [AdminController::class, 'tours'])->name('tours');
    Route::get('/tours/create', [AdminController::class, 'createTour'])->name('tours.create');
    Route::post('/tours', [AdminController::class, 'storeTour'])->name('tours.store');
    Route::get('/tours/{id}/edit', [AdminController::class, 'editTour'])->name('tours.edit');
    Route::put('/tours/{id}', [AdminController::class, 'updateTour'])->name('tours.update');
});

// 홈 (선택사항 - Next.js 프론트엔드 사용 시 불필요)
Route::get('/', function () {
    return view('welcome');
});
