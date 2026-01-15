# API 연동 실제 코드 예시

각 페이지에서 실제로 사용할 수 있는 완전한 코드 예시입니다.

---

## 1. 로그인 페이지 연동

**파일**: `src/app/login/page.tsx`

```typescript
'use client';

import { useState } from 'react';
import { useRouter } from 'next/navigation';
import Link from 'next/link';
import { login } from '@/lib/api';
import { setToken, setUser } from '@/lib/auth';

export default function LoginPage() {
  const router = useRouter();
  const [formData, setFormData] = useState({
    email: '',
    password: '',
  });
  const [isLoading, setIsLoading] = useState(false);
  const [error, setError] = useState('');

  const handleChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value,
    });
    setError('');
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsLoading(true);
    setError('');

    try {
      const response = await login(formData.email, formData.password);
      
      if (response.success && response.data) {
        // 토큰과 사용자 정보 저장
        setToken(response.data.token);
        setUser(response.data.user);
        
        // 메인 페이지로 이동
        router.push('/');
        router.refresh();
      } else {
        setError(response.error || '로그인에 실패했습니다.');
      }
    } catch (err) {
      setError('로그인에 실패했습니다. 이메일과 비밀번호를 확인해주세요.');
    } finally {
      setIsLoading(false);
    }
  };

  return (
    <div className="py-12">
      <div className="container mx-auto px-4 max-w-md">
        <div className="bg-white rounded-lg shadow-lg p-8">
          <h1 className="text-3xl font-bold mb-2 text-center">로그인</h1>
          
          <form onSubmit={handleSubmit} className="space-y-6">
            <div>
              <label htmlFor="email" className="block text-sm font-medium text-gray-700 mb-1">
                이메일
              </label>
              <input
                type="email"
                id="email"
                name="email"
                required
                value={formData.email}
                onChange={handleChange}
                className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                placeholder="your@email.com"
              />
            </div>

            <div>
              <label htmlFor="password" className="block text-sm font-medium text-gray-700 mb-1">
                비밀번호
              </label>
              <input
                type="password"
                id="password"
                name="password"
                required
                value={formData.password}
                onChange={handleChange}
                className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                placeholder="••••••••"
              />
            </div>

            {error && (
              <div className="p-4 bg-red-50 text-red-700 rounded-lg text-sm">{error}</div>
            )}

            <button
              type="submit"
              disabled={isLoading}
              className="w-full px-6 py-3 bg-primary-600 text-white font-semibold rounded-lg hover:bg-primary-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {isLoading ? '로그인 중...' : '로그인'}
            </button>
          </form>
        </div>
      </div>
    </div>
  );
}
```

---

## 2. 투어 목록 페이지 연동

**파일**: `src/app/tours/page.tsx`

```typescript
'use client';

import { useEffect, useState } from 'react';
import { apiClient } from '@/lib/api';
import { Tour } from '@/types';
import TourCard from '@/components/tour/TourCard';

export default function ToursPage() {
  const [tours, setTours] = useState<Tour[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    fetchTours();
  }, []);

  const fetchTours = async () => {
    try {
      const response = await apiClient.get<{ data: Tour[] }>('/api/tours');
      
      if (response.success && response.data) {
        setTours(response.data.data);
      } else {
        setError(response.error || '투어 목록을 불러올 수 없습니다.');
      }
    } catch (err) {
      setError('투어 목록을 불러오는 중 오류가 발생했습니다.');
    } finally {
      setLoading(false);
    }
  };

  if (loading) {
    return (
      <div className="py-12">
        <div className="container mx-auto px-4">
          <div className="text-center">로딩 중...</div>
        </div>
      </div>
    );
  }

  if (error) {
    return (
      <div className="py-12">
        <div className="container mx-auto px-4">
          <div className="text-center text-red-600">에러: {error}</div>
        </div>
      </div>
    );
  }

  return (
    <div className="py-12">
      <div className="container mx-auto px-4">
        <h1 className="text-4xl font-bold mb-4">전체 투어</h1>
        <p className="text-gray-600 mb-12">
          다양한 여행 상품을 확인하고 나에게 맞는 투어를 선택하세요.
        </p>

        {tours.length === 0 ? (
          <div className="text-center py-12">
            <p className="text-gray-500">등록된 투어가 없습니다.</p>
          </div>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {tours.map((tour) => (
              <TourCard key={tour.id} tour={tour} />
            ))}
          </div>
        )}
      </div>
    </div>
  );
}
```

---

## 3. 투어 상세 페이지 연동

**파일**: `src/app/tours/[id]/page.tsx`

