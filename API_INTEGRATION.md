# Next.js ↔ Laravel API 연동 가이드

Next.js 프론트엔드와 Laravel 백엔드 API를 연동하는 방법입니다.

---

## 📋 사전 준비

### 1. 환경 변수 설정

#### Next.js 프론트엔드 (`.env.local`)

프로젝트 루트에 `.env.local` 파일 생성:

```env
NEXT_PUBLIC_API_BASE_URL=http://localhost:8000
```

**중요**: `NEXT_PUBLIC_` 접두사가 있어야 클라이언트에서 접근 가능합니다.

#### Laravel 백엔드 (`.env`)

`backend/.env` 파일에 CORS 설정 추가:

```env
SANCTUM_STATEFUL_DOMAINS=localhost:3000
SESSION_DOMAIN=localhost

# CORS 설정 (config/cors.php에서도 확인)
```

---

## 🔧 CORS 설정 (Laravel)

Laravel에서 CORS를 허용해야 합니다.

### 1. config/cors.php 확인

```php
<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['http://localhost:3000'], // Next.js 주소
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => true,
];
```

### 2. CORS 미들웨어 확인

`bootstrap/app.php`에서 CORS 미들웨어가 활성화되어 있는지 확인:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->api(prepend: [
        \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
    ]);
})
```

---

## 🔌 API 연동 방법

### 1. 환경 변수 확인

Next.js에서 API 주소가 올바른지 확인:

```typescript
// src/lib/api.ts
const API_BASE_URL = process.env.NEXT_PUBLIC_API_BASE_URL || 'http://localhost:8000';
```

**주의**: Laravel API는 `/api` prefix가 있으므로, 실제 엔드포인트는:
- `http://localhost:8000/api/tours`
- `http://localhost:8000/api/login`

하지만 `apiClient`는 이미 `/api`를 포함하므로:
- `apiClient.get('/tours')` → `http://localhost:8000/api/tours`

---

## 📝 실제 연동 예시

### 예시 1: 로그인 페이지 연동

**파일**: `src/app/login/page.tsx`

```typescript
'use client';

import { useState } from 'react';
import { useRouter } from 'next/navigation';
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

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsLoading(true);
    setError('');

    try {
      const response = await login(formData.email, formData.password);
      
      if (response.success && response.data) {
        // 토큰 저장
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

  // ... 나머지 코드
}
```

### 예시 2: 투어 목록 조회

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
      const response = await apiClient.get<{ data: Tour[] }>('/tours');
      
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

  if (loading) return <div>로딩 중...</div>;
  if (error) return <div>에러: {error}</div>;

  return (
    <div className="py-12">
      <div className="container mx-auto px-4">
        <h1 className="text-4xl font-bold mb-4">전체 투어</h1>
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          {tours.map((tour) => (
            <TourCard key={tour.id} tour={tour} />
          ))}
        </div>
      </div>
    </div>
  );
}
```

### 예시 3: 카테고리별 투어 조회

**파일**: `src/app/k-culture/page.tsx`

```typescript
'use client';

import { useEffect, useState } from 'react';
import { apiClient } from '@/lib/api';
import { Tour } from '@/types';
import TourCard from '@/components/tour/TourCard';

export default function KCulturePage() {
  const [tours, setTours] = useState<Tour[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchTours();
  }, []);

  const fetchTours = async () => {
    try {
      // 카테고리 필터 포함
      const response = await apiClient.get<{ data: Tour[] }>('/tours?category=k-culture');
      
      if (response.success && response.data) {
        setTours(response.data.data);
      }
    } catch (err) {
      console.error('투어 조회 실패:', err);
    } finally {
      setLoading(false);
    }
  };

  // ... 나머지 코드
}
```

### 예시 4: 문의하기 연동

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

  // ... 나머지 코드
}
```

### 예시 5: 주문 생성

**파일**: `src/app/tours/[id]/page.tsx`

```typescript
'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import { apiClient, createOrder } from '@/lib/api';
import { isAuthenticated } from '@/lib/auth';

export default function TourDetailPage({ params }: { params: { id: string } }) {
  const router = useRouter();
  const [tour, setTour] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchTour();
  }, [params.id]);

  const fetchTour = async () => {
    try {
      const response = await apiClient.get(`/tours/${params.id}`);
      if (response.success && response.data) {
        setTour(response.data.data);
      }
    } catch (err) {
      console.error('투어 조회 실패:', err);
    } finally {
      setLoading(false);
    }
  };

  const handleReserve = async () => {
    // 로그인 체크
    if (!isAuthenticated()) {
      router.push('/login');
      return;
    }

    try {
      const response = await createOrder({
        tourId: parseInt(params.id),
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

  // ... 나머지 코드
}
```

