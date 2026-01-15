# SVC Tour - 여행사 홈페이지

Next.js App Router + TypeScript + Tailwind CSS 기반의 여행사 홈페이지입니다.

## 기술 스택

- **프론트엔드**: Next.js 14 (App Router) + TypeScript + Tailwind CSS
- **백엔드**: PHP + MySQL (향후 연동 예정)
- **DB 관리**: phpMyAdmin

## 프로젝트 구조

```
svctour/
├── src/
│   ├── app/                    # Next.js App Router 페이지
│   │   ├── page.tsx           # 홈페이지 (/)
│   │   ├── layout.tsx         # 루트 레이아웃
│   │   ├── about/             # 회사소개 (/about)
│   │   ├── tours/             # 투어 목록 및 상세
│   │   │   ├── page.tsx       # 투어 목록 (/tours)
│   │   │   └── [id]/          # 투어 상세 (/tours/:id)
│   │   ├── k-culture/         # K컬처투어 (/k-culture)
│   │   ├── vip/               # VIP투어 (/vip)
│   │   ├── contact/           # 문의하기 (/contact)
│   │   ├── login/             # 로그인 (/login)
│   │   └── mypage/            # 마이페이지 (/mypage)
│   ├── components/            # 재사용 가능한 컴포넌트
│   │   ├── layout/            # 레이아웃 컴포넌트
│   │   │   ├── Header.tsx
│   │   │   └── Footer.tsx
│   │   └── tour/              # 투어 관련 컴포넌트
│   │       ├── TourCard.tsx
│   │       └── ReviewCard.tsx
│   ├── data/                  # 더미 데이터
│   │   └── dummy.ts
│   ├── types/                 # TypeScript 타입 정의
│   │   └── index.ts
│   └── lib/                   # 유틸리티 및 헬퍼
│       ├── api.ts             # API 클라이언트 (향후 PHP 연동)
│       └── auth.ts            # 인증 유틸리티
├── public/                    # 정적 파일
├── package.json
├── tsconfig.json
├── tailwind.config.ts
└── next.config.mjs
```

## 주요 기능

### 구현 완료
- ✅ 반응형 레이아웃 (모바일 우선)
- ✅ 헤더/푸터 (모바일 햄버거 메뉴 포함)
- ✅ 홈페이지 (Hero, 카테고리, 추천 투어, 후기)
- ✅ 투어 목록 및 상세 페이지
- ✅ 카테고리별 투어 (K컬처투어, VIP투어)
- ✅ 회사소개, 문의하기, 로그인, 마이페이지
- ✅ 더미 데이터 구조
- ✅ TypeScript 타입 정의

### 향후 구현 예정 (PHP API 연동)
- 🔄 로그인/인증 API 연동
- 🔄 투어 데이터 API 연동
- 🔄 주문/예약 API 연동
- 🔄 결제(PG) 연동 (서버 중심 처리)
- 🔄 문의하기 API 연동

## 설치 및 실행

### 1. 의존성 설치

```bash
npm install
```

### 2. 개발 서버 실행

```bash
npm run dev
```

브라우저에서 [http://localhost:3000](http://localhost:3000)을 열어 확인할 수 있습니다.

### 3. 프로덕션 빌드

```bash
npm run build
npm start
```

## PHP API 연동 가이드

### 환경 변수 설정

`.env.local` 파일을 생성하고 API 베이스 URL을 설정하세요:

```env
NEXT_PUBLIC_API_BASE_URL=http://localhost/api
```

### 주요 API 엔드포인트

프로젝트 내 코드에 주석으로 명시된 API 엔드포인트:

1. **로그인**
   - `POST /api/login`
   - Body: `{ email: string, password: string }`
   - Response: `{ token: string, user: User }`

2. **주문 생성**
   - `POST /api/orders`
   - Body: `{ tourId: number, quantity: number, orderDate: string }`
   - Response: `{ order: Order }`

3. **결제 콜백**
   - `POST /api/payments/callback`
   - Body: `{ orderId: number, paymentMethod: string, transactionId: string }`
   - Response: `{ payment: Payment }`
   - ⚠️ **주의**: 결제는 반드시 서버(PHP) 중심으로 처리되어야 함

4. **문의하기**
   - `POST /api/inquiries`
   - Body: `{ name: string, email: string, phone?: string, subject: string, message: string }`
   - Response: `{ inquiry: Inquiry }`

### API 연동 예시

`/src/lib/api.ts` 파일의 함수들을 사용하여 API를 호출할 수 있습니다:

```typescript
import { login, createOrder } from '@/lib/api';

// 로그인
const result = await login('user@example.com', 'password');
if (result.success) {
  // 로그인 성공 처리
}

// 주문 생성
const orderResult = await createOrder({
  tourId: 1,
  quantity: 2,
  orderDate: '2024-06-15',
});
```

## 데이터베이스 엔티티

프로젝트는 다음 DB 테이블 구조를 고려하여 설계되었습니다:

- `users` - 사용자 정보
- `tours` - 투어 상품
- `orders` - 주문 내역
- `payments` - 결제 정보
- `inquiries` - 문의 내역

자세한 타입 정의는 `/src/types/index.ts` 파일을 참고하세요.

## 보안 주의사항

1. **PG 키 관리**: 결제 관련 키는 절대 클라이언트에 노출하지 마세요. 환경 변수로 관리하고 서버(PHP)에서만 사용하세요.

2. **결제 처리**: 모든 결제 처리는 서버(PHP)에서 수행되어야 합니다. 클라이언트는 결제 요청만 전송하고, 실제 결제 승인은 서버에서 처리하세요.

3. **인증 토큰**: JWT 등 인증 토큰은 localStorage에 저장되지만, 실제 운영 환경에서는 httpOnly 쿠키 사용을 권장합니다.

## 라이선스

이 프로젝트는 비공개 프로젝트입니다.
