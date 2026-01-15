'use client';

import { useState } from 'react';
import Link from 'next/link';

// TODO: 향후 PHP API로 교체
// GET /api/users/me
// GET /api/users/orders

export default function MyPage() {
  const [activeTab, setActiveTab] = useState<'profile' | 'orders'>('profile');

  // 더미 데이터
  const user = {
    name: '김철수',
    email: 'user@example.com',
    phone: '010-1234-5678',
  };

  const orders = [
    {
      id: 1,
      tourTitle: '서울 한옥마을 K-컬처 체험',
      orderDate: '2024-05-15',
      status: 'confirmed',
      totalPrice: 300000,
    },
    {
      id: 2,
      tourTitle: '부산 해운대 프리미엄 투어',
      orderDate: '2024-05-20',
      status: 'pending',
      totalPrice: 500000,
    },
  ];

  const statusLabel = {
    pending: '대기중',
    confirmed: '확정',
    cancelled: '취소됨',
  };

  return (
    <div className="py-12">
      <div className="container mx-auto px-4 max-w-4xl">
        <h1 className="text-4xl font-bold mb-8">마이페이지</h1>

        {/* Tabs */}
        <div className="border-b border-gray-200 mb-8">
          <nav className="flex space-x-8">
            <button
              onClick={() => setActiveTab('profile')}
              className={`py-4 px-1 border-b-2 font-medium text-sm ${
                activeTab === 'profile'
                  ? 'border-primary-500 text-primary-600'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
              }`}
            >
              프로필
            </button>
            <button
              onClick={() => setActiveTab('orders')}
              className={`py-4 px-1 border-b-2 font-medium text-sm ${
                activeTab === 'orders'
                  ? 'border-primary-500 text-primary-600'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
              }`}
            >
              예약 내역
            </button>
          </nav>
        </div>

        {/* Profile Tab */}
        {activeTab === 'profile' && (
          <div className="bg-white rounded-lg shadow-md p-8">
            <h2 className="text-2xl font-semibold mb-6">내 정보</h2>
            <div className="space-y-6">
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">이름</label>
                <div className="px-4 py-2 bg-gray-50 rounded-lg">{user.name}</div>
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">이메일</label>
                <div className="px-4 py-2 bg-gray-50 rounded-lg">{user.email}</div>
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">전화번호</label>
                <div className="px-4 py-2 bg-gray-50 rounded-lg">{user.phone}</div>
              </div>
              <div className="pt-4">
                <button className="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                  정보 수정
                </button>
              </div>
            </div>
          </div>
        )}

        {/* Orders Tab */}
        {activeTab === 'orders' && (
          <div>
            {orders.length === 0 ? (
              <div className="bg-white rounded-lg shadow-md p-12 text-center">
                <p className="text-gray-500 mb-4">예약 내역이 없습니다.</p>
                <Link
                  href="/tours"
                  className="inline-block px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors"
                >
                  투어 둘러보기
                </Link>
              </div>
            ) : (
              <div className="space-y-4">
                {orders.map((order) => (
                  <div key={order.id} className="bg-white rounded-lg shadow-md p-6">
                    <div className="flex flex-col md:flex-row md:items-center md:justify-between">
                      <div className="mb-4 md:mb-0">
                        <h3 className="text-lg font-semibold mb-2">{order.tourTitle}</h3>
                        <div className="text-sm text-gray-600 space-y-1">
                          <p>주문일: {new Date(order.orderDate).toLocaleDateString('ko-KR')}</p>
                          <p>주문 번호: #{order.id}</p>
                        </div>
                      </div>
                      <div className="flex flex-col md:items-end space-y-2">
                        <span className="px-3 py-1 text-sm font-medium rounded bg-primary-100 text-primary-700">
                          {statusLabel[order.status as keyof typeof statusLabel]}
                        </span>
                        <span className="text-xl font-bold text-primary-600">
                          {order.totalPrice.toLocaleString()}원
                        </span>
                        {order.status === 'pending' && (
                          <button
                            className="mt-2 px-4 py-2 text-sm text-red-600 border border-red-300 rounded-lg hover:bg-red-50 transition-colors"
                            onClick={() => {
                              // TODO: 취소 API 호출
                              // POST /api/orders/{id}/cancel
                              alert('취소 기능은 준비 중입니다.');
                            }}
                          >
                            예약 취소
                          </button>
                        )}
                        {order.status === 'confirmed' && (
                          <Link
                            href={`/tours/${order.id}`}
                            className="mt-2 px-4 py-2 text-sm text-primary-600 border border-primary-300 rounded-lg hover:bg-primary-50 transition-colors inline-block"
                          >
                            상세보기
                          </Link>
                        )}
                      </div>
                    </div>
                  </div>
                ))}
              </div>
            )}
          </div>
        )}
      </div>
    </div>
  );
}