### 예시 6: 마이페이지 - 주문 목록

**파일**: `src/app/mypage/page.tsx`

```typescript
'use client';

import { useEffect, useState } from 'react';
import { useRouter } from 'next/navigation';
import { apiClient } from '@/lib/api';
import { isAuthenticated } from '@/lib/auth';
import { Order } from '@/types';

export default function MyPage() {
  const router = useRouter();
  const [orders, setOrders] = useState<Order[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    // 로그인 체크
    if (!isAuthenticated()) {
      router.push('/login');
      return;
    }

    fetchOrders();
  }, []);

  const fetchOrders = async () => {
    try {
      const response = await apiClient.get<{ data: Order[] }>('/orders');
      
      if (response.success && response.data) {
        setOrders(response.data.data);
      }
    } catch (err) {
      console.error('주문 조회 실패:', err);
    } finally {
      setLoading(false);
    }
  };

  // ... 나머지 코드
}
```

---

## 🔐 인증 처리

### Header 컴포넌트에서 인증 상태 확인

**파일**: `src/components/layout/Header.tsx`

```typescript
'use client';

import { useState, useEffect } from 'react';
import { isAuthenticated, getUser } from '@/lib/auth';

export default function Header() {
  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const [user, setUser] = useState(null);

  useEffect(() => {
    setIsLoggedIn(isAuthenticated());
    setUser(getUser());
  }, []);

  // ... 나머지 코드
}
```

---

## 🧪 테스트 방법

### 1. 서버 실행

**터미널 1 - Laravel 백엔드**:
```bash
cd backend
php artisan serve
# http://localhost:8000
```

**터미널 2 - Next.js 프론트엔드**:
```bash
npm run dev
# http://localhost:3000
```

### 2. API 테스트

#### 투어 목록 조회
```bash
curl http://localhost:8000/api/tours
```

#### 로그인 테스트
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@svctour.com",
    "password": "비밀번호"
  }'
```

#### 인증 필요 API 테스트
```bash
curl http://localhost:8000/api/orders \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### 3. 브라우저에서 테스트

1. http://localhost:3000 접속
2. 개발자 도구 (F12) → Network 탭 열기
3. 페이지 이동/작업 시 API 요청 확인
4. 응답 데이터 확인

---

## ❓ 문제 해결

### 문제 1: CORS 오류

**증상**: `Access to fetch at 'http://localhost:8000/api/...' from origin 'http://localhost:3000' has been blocked by CORS policy`

**해결**:
1. Laravel `config/cors.php` 확인
2. `allowed_origins`에 `http://localhost:3000` 추가
3. `php artisan config:clear` 실행

### 문제 2: 401 Unauthorized

**증상**: 인증 필요 API 호출 시 401 오류

**해결**:
1. 로그인 후 토큰이 localStorage에 저장되었는지 확인
2. API 호출 시 `Authorization: Bearer {token}` 헤더 포함 확인
3. 토큰 만료 시 재로그인 필요

### 문제 3: API 응답 형식 불일치

**증상**: `response.data`가 undefined

**해결**:
1. Laravel API 응답 형식 확인
2. `apiClient`의 응답 파싱 로직 확인
3. 실제 응답 구조에 맞게 코드 수정

### 문제 4: 환경 변수 인식 안 됨

**증상**: `NEXT_PUBLIC_API_BASE_URL`이 undefined

**해결**:
1. `.env.local` 파일이 프로젝트 루트에 있는지 확인
2. `NEXT_PUBLIC_` 접두사 확인
3. 개발 서버 재시작 (`npm run dev`)

---

## 📚 참고 자료

- [Next.js 환경 변수](https://nextjs.org/docs/app/building-your-application/configuring/environment-variables)
- [Laravel Sanctum](https://laravel.com/docs/sanctum)
- [CORS 설정](https://laravel.com/docs/cors)

---

## ✅ 체크리스트

- [ ] `.env.local` 파일 생성 및 API URL 설정
- [ ] Laravel CORS 설정 확인
- [ ] 로그인 페이지 API 연동
- [ ] 투어 목록/상세 API 연동
- [ ] 문의하기 API 연동
- [ ] 주문 생성 API 연동
- [ ] 마이페이지 주문 목록 API 연동
- [ ] 인증 토큰 관리 확인
- [ ] 에러 처리 구현

---

이제 실제로 API를 연동할 준비가 되었습니다! 🚀
