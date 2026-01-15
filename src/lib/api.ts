/**
 * API 클라이언트 유틸리티
 * 향후 PHP 백엔드와 연동할 때 사용
 */

// Laravel API 기본 URL
// .env.local 파일에 NEXT_PUBLIC_API_BASE_URL=http://localhost:8000 설정 필요
const API_BASE_URL = process.env.NEXT_PUBLIC_API_BASE_URL || 'http://localhost:8000';

interface ApiResponse<T> {
  success: boolean;
  data?: T;
  error?: string;
  message?: string;
}

/**
 * API 클라이언트
 * 향후 PHP API 연동 시 이 함수들을 사용
 */
export const apiClient = {
  async get<T>(endpoint: string): Promise<ApiResponse<T>> {
    try {
      const token = typeof window !== 'undefined' ? localStorage.getItem('token') : null;
      const response = await fetch(`${API_BASE_URL}${endpoint}`, {
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
          ...(token && { Authorization: `Bearer ${token}` }),
        },
      });
      const data = await response.json();
      return { success: response.ok, data, error: response.ok ? undefined : data.message };
    } catch (error) {
      return { success: false, error: '네트워크 오류가 발생했습니다.' };
    }
  },

  async post<T>(endpoint: string, body: any): Promise<ApiResponse<T>> {
    try {
      const token = typeof window !== 'undefined' ? localStorage.getItem('token') : null;
      const response = await fetch(`${API_BASE_URL}${endpoint}`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          ...(token && { Authorization: `Bearer ${token}` }),
        },
        body: JSON.stringify(body),
      });
      const data = await response.json();
      return { success: response.ok, data, error: response.ok ? undefined : data.message };
    } catch (error) {
      return { success: false, error: '네트워크 오류가 발생했습니다.' };
    }
  },

  async put<T>(endpoint: string, body: any): Promise<ApiResponse<T>> {
    try {
      const token = typeof window !== 'undefined' ? localStorage.getItem('token') : null;
      const response = await fetch(`${API_BASE_URL}${endpoint}`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          ...(token && { Authorization: `Bearer ${token}` }),
        },
        body: JSON.stringify(body),
      });
      const data = await response.json();
      return { success: response.ok, data, error: response.ok ? undefined : data.message };
    } catch (error) {
      return { success: false, error: '네트워크 오류가 발생했습니다.' };
    }
  },

  async delete<T>(endpoint: string): Promise<ApiResponse<T>> {
    try {
      const token = typeof window !== 'undefined' ? localStorage.getItem('token') : null;
      const response = await fetch(`${API_BASE_URL}${endpoint}`, {
        method: 'DELETE',
        headers: {
          'Content-Type': 'application/json',
          ...(token && { Authorization: `Bearer ${token}` }),
        },
      });
      const data = await response.json();
      return { success: response.ok, data, error: response.ok ? undefined : data.message };
    } catch (error) {
      return { success: false, error: '네트워크 오류가 발생했습니다.' };
    }
  },
};

/**
 * 투어 목록 조회
 * GET /api/tours?category=k-culture
 */
export async function getTours(category?: string) {
  const endpoint = category 
    ? `/api/tours?category=${category}`
    : '/api/tours';
  return apiClient.get<{ data: any[] }>(endpoint);
}

/**
 * 투어 상세 조회
 * GET /api/tours/{id}
 */
export async function getTour(id: number) {
  return apiClient.get<{ data: any }>(`/api/tours/${id}`);
}

/**
 * 로그인 API
 * POST /api/login
 * Body: { email: string, password: string }
 * Response: { token: string, user: User }
 */
export async function login(email: string, password: string) {
  return apiClient.post('/api/login', { email, password });
}

/**
 * 주문 생성 API
 * POST /api/orders
 * Body: { tour_id: number, quantity: number, tour_date: string }
 * Response: { order: Order }
 */
export async function createOrder(orderData: {
  tourId: number;
  quantity: number;
  orderDate: string;
}) {
  // Laravel API는 snake_case를 사용하므로 변환
  return apiClient.post('/api/orders', {
    tour_id: orderData.tourId,
    quantity: orderData.quantity,
    tour_date: orderData.orderDate,
  });
}

/**
 * 결제 콜백 API
 * POST /pg/callback
 * Body: { order_id: number, payment_method: string, transaction_id: string }
 * Response: { payment: Payment }
 * 
 * 주의: 결제는 반드시 서버(PHP) 중심으로 처리되어야 함
 * PG 키는 환경변수로 관리 (절대 클라이언트에 노출 금지)
 * 이 API는 PG사에서 서버로 직접 호출하는 웹훅일 가능성이 높음
 */
export async function handlePaymentCallback(paymentData: {
  orderId: number;
  paymentMethod: string;
  transactionId: string;
}) {
  return apiClient.post('/pg/callback', {
    order_id: paymentData.orderId,
    payment_method: paymentData.paymentMethod,
    transaction_id: paymentData.transactionId,
  });
}

/**
 * 문의하기 API
 * POST /api/inquiries
 * Body: { name: string, email: string, phone?: string, subject: string, message: string }
 * Response: { inquiry: Inquiry }
 */
export async function createInquiry(inquiryData: {
  name: string;
  email: string;
  phone?: string;
  subject: string;
  message: string;
}) {
  return apiClient.post('/api/inquiries', inquiryData);
}
