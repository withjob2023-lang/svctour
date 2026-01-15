# API 연동 빠른 시작 가이드

## 🚀 3단계로 시작하기

### 1단계: 환경 변수 설정

**프로젝트 루트에 `.env.local` 파일 생성**:

```env
NEXT_PUBLIC_API_BASE_URL=http://localhost:8000
```

### 2단계: 서버 실행

**터미널 1 - Laravel 백엔드**:
```bash
cd backend
php artisan serve
```

**터미널 2 - Next.js 프론트엔드**:
```bash
npm run dev
```

### 3단계: API 연동 코드 적용

각 페이지에서 더미 데이터 대신 API를 호출하도록 수정합니다.

---

## 📝 주요 연동 포인트

### ✅ 이미 준비된 것

- `src/lib/api.ts` - API 클라이언트 함수들
- `src/lib/auth.ts` - 인증 유틸리티
- Laravel API 엔드포인트

### 🔄 수정이 필요한 파일

1. **로그인 페이지** (`src/app/login/page.tsx`)
   - 더미 처리 → 실제 API 호출

2. **투어 목록** (`src/app/tours/page.tsx`, `k-culture/page.tsx`, `vip/page.tsx`)
   - 더미 데이터 → API 호출

3. **투어 상세** (`src/app/tours/[id]/page.tsx`)
   - 더미 데이터 → API 호출

4. **문의하기** (`src/app/contact/page.tsx`)
   - 더미 처리 → 실제 API 호출

5. **마이페이지** (`src/app/mypage/page.tsx`)
   - 더미 데이터 → API 호출

---

## 💡 간단한 예시

### 투어 목록 가져오기

```typescript
import { apiClient } from '@/lib/api';

// 컴포넌트 내부
const [tours, setTours] = useState([]);

useEffect(() => {
  const fetchTours = async () => {
    const response = await apiClient.get('/api/tours');
    if (response.success) {
      setTours(response.data.data);
    }
  };
  fetchTours();
}, []);
```

### 로그인

```typescript
import { login } from '@/lib/api';
import { setToken, setUser } from '@/lib/auth';

const handleLogin = async (email: string, password: string) => {
  const response = await login(email, password);
  if (response.success && response.data) {
    setToken(response.data.token);
    setUser(response.data.user);
    // 로그인 성공!
  }
};
```

---

## 🧪 테스트

1. 브라우저에서 http://localhost:3000 접속
2. 개발자 도구 (F12) → Network 탭
3. 페이지 이동 시 API 요청 확인
4. 응답 데이터 확인

---

## ❓ 문제 해결

### CORS 오류가 나요?

Laravel `config/cors.php`에서:
```php
'allowed_origins' => ['http://localhost:3000'],
```

### API 응답이 안 와요?

1. Laravel 서버가 실행 중인지 확인 (`php artisan serve`)
2. `.env.local`의 API URL 확인
3. 브라우저 콘솔에서 에러 확인

---

자세한 내용은 `API_INTEGRATION.md`를 참고하세요! 📚
