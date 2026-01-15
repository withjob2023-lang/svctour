# 데이터베이스 가이드

phpMyAdmin에서 확인할 수 있는 테이블 구조입니다.

## 테이블 목록

1. `users` - 사용자 정보
2. `tours` - 투어 상품
3. `inquiries` - 문의 내역
4. `orders` - 주문 내역
5. `payments` - 결제 정보

---

## 1. users 테이블

### 필드
| 필드명 | 타입 | 설명 |
|--------|------|------|
| id | BIGINT (PK) | 사용자 ID |
| name | VARCHAR(255) | 이름 |
| email | VARCHAR(255) UNIQUE | 이메일 (로그인 ID) |
| email_verified_at | TIMESTAMP NULL | 이메일 인증 시간 |
| password | VARCHAR(255) | 비밀번호 (해시) |
| phone | VARCHAR(255) NULL | 전화번호 |
| role | ENUM('user', 'admin') | 역할 (기본값: 'user') |
| remember_token | VARCHAR(100) NULL | 자동 로그인 토큰 |
| created_at | TIMESTAMP | 생성 시간 |
| updated_at | TIMESTAMP | 수정 시간 |

### 인덱스
- `email` (UNIQUE)

### 관리자 계정 생성 (SQL)

```sql
INSERT INTO users (name, email, password, role, created_at, updated_at)
VALUES (
    '관리자',
    'admin@svctour.com',
    '$2y$12$YourHashedPasswordHere',  -- php artisan tinker에서 Hash::make('비밀번호') 결과 사용
    'admin',
    NOW(),
    NOW()
);
```

또는 Laravel에서:

```php
php artisan tinker
User::create([
    'name' => '관리자',
    'email' => 'admin@svctour.com',
    'password' => Hash::make('비밀번호'),
    'role' => 'admin',
]);
```

---

## 2. tours 테이블

### 필드
| 필드명 | 타입 | 설명 |
|--------|------|------|
| id | BIGINT (PK) | 투어 ID |
| title | VARCHAR(255) | 투어 제목 |
| description | TEXT | 투어 설명 |
| category | ENUM('general', 'k-culture', 'vip') | 카테고리 (기본값: 'general') |
| price | DECIMAL(10,2) | 가격 |
| duration | VARCHAR(255) | 기간 (예: "3일 2박") |
| location | VARCHAR(255) | 위치 |
| image_url | VARCHAR(255) NULL | 이미지 URL |
| max_participants | INT NULL | 최대 인원수 |
| available_dates | JSON NULL | 출발 가능 일정 배열 |
| is_active | BOOLEAN | 활성화 여부 (기본값: true) |
| created_at | TIMESTAMP | 생성 시간 |
| updated_at | TIMESTAMP | 수정 시간 |

### 인덱스
- `category`
- `is_active`

### 샘플 데이터 (SQL)

```sql
INSERT INTO tours (title, description, category, price, duration, location, image_url, max_participants, available_dates, is_active, created_at, updated_at)
VALUES (
    '서울 한옥마을 K-컬처 체험',
    '전통 한옥에서의 숙박과 한복 체험, 한국 전통 문화를 깊이 경험할 수 있는 투어입니다.',
    'k-culture',
    150000.00,
    '2일 1박',
    '서울 종로구',
    'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=800',
    10,
    '["2024-06-15", "2024-06-22", "2024-06-29"]',
    1,
    NOW(),
    NOW()
);
```

---

## 3. inquiries 테이블

### 필드
| 필드명 | 타입 | 설명 |
|--------|------|------|
| id | BIGINT (PK) | 문의 ID |
| name | VARCHAR(255) | 문의자 이름 |
| email | VARCHAR(255) | 이메일 |
| phone | VARCHAR(255) NULL | 전화번호 |
| subject | VARCHAR(255) | 제목 |
| message | TEXT | 문의 내용 |
| status | ENUM('pending', 'answered') | 상태 (기본값: 'pending') |
| admin_notes | TEXT NULL | 관리자 메모 |
| answered_by | BIGINT NULL (FK) | 답변한 관리자 ID |
| answered_at | TIMESTAMP NULL | 답변 시간 |
| created_at | TIMESTAMP | 생성 시간 |
| updated_at | TIMESTAMP | 수정 시간 |

### 인덱스
- `status`
- `created_at`

### 외래키
- `answered_by` → `users.id`

---

## 4. orders 테이블

