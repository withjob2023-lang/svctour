<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;

/**
 * 결제 서비스 클래스
 * 
 * PG사 연동 시 이 클래스를 확장하여 사용
 * - 토스페이먼츠 (Toss Payments)
 * - 아임포트 (Iamport)
 * - 나이스페이 (NicePay)
 * 등
 */
class PaymentService
{
    /**
     * 결제 요청 생성
     * 
     * @param Order $order
     * @return array
     */
    public function createPaymentRequest(Order $order): array
    {
        // TODO: PG사별 결제 요청 생성 로직
        // 예시 구조만 제공
        
        return [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'amount' => $order->total_price,
            'customer_name' => $order->user->name,
            'customer_email' => $order->user->email,
            'customer_phone' => $order->user->phone,
        ];
    }

    /**
     * PG사 결제 검증
     * 
     * @param array $callbackData
     * @return bool
     */
    public function verifyPayment(array $callbackData): bool
    {
        // TODO: PG사별 검증 로직 구현
        // 1. 서명 검증
        // 2. 금액 일치 확인
        // 3. 거래 상태 확인
        
        Log::info('Payment verification', ['data' => $callbackData]);
        
        return true; // 임시
    }

    /**
     * 결제 취소/환불 요청
     * 
     * @param Payment $payment
     * @param string $reason
     * @return array
     */
    public function refund(Payment $payment, string $reason = ''): array
    {
        // TODO: PG사별 환불 로직 구현
        
        Log::info('Refund request', [
            'payment_id' => $payment->id,
            'transaction_id' => $payment->transaction_id,
            'reason' => $reason,
        ]);

        return [
            'success' => false,
            'message' => '환불 로직이 아직 구현되지 않았습니다.',
        ];
    }

    /**
     * 결제 상태 조회
     * 
     * @param string $transactionId
     * @return array|null
     */
    public function getPaymentStatus(string $transactionId): ?array
    {
        // TODO: PG사 API를 통한 결제 상태 조회
        
        return null;
    }
}
