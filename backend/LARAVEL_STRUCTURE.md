# Laravel 백엔드 프로젝트 구조

## 📁 폴더 구조

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/                    # API 컨트롤러 (Next.js 연동)
│   │   │   │   ├── AuthController.php  # 로그인/로그아웃
│   │   │   │   ├── TourController.php  # 투어 목록/상세
│   │   │   │   ├── OrderController.php # 주문 생성/조회
│   │   │   │   └── InquiryController.php # 문의하기
│   │   │   ├── Web/                    # 웹 컨트롤러 (Blade 템플릿)
│   │   │   │   ├── AboutController.php
│   │   │   │   ├── ContactController.php
│   │   │   │   └── AdminController.php # 관리자 페이지
│   │   │   └── PaymentController.php   # PG 결제 콜백
│   │   └── Middleware/
│   │       └── AdminMiddleware.php     # 관리자 권한 체크
│   ├── Models/                         # Eloquent 모델
│   │   ├── User.php
│   │   ├── Tour.php
│   │   ├── Order.php
│   │   ├── Payment.php
│   │   └── Inquiry.php
│   └── Services/                       # 비즈니스 로직
│       └── PaymentService.php          # PG 결제 서비스
├── bootstrap/
│   └── app.php                         # 미들웨어 등록
├── config/                             # 설정 파일
├── database/
│   └── migrations/                     # 마이그레이션 파일
│       ├── 2024_01_01_000001_create_users_table.php
│       ├── 2024_01_01_000002_create_tours_table.php
│       ├── 2024_01_01_000003_create_inquiries_table.php
│       ├── 2024_01_01_000004_create_orders_table.php
│       └── 2024_01_01_000005_create_payments_table.php
├── public/                             # 웹 루트
├── resources/
│   └── views/                          # Blade 템플릿
│       ├── layouts/
│       │   ├── app.blade.php           # 메인 레이아웃
│       │   ├── header.blade.php        # 헤더 (반응형)
│       │   └── footer.blade.php        # 푸터
│       ├── about.blade.php
│       ├── contact.blade.php
│       └── admin/                      # 관리자 페이지 (추후 구현)
├── routes/
│   ├── web.php                         # 웹 라우트
│   └── api.php                         # API 라우트
├── storage/                            # 로그, 캐시 등
├── .env.example                        # 환경 변수 예시
├── composer.json                       # PHP 의존성
├── README.md                           # 프로젝트 설명
├── INSTALLATION.md                     # 설치 가이드
├── DATABASE_GUIDE.md                   # DB 가이드
└── LARAVEL_STRUCTURE.md                # 이 파일
```

---

## 🛣️ 라우팅

### 웹 라우트 (`routes/web.php`)

| 경로 | 메서드 | 컨트롤러 | 설명 |
|------|--------|----------|------|
| `/` | GET | - | 홈 (선택사항) |
| `/about` | GET | AboutController | 회사소개 |
| `/contact` | GET/POST | ContactController | 문의하기 |
| `/login` | GET | - | 로그인 (API로 리다이렉트) |
| `/mypage` | GET | - | 마이페이지 (인증 필요) |
| `/logout` | POST | - | 로그아웃 (인증 필요) |
| `/admin` | GET | AdminController | 관리자 대시보드 |
| `/admin/orders` | GET | AdminController | 주문 관리 |
| `/admin/inquiries` | GET | AdminController | 문의 관리 |
| `/admin/tours` | GET | AdminController | 투어 관리 |

### API 라우트 (`routes/api.php`)

| 경로 | 메서드 | 컨트롤러 | 인증 | 설명 |
|------|--------|----------|------|------|
| `/api/tours` | GET | TourController | ❌ | 투어 목록 |
| `/api/tours/{id}` | GET | TourController | ❌ | 투어 상세 |
| `/api/login` | POST | AuthController | ❌ | 로그인 |
| `/api/logout` | POST | AuthController | ✅ | 로그아웃 |
| `/api/user` | GET | - | ✅ | 현재 사용자 정보 |
| `/api/orders` | GET/POST | OrderController | ✅ | 주문 목록/생성 |
| `/api/orders/{id}` | GET | OrderController | ✅ | 주문 상세 |
| `/api/inquiries` | POST | InquiryController | ❌ | 문의하기 |
| `/pg/callback` | POST | PaymentController | ❌ | PG 결제 콜백 |

---

## 🗄️ 데이터베이스

### 테이블 관계

```
users (1) ────< (N) orders
                     |
                     | (1)
                     └──> payments (1)

tours (1) ────< (N) orders