### 필드
| 필드명 | 타입 | 설명 |
|--------|------|------|
| id | BIGINT (PK) | 주문 ID |
| order_number | VARCHAR(255) UNIQUE | 주문번호 (예: ORD-20240101-0001) |
| user_id | BIGINT (FK) | 사용자 ID |
| tour_id | BIGINT (FK) | 투어 ID |
| quantity | INT | 인원수 |
| unit_price | DECIMAL(10,2) | 투어 단가 (주문 시점) |
| total_price | DECIMAL(10,2) | 총 금액 |
| tour_date | DATE | 투어 예정일 |
| status | ENUM('pending', 'paid', 'confirmed', 'canceled', 'refunded') | 상태 (기본값: 'pending') |
| cancel_reason | TEXT NULL | 취소 사유 |
| created_at | TIMESTAMP | 생성 시간 |
| updated_at | TIMESTAMP | 수정 시간 |

### 인덱스
- `order_number` (UNIQUE)
- `user_id`
- `status`
- `created_at`

### 외래키
- `user_id` → `users.id` (CASCADE DELETE)
- `tour_id` → `tours.id` (CASCADE DELETE)

### 주문 상태 흐름

```
pending (대기) 
  ↓ (결제 완료)
paid (결제 완료)
  ↓ (확정)
confirmed (확정)
  ↓ (취소)
canceled (취소)
  ↓ (환불)
refunded (환불)
```

---

## 5. payments 테이블

### 필드
| 필드명 | 타입 | 설명 |
|--------|------|------|
| id | BIGINT (PK) | 결제 ID |
| order_id | BIGINT (FK) | 주문 ID |
| transaction_id | VARCHAR(255) UNIQUE | PG사 거래번호 |
| payment_method | VARCHAR(255) NULL | 결제 수단 (card, bank 등) |
| amount | DECIMAL(10,2) | 결제 금액 |
| status | ENUM('pending', 'completed', 'failed', 'refunded') | 상태 (기본값: 'pending') |
| raw_response | JSON NULL | PG사 원본 응답 (검증용) |
| paid_at | TIMESTAMP NULL | 결제 완료 시간 |
| refunded_at | TIMESTAMP NULL | 환불 시간 |
| failure_reason | TEXT NULL | 실패 사유 |
| created_at | TIMESTAMP | 생성 시간 |
| updated_at | TIMESTAMP | 수정 시간 |

### 인덱스
- `transaction_id` (UNIQUE) - 중복 콜백 방지
- `order_id`
- `status`

### 외래키
- `order_id` → `orders.id` (CASCADE DELETE)

### 중복 콜백 방지 (Idempotency)

`transaction_id`가 UNIQUE이므로, 동일한 거래번호로는 한 번만 결제가 처리됩니다.

---

## phpMyAdmin에서 확인하기

### 1. 데이터베이스 연결

1. phpMyAdmin 접속: http://localhost/phpmyadmin
2. 데이터베이스 선택: `svctour`

### 2. 테이블 확인

- 좌측 메뉴에서 `svctour` 데이터베이스 선택
- 모든 테이블 목록 확인

### 3. 데이터 조회

- 테이블 이름 클릭 → **검색** 탭에서 데이터 조회
- 또는 **SQL** 탭에서 직접 쿼리 실행

### 4. 샘플 쿼리

```sql
-- 활성화된 투어 목록
SELECT * FROM tours WHERE is_active = 1 ORDER BY created_at DESC;

-- 대기 중인 주문
SELECT o.*, u.name, t.title 
FROM orders o
JOIN users u ON o.user_id = u.id
JOIN tours t ON o.tour_id = t.id
WHERE o.status = 'pending'
ORDER BY o.created_at DESC;

-- 대기 중인 문의
SELECT * FROM inquiries WHERE status = 'pending' ORDER BY created_at DESC;

-- 결제 완료된 주문
SELECT p.*, o.order_number, o.total_price
FROM payments p
JOIN orders o ON p.order_id = o.id
WHERE p.status = 'completed'
ORDER BY p.paid_at DESC;
```

---

## 마이그레이션 실행

Laravel에서 마이그레이션을 실행하면 위 테이블들이 자동으로 생성됩니다:

```bash
cd backend
php artisan migrate
```

마이그레이션 롤백 (주의: 데이터 삭제됨):

```bash
php artisan migrate:rollback
```

특정 마이그레이션만 롤백:

```bash
php artisan migrate:rollback --step=1
```

---

## 주의사항

1. **트랜잭션**: 주문 생성과 결제 처리는 트랜잭션으로 처리되어야 합니다.
2. **Idempotency**: 결제 콜백은 중복 호출될 수 있으므로 `transaction_id`로 중복 체크가 필수입니다.
3. **소프트 삭제**: 필요한 경우 `deleted_at` 컬럼을 추가하여 소프트 삭제를 구현할 수 있습니다.
4. **인덱스**: 자주 조회하는 필드에는 인덱스를 추가하여 성능을 최적화합니다.
