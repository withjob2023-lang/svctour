<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * PG 결제 콜백
     * POST /pg/callback
     * 
     * 주의: 실제 PG 연동 시 PG사에서 제공하는 검증 로직을 반드시 구현해야 함
     */
    public function callback(Request $request)
    {
        // TODO: PG사에서 제공하는 검증 로직 구현
        // 1. PG사 서명 검증
        // 2. 중복 콜백 방지 (idempotency)
        // 3. 주문 정보 확인
        
        try {
            $validated = $request->validate([
                'order_id' => 'required|exists:orders,id',
                'transaction_id' => 'required|string|unique:payments,transaction_id',
                'payment_method' => 'nullable|string',
                'amount' => 'required|numeric|min:0',
                'status' => 'required|in:pending,completed,failed',
                'raw_response' => 'nullable|array',
            ]);

            // 중복 콜백 체크 (idempotency)
            $existingPayment = Payment::findByTransactionId($validated['transaction_id']);
            if ($existingPayment) {
                Log::warning('Duplicate payment callback', [
                    'transaction_id' => $validated['transaction_id'],
                ]);
                return response()->json([
                    'message' => '이미 처리된 결제입니다.',
                    'payment_id' => $existingPayment->id,
                ]);
            }

            DB::beginTransaction();

            $order = Order::findOrFail($validated['order_id']);

            // 결제 정보 저장
            $payment = Payment::create([
                'order_id' => $order->id,
                'transaction_id' => $validated['transaction_id'],
                'payment_method' => $validated['payment_method'] ?? null,
                'amount' => $validated['amount'],
                'status' => $validated['status'],
                'raw_response' => $validated['raw_response'] ?? null,
                'paid_at' => $validated['status'] === 'completed' ? now() : null,
            ]);

            // 주문 상태 업데이트
            if ($validated['status'] === 'completed') {
                $order->update(['status' => 'paid']);
                
                // TODO: 결제 완료 이메일 발송
                // TODO: 투어 예약 확정 알림
            } elseif ($validated['status'] === 'failed') {
                // 결제 실패 시 주문 상태는 pending 유지
                Log::error('Payment failed', [
                    'order_id' => $order->id,
                    'transaction_id' => $validated['transaction_id'],
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => '결제 정보가 처리되었습니다.',
                'payment_id' => $payment->id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment callback error', [
                'error' => $e->getMessage(),
                'request' => $request->all(),
            ]);

            return response()->json([
                'message' => '결제 처리 중 오류가 발생했습니다.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 결제 콜백 테스트 (개발용)
     * POST /pg/callback/test
     */
    public function testCallback(Request $request)
    {
        // 개발 환경에서만 사용 가능
        if (app()->environment('production')) {
            abort(403, '테스트 콜백은 프로덕션에서 사용할 수 없습니다.');
        }

        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'transaction_id' => 'required|string',
            'amount' => 'required|numeric',
        ]);

        // 테스트용 결제 완료 처리
        return $this->callback($request->merge([
            'status' => 'completed',
            'payment_method' => 'card',
            'raw_response' => ['test' => true],
        ]));
    }
}