users (1) ────< (N) inquiries (answered_by)
```

### 주요 필드

#### users
- `id`, `name`, `email`, `password`, `phone`, `role` (user/admin)

#### tours
- `id`, `title`, `description`, `category`, `price`, `duration`, `location`, `is_active`

#### orders
- `id`, `order_number`, `user_id`, `tour_id`, `quantity`, `total_price`, `status`
- 상태: `pending` → `paid` → `confirmed` → `canceled`/`refunded`

#### payments
- `id`, `order_id`, `transaction_id` (UNIQUE), `amount`, `status`, `raw_response`
- Idempotency: `transaction_id`로 중복 콜백 방지

#### inquiries
- `id`, `name`, `email`, `subject`, `message`, `status`, `answered_by`

---

## 🔐 인증

### Laravel Sanctum 사용

- API 인증: Bearer Token
- 웹 인증: Session (선택사항)

### 미들웨어

- `auth:sanctum`: API 인증 필요
- `admin`: 관리자 권한 필요

---

## 💳 결제 (PG) 연동 구조

### 결제 흐름

```
1. 주문 생성 (Order)
   ↓
2. PG사 결제 요청 (PaymentService::createPaymentRequest)
   ↓
3. PG사 결제 진행 (클라이언트)
   ↓
4. PG사 콜백 (/pg/callback)
   ↓
5. PaymentController::callback
   - 중복 체크 (transaction_id)
   - 결제 정보 저장
   - 주문 상태 업데이트
```

### 주의사항

1. **검증**: PG사에서 제공하는 검증 로직 필수 (`PaymentService::verifyPayment`)
2. **Idempotency**: `transaction_id`로 중복 처리 방지
3. **트랜잭션**: 결제 처리 시 DB 트랜잭션 사용
4. **로깅**: 모든 결제 이벤트 로그 기록

### 환경 변수

```env
# PG 결제 설정
PG_PROVIDER=toss  # toss, iamport, nicepay 등
PG_API_KEY=your_api_key
PG_SECRET_KEY=your_secret_key
PG_MERCHANT_ID=your_merchant_id
PG_TEST_MODE=true
```

**절대 하드코딩하지 말고 `.env`에만 저장!**

---

## 📝 컨트롤러 구조

### API 컨트롤러

- `AuthController`: 인증 (로그인, 로그아웃)
- `TourController`: 투어 조회
- `OrderController`: 주문 관리
- `InquiryController`: 문의하기

### 웹 컨트롤러

- `AboutController`: 회사소개 페이지
- `ContactController`: 문의하기 폼
- `AdminController`: 관리자 페이지

### 결제 컨트롤러

- `PaymentController`: PG 콜백 처리

---

## 🎨 Blade 템플릿

### 레이아웃

- `layouts/app.blade.php`: 메인 레이아웃
- `layouts/header.blade.php`: 반응형 헤더 (모바일 메뉴 포함)
- `layouts/footer.blade.php`: 푸터

### 페이지

- `about.blade.php`: 회사소개
- `contact.blade.php`: 문의하기 폼

---

## 🔧 서비스 레이어

### PaymentService

PG 결제 관련 비즈니스 로직:

- `createPaymentRequest()`: 결제 요청 생성
- `verifyPayment()`: 결제 검증
- `refund()`: 환불 처리
- `getPaymentStatus()`: 결제 상태 조회

**향후 PG사별 구현 예정**:
- TossPaymentsService
- IamportService
- NicePayService

---

## 🚀 실행 방법

### 개발 서버

```bash
cd backend
php artisan serve
```

서버 주소: http://localhost:8000

### 마이그레이션

```bash
php artisan migrate
```

### 관리자 계정 생성

```bash
php artisan tinker

User::create([
    'name' => '관리자',
    'email' => 'admin@svctour.com',
    'password' => Hash::make('비밀번호'),
    'role' => 'admin',
]);
```

---

## 📚 문서

- `README.md`: 프로젝트 개요
- `INSTALLATION.md`: 설치 가이드
- `DATABASE_GUIDE.md`: DB 테이블 설명
- `LARAVEL_STRUCTURE.md`: 이 파일

---

## 🔗 Next.js 프론트엔드 연동

프론트엔드 API 주소 설정:

`.env.local` (Next.js):
```env
NEXT_PUBLIC_API_BASE_URL=http://localhost:8000
```

CORS 설정 (Laravel):

`.env` (Laravel):
```env
SANCTUM_STATEFUL_DOMAINS=localhost:3000
SESSION_DOMAIN=localhost
```

---

## ✅ 체크리스트

- [x] 마이그레이션 파일 생성
- [x] 모델 및 관계 설정
- [x] API 컨트롤러 구현
- [x] 웹 컨트롤러 구현
- [x] 결제 서비스 구조 설계
- [x] Blade 템플릿 생성
- [x] 라우팅 설정
- [x] 관리자 미들웨어
- [ ] 관리자 페이지 템플릿 (추후 구현)
- [ ] PG사 실제 연동 (추후 구현)
- [ ] 이메일 알림 (추후 구현)

---

## 🎯 다음 단계

1. **PG 결제 연동**: `PaymentService` 구현
2. **이메일 알림**: 결제 완료, 주문 확정 등
3. **관리자 페이지**: Blade 템플릿 완성
4. **API 문서화**: Swagger/OpenAPI
5. **테스트**: Unit Test, Feature Test 작성
