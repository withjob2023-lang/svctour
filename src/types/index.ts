/**
 * 데이터베이스 엔티티 타입 정의
 * 향후 PHP API와 연동 시 동일한 스키마를 유지하도록 설계
 */

// 사용자 타입
export interface User {
  id: number;
  email: string;
  name: string;
  phone?: string;
  createdAt: string;
  // DB: users 테이블 구조
}

// 투어 카테고리
export type TourCategory = 'k-culture' | 'vip' | 'general';

// 투어 타입
export interface Tour {
  id: number;
  title: string;
  description: string;
  category: TourCategory;
  price: number;
  duration: string; // 예: "3일 2박"
  location: string;
  imageUrl: string;
  maxParticipants?: number;
  availableDates?: string[];
  createdAt: string;
  // DB: tours 테이블 구조
}

// 주문 타입
export interface Order {
  id: number;
  userId: number;
  tourId: number;
  quantity: number;
  totalPrice: number;
  status: 'pending' | 'confirmed' | 'cancelled';
  orderDate: string;
  // DB: orders 테이블 구조
  // 향후 PHP API: POST /api/orders
}

// 결제 타입
export interface Payment {
  id: number;
  orderId: number;
  amount: number;
  status: 'pending' | 'completed' | 'failed' | 'refunded';
  paymentMethod?: string;
  transactionId?: string;
  paidAt?: string;
  // DB: payments 테이블 구조
  // 향후 PHP API: POST /api/payments/callback
  // 주의: 결제는 반드시 서버(PHP) 중심으로 처리되어야 함
  // PG 키는 환경변수로 관리 (절대 클라이언트에 노출 금지)
}

// 문의 타입
export interface Inquiry {
  id: number;
  name: string;
  email: string;
  phone?: string;
  subject: string;
  message: string;
  status: 'pending' | 'answered';
  createdAt: string;
  // DB: inquiries 테이블 구조
}

// 후기 타입
export interface Review {
  id: number;
  tourId: number;
  userId: number;
  userName: string;
  rating: number; // 1-5
  comment: string;
  createdAt: string;
}
