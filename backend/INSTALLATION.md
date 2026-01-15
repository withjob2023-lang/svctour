# Laravel 백엔드 설치 및 실행 가이드

## 사전 준비

1. **PHP 8.2 이상**
2. **Composer** (PHP 패키지 관리자)
3. **MySQL 5.7 이상** 또는 **MariaDB 10.3 이상**
4. **phpMyAdmin** (선택사항, DB 관리용)

---

## 1단계: Composer 설치

### macOS

```bash
# Homebrew 사용
brew install composer

# 또는 직접 다운로드
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php
php -r "unlink('composer-setup.php');"
sudo mv composer.phar /usr/local/bin/composer
```

### Linux (Ubuntu/Debian)

```bash
sudo apt update
sudo apt install composer
```

### Windows

1. https://getcomposer.org/download/ 접속
2. Composer-Setup.exe 다운로드 및 실행

---

## 2단계: Laravel 프로젝트 생성

### 옵션 1: Composer로 생성 (권장)

```bash
cd /Users/kyoungho/Desktop/svctour
composer create-project laravel/laravel backend
cd backend
```

### 옵션 2: 이미 생성된 경우

이미 `backend` 폴더에 파일들이 있다면:

```bash
cd backend
composer install
```

---

## 3단계: 환경 변수 설정

```bash
# .env 파일 복사
cp .env.example .env

# 애플리케이션 키 생성
php artisan key:generate
```

`.env` 파일 편집:

```env
APP_NAME="SVC Tour"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=svctour
DB_USERNAME=root
DB_PASSWORD=your_password  # MySQL 비밀번호

# PG 결제 설정 (나중에 추가)
# PG_PROVIDER=
# PG_API_KEY=
# PG_SECRET_KEY=
# PG_MERCHANT_ID=
# PG_TEST_MODE=true

# CORS 설정 (Next.js 프론트엔드 연동 시)
SANCTUM_STATEFUL_DOMAINS=localhost:3000
SESSION_DOMAIN=localhost
```

---

## 4단계: 데이터베이스 생성

### 방법 1: phpMyAdmin 사용

1. http://localhost/phpmyadmin 접속
2. 좌측 상단 **새로 만들기** 클릭
3. 데이터베이스 이름: `svctour`
4. 정렬: `utf8mb4_unicode_ci`
5. **만들기** 클릭

### 방법 2: MySQL 명령줄 사용

```bash
mysql -u root -p

# MySQL 콘솔에서
CREATE DATABASE svctour CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

---

## 5단계: 마이그레이션 실행

```bash
cd backend
php artisan migrate
```

성공 메시지:
```
Migration table created successfully.
Migrating: 2024_01_01_000001_create_users_table
Migrated:  2024_01_01_000001_create_users_table (XX.XXms)
...
```

---

## 6단계: 관리자 계정 생성

```bash
php artisan tinker
```

Tinker에서:

```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => '관리자',
    'email' => 'admin@svctour.com',
    'password' => Hash::make('admin123'),
    'role' => 'admin',
]);

exit
```

또는 시더(Seeder) 사용:

```bash
php artisan make:seeder AdminUserSeeder
```

---

## 7단계: 개발 서버 실행

```bash
php artisan serve
```

서버 주소: http://localhost:8000

---

## 8단계: API 테스트

### 투어 목록 조회

```bash
curl http://localhost:8000/api/tours
```

### 로그인

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@svctour.com",
    "password": "admin123"
  }'
```

응답 예시:

```json
{
  "token": "1|xxxxxxxxxxxxx",
  "user": {
    "id": 1,
    "name": "관리자",
    "email": "admin@svctour.com",
    "role": "admin"
  }
}
```

### 인증 필요 API 호출

```bash
curl http://localhost:8000/api/user \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

---

## 9단계: 샘플 데이터 추가 (선택사항)

Tinker에서:

```php
php artisan tinker

use App\Models\Tour;

Tour::create([
    'title' => '서울 한옥마을 K-컬처 체험',
    'description' => '전통 한옥에서의 숙박과 한복 체험',
    'category' => 'k-culture',
    'price' => 150000,
    'duration' => '2일 1박',
    'location' => '서울 종로구',
    'max_participants' => 10,
    'available_dates' => ['2024-06-15', '2024-06-22'],
    'is_active' => true,
]);

exit
```

---

## 문제 해결

### 문제 1: Composer 명령어를 찾을 수 없음

```bash
# Composer 전역 설치 확인
which composer

# PATH 설정 확인
export PATH="$HOME/.composer/vendor/bin:$PATH"
```

### 문제 2: 데이터베이스 연결 오류

- `.env` 파일의 DB 설정 확인
- MySQL 서비스가 실행 중인지 확인
- 데이터베이스가 생성되었는지 확인

```bash
# MySQL 서비스 확인 (macOS)
brew services list

# MySQL 시작
brew services start mysql
```

### 문제 3: 마이그레이션 오류

```bash
# 마이그레이션 상태 확인
php artisan migrate:status

# 모든 마이그레이션 롤백 후 재실행
php artisan migrate:reset
php artisan migrate
```

### 문제 4: 권한 오류 (Linux)

```bash
# storage 및 bootstrap/cache 권한 설정
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 문제 5: 500 에러

```bash
# 로그 확인
tail -f storage/logs/laravel.log

# 캐시 클리어
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

---

## 프로덕션 배포 전 체크리스트

- [ ] `.env` 파일에서 `APP_DEBUG=false` 설정
- [ ] `.env` 파일에서 `APP_ENV=production` 설정
- [ ] `APP_KEY` 생성 확인
- [ ] 데이터베이스 백업
- [ ] PHP 최적화 설정 (`opcache` 등)
- [ ] `.env` 파일이 Git에 포함되지 않았는지 확인 (`.gitignore` 확인)

---

## 다음 단계

1. Next.js 프론트엔드와 API 연동
2. PG 결제 서비스 연동
3. 이메일 알림 설정
4. 관리자 페이지 커스터마이징

자세한 내용은 `README.md` 및 `DATABASE_GUIDE.md`를 참고하세요.