```typescript
'use client';

import { useEffect, useState } from 'react';
import { useRouter } from 'next/navigation';
import Link from 'next/link';
import { apiClient, createOrder } from '@/lib/api';
import { isAuthenticated } from '@/lib/auth';
import { Tour } from '@/types';

interface TourDetailPageProps {
  params: {
    id: string;
  };
}

export default function TourDetailPage({ params }: TourDetailPageProps) {
  const router = useRouter();
  const [tour, setTour] = useState<Tour | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    fetchTour();
  }, [params.id]);

  const fetchTour = async () => {
    try {
      const response = await apiClient.get<{ data: Tour }>(`/api/tours/${params.id}`);
      
      if (response.success && response.data) {
        setTour(response.data.data);
      } else {
        setError('투어 정보를 불러올 수 없습니다.');
      }
    } catch (err) {
      setError('투어 정보를 불러오는 중 오류가 발생했습니다.');
    } finally {
      setLoading(false);
    }
  };

  const handleReserve = async () => {
    if (!isAuthenticated()) {
      router.push('/login');
      return;
    }

    if (!tour) return;

    try {
      const response = await createOrder({
        tourId: tour.id,
        quantity: 1,
        orderDate: new Date().toISOString().split('T')[0],
      });

      if (response.success) {
        alert('주문이 생성되었습니다.');
        router.push('/mypage');
      } else {
        alert(response.error || '주문 생성에 실패했습니다.');
      }
    } catch (err) {
      alert('주문 생성 중 오류가 발생했습니다.');
    }
  };

  if (loading) return <div>로딩 중...</div>;
  if (error) return <div>에러: {error}</div>;
  if (!tour) return <div>투어를 찾을 수 없습니다.</div>;

  // ... 나머지 UI 코드는 기존과 동일
}
```

---

## 4. 문의하기 페이지 연동

**파일**: `src/app/contact/page.tsx`

```typescript
'use client';

import { useState } from 'react';
import { createInquiry } from '@/lib/api';

export default function ContactPage() {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    phone: '',
    subject: '',
    message: '',
  });
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [submitStatus, setSubmitStatus] = useState<'idle' | 'success' | 'error'>('idle');

  const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement>) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value,
    });
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsSubmitting(true);
    setSubmitStatus('idle');

    try {
      const response = await createInquiry(formData);
      
      if (response.success) {
        setSubmitStatus('success');
        setFormData({ name: '', email: '', phone: '', subject: '', message: '' });
      } else {
        setSubmitStatus('error');
      }
    } catch (err) {
      setSubmitStatus('error');
    } finally {
      setIsSubmitting(false);
    }
  };

  return (
    <div className="py-12">
      {/* ... 기존 UI 코드 ... */}
      
      {submitStatus === 'success' && (
        <div className="p-4 bg-green-50 text-green-700 rounded-lg">
          문의가 성공적으로 전송되었습니다. 빠른 시일 내에 답변드리겠습니다.
        </div>
      )}

      {submitStatus === 'error' && (
        <div className="p-4 bg-red-50 text-red-700 rounded-lg">
          문의 전송에 실패했습니다. 다시 시도해주세요.
        </div>
      )}

      {/* ... 나머지 폼 코드 ... */}
    </div>
  );
}
```

---

## 5. 마이페이지 연동

**파일**: `src/app/mypage/page.tsx`

```typescript
'use client';

import { useEffect, useState } from 'react';
import { useRouter } from 'next/navigation';
import Link from 'next/link';
import { apiClient } from '@/lib/api';
import { isAuthenticated } from '@/lib/auth';
import { Order } from '@/types';

export default function MyPage() {
  const router = useRouter();
  const [activeTab, setActiveTab] = useState<'profile' | 'orders'>('profile');
  const [orders, setOrders] = useState<Order[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    if (!isAuthenticated()) {
      router.push('/login');
      return;
    }

    fetchOrders();
  }, []);

  const fetchOrders = async () => {
    try {
      const response = await apiClient.get<{ data: Order[] }>('/api/orders');
      
      if (response.success && response.data) {
        setOrders(response.data.data);
      }
    } catch (err) {
      console.error('주문 조회 실패:', err);
    } finally {
      setLoading(false);
    }
  };

  // ... 나머지 UI 코드
}
```

---

## 6. Header에서 인증 상태 확인

**파일**: `src/components/layout/Header.tsx`

```typescript
'use client';

import { useState, useEffect } from 'react';
import Link from 'next/link';
import { usePathname } from 'next/navigation';
import { isAuthenticated, getUser, logout } from '@/lib/auth';

export default function Header() {
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const [user, setUser] = useState<any>(null);
  const pathname = usePathname();

  useEffect(() => {
    setIsLoggedIn(isAuthenticated());
    setUser(getUser());
  }, [pathname]); // 경로 변경 시 재확인

  const handleLogout = () => {
    logout();
    setIsLoggedIn(false);
    setUser(null);
    window.location.href = '/';
  };

  // ... 나머지 코드에서 isLoggedIn과 user 사용
}
```

---

## 🎯 핵심 포인트

1. **환경 변수**: `.env.local`에 `NEXT_PUBLIC_API_BASE_URL=http://localhost:8000` 설정
2. **에러 처리**: 모든 API 호출에 try-catch 사용
3. **로딩 상태**: 사용자 경험을 위한 로딩 표시
4. **인증 체크**: 보호된 페이지에서 `isAuthenticated()` 확인
5. **토큰 관리**: `setToken()`, `getToken()`, `logout()` 사용

---

이제 실제로 API를 연동할 수 있습니다! 🚀
