# 프로젝트 구조 상세

## 권장 폴더 구조

```
svctour/
├── src/
│   ├── app/                          # Next.js App Router
│   │   ├── layout.tsx               # 루트 레이아웃 (Header, Footer 포함)
│   │   ├── page.tsx                 # 홈페이지 (/)
│   │   ├── globals.css              # 전역 스타일 (Tailwind CSS)
│   │   ├── not-found.tsx            # 404 페이지
│   │   ├── about/                   # 회사소개
│   │   │   └── page.tsx            # /about
│   │   ├── tours/                   # 투어 관련
│   │   │   ├── page.tsx            # 투어 목록 /tours
│   │   │   └── [id]/               # 동적 라우팅
│   │   │       └── page.tsx        # 투어 상세 /tours/:id
│   │   ├── k-culture/               # K컬처투어
│   │   │   └── page.tsx            # /k-culture
│   │   ├── vip/                     # VIP투어
│   │   │   └── page.tsx            # /vip
│   │   ├── contact/                 # 문의하기
│   │   │   └── page.tsx            # /contact
│   │   ├── login/                   # 로그인
│   │   │   └── page.tsx            # /login
│   │   └── mypage/                  # 마이페이지
│   │       └── page.tsx            # /mypage
│   ├── components/                  # 재사용 가능한 컴포넌트
│   │   ├── layout/
│   │   │   ├── Header.tsx          # 헤더 (모바일 메뉴 포함)
│   │   │   └── Footer.tsx          # 푸터
│   │   └── tour/
│   │       ├── TourCard.tsx        # 투어 카드 컴포넌트
│   │       └── ReviewCard.tsx      # 후기 카드 컴포넌트
│   ├── data/                        # 더미 데이터
│   │   └── dummy.ts                # 투어 및 후기 더미 데이터
│   ├── types/                       # TypeScript 타입 정의
│   │   └── index.ts                # User, Tour, Order, Payment, Inquiry 타입
│   └── lib/                         # 유틸리티 및 헬퍼 함수
│       ├── api.ts                  # API 클라이언트 (PHP 연동 준비)
│       └── auth.ts                 # 인증 관련 유틸리티
├── public/                          # 정적 파일 (이미지, 아이콘 등)
├── .env.local                       # 환경 변수 (API URL 등, .gitignore에 포함)
├── .gitignore
├── .eslintrc.json
├── next.config.mjs                  # Next.js 설정
├── package.json                     # 의존성 관리
├── postcss.config.mjs               # PostCSS 설정
├── tailwind.config.ts               # Tailwind CSS 설정
├── tsconfig.json                    # TypeScript 설정
├── README.md                        # 프로젝트 설명서
└── PROJECT_STRUCTURE.md            # 이 파일
```

## 주요 파일 역할

### 레이아웃 및 공통 컴포넌트
- `src/app/layout.tsx`: 모든 페이지에 공통으로 적용되는 레이아웃
- `src/components/layout/Header.tsx`: 반응형 헤더 (데스크톱/모바일 메뉴)
- `src/components/layout/Footer.tsx`: 푸터 정보

### 페이지
- `src/app/page.tsx`: 홈페이지 (Hero, 카테고리, 추천 투어, 후기)
- `src/app/tours/page.tsx`: 전체 투어 목록
- `src/app/tours/[id]/page.tsx`: 투어 상세 페이지
- `src/app/k-culture/page.tsx`: K컬처투어 목록
- `src/app/vip/page.tsx`: VIP투어 목록
- `src/app/about/page.tsx`: 회사소개
- `src/app/contact/page.tsx`: 문의하기 폼
- `src/app/login/page.tsx`: 로그인 페이지
- `src/app/mypage/page.tsx`: 마이페이지 (프로필, 예약 내역)

### 데이터 및 타입
- `src/types/index.ts`: 모든 데이터 타입 정의 (DB 스키마와 일치)
- `src/data/dummy.ts`: 더미 데이터 및 데이터 조회 함수

### 유틸리티
- `src/lib/api.ts`: API 클라이언트 (향후 PHP 백엔드 연동용)
- `src/lib/auth.ts`: 인증 관련 유틸리티 함수

## PHP API 연동 시 교체 지점

### 1. 데이터 조회
**현재**: `src/data/dummy.ts`의 함수 사용
**교체**: `src/lib/api.ts`의 API 클라이언트 사용

예시:
```typescript
// 현재 (더미)
import { getToursByCategory } from '@/data/dummy';
const tours = getToursByCategory('k-culture');

// 향후 (API)
import { apiClient } from '@/lib/api';
const response = await apiClient.get('/tours?category=k-culture');
const tours = response.data;
```

### 2. 로그인
**파일**: `src/app/login/page.tsx`
**교체 지점**: `handleSubmit` 함수 내부
**API**: `POST /api/login` (src/lib/api.ts의 `login` 함수 사용)

### 3. 주문/예약
**파일**: `src/app/tours/[id]/page.tsx`
**교체 지점**: 예약하기 버튼 클릭 핸들러
**API**: `POST /api/orders` (src/lib/api.ts의 `createOrder` 함수 사용)

### 4. 결제
**주의**: 결제는 반드시 서버(PHP) 중심으로 처리
- PG 키는 환경변수로 관리 (`.env` 파일)
- 클라이언트는 주문만 생성하고, 실제 결제 승인은 PHP에서 처리
- 결제 완료 후 콜백: `POST /api/payments/callback`

### 5. 문의하기
**파일**: `src/app/contact/page.tsx`
**교체 지점**: `handleSubmit` 함수 내부
**API**: `POST /api/inquiries` (src/lib/api.ts의 `createInquiry` 함수 사용)

## 환경 변수 설정

`.env.local` 파일 생성 (`.gitignore`에 포함됨):

```env
# API 베이스 URL
NEXT_PUBLIC_API_BASE_URL=http://localhost/api

# PHP 백엔드 URL (개발 환경)
# 프로덕션에서는 실제 도메인으로 변경
```

## 보안 체크리스트

- ✅ PG 키는 클라이언트에 노출되지 않음 (서버에서만 사용)
- ✅ 결제 처리는 서버(PHP) 중심으로 설계
- ✅ 인증 토큰은 localStorage에 저장 (프로덕션에서는 httpOnly 쿠키 권장)
- ✅ API 엔드포인트는 환경 변수로 관리

## 다음 단계 (PHP 백엔드 연동)

1. PHP API 서버 구축
2. MySQL 데이터베이스 테이블 생성 (src/types/index.ts 참고)
3. API 엔드포인트 구현
4. 프론트엔드의 더미 데이터 호출을 API 호출로 교체
5. PG 결제 연동 (PHP 서버에서 처리)
