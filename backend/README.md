# SVC Tour - Laravel Backend

여행사 홈페이지 백엔드 API 서버입니다.

## 기술 스택

- **프레임워크**: Laravel 11
- **데이터베이스**: MySQL
- **관리 도구**: phpMyAdmin

## 프로젝트 구조

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── TourController.php
│   │   │   │   ├── OrderController.php
│   │   │   │   └── InquiryController.php
│   │   │   ├── Web/
│   │   │   │   ├── AboutController.php
│   │   │   │   ├── ContactController.php
│   │   │   │   └── AdminController.php
│   │   │   └── PaymentController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Tour.php
│   │   ├── Order.php
│   │   ├── Payment.php
│   │   └── Inquiry.php
│   └── Services/
│       └── PaymentService.php
├── database/
│   └── migrations/
│       ├── 2024_01_01_000001_create_users_table.php
│       ├── 2024_01_01_000002_create_tours_table.php
│       ├── 2024_01_01_000003_create_inquiries_table.php
│       ├── 2024_01_01_000004_create_orders_table.php
│       └── 2024_01_01_000005_create_payments_table.php
├── routes/
│   ├── web.php
│   └── api.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php
│       │   ├── header.blade.php
│       │   └── footer.blade.php
│       └── ...
├── .env.example
└── composer.json
```

## 설치 방법

### 1. Composer 설치 (없는 경우)

```bash
# macOS
brew install composer

# 또는 직접 다운로드
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php
php -r "unlink('composer-setup.php');"
sudo mv composer.phar /usr/local/bin/composer
```

### 2. Laravel 프로젝트 생성

```bash
cd /Users/kyoungho/Desktop/svctour
composer create-project laravel/laravel backend
cd backend
```

또는 이미 생성된 경우:

```bash
cd backend
composer install
```

### 3. 환경 변수 설정

```bash
cp .env.example .env
php artisan key:generate
```

`.env` 파일 편집:

```env
APP_NAME="SVC Tour"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=svctour
DB_USERNAME=root
DB_PASSWORD=

# PG 결제 설정 (나중에 추가)
PG_PROVIDER=  # 예: toss, iamport, nicepay
PG_API_KEY=
PG_SECRET_KEY=
PG_MERCHANT_ID=
```

### 4. 데이터베이스 생성

phpMyAdmin 또는 터미널에서:

```sql
CREATE DATABASE svctour CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. 마이그레이션 실행

```bash
php artisan migrate
```

### 6. 개발 서버 실행

```bash
php artisan serve
```

서버 주소: http://localhost:8000

## API 엔드포인트

### 인증
- `POST /api/login` - 로그인
- `POST /api/logout` - 로그아웃
- `GET /api/user` - 현재 사용자 정보

### 투어
- `GET /api/tours` - 투어 목록
- `GET /api/tours/{id}` - 투어 상세
- `GET /api/tours?category=k-culture` - 카테고리별 목록

### 주문
- `POST /api/orders` - 주문 생성
- `GET /api/orders` - 내 주문 목록
- `GET /api/orders/{id}` - 주문 상세

### 결제
- `POST /pg/callback` - PG 결제 콜백 (웹훅)

### 문의
- `POST /api/inquiries` - 문의하기

## 웹 라우트

- `/` - 홈 (선택사항)
- `/about` - 회사소개
- `/contact` - 문의하기
- `/login` - 로그인
- `/mypage` - 마이페이지
- `/admin` - 관리자 페이지

## 관리자 페이지

- `/admin/orders` - 주문 관리
- `/admin/inquiries` - 문의 관리
- `/admin/tours` - 투어 관리

## 주의사항

- PG 키는 `.env`에만 저장하고 절대 하드코딩하지 마세요
- 결제 콜백은 idempotency 처리가 필수입니다
- 프로덕션 환경에서는 `APP_DEBUG=false`로 설정하세요
