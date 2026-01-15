# 🚀 배포 가이드 - 초보자용 상세 설명

Next.js 프로젝트를 실제 서버에 배포하는 완전 초보자용 가이드입니다.

---

## 📌 배포 전 알아야 할 것

### 배포란?
- **로컬 개발**: `npm run dev`로 `localhost:3000`에서만 볼 수 있음 (내 컴퓨터에서만)
- **배포**: 인터넷에 누구나 접속할 수 있게 만드는 것 (예: `https://my-website.com`)

### 배포의 필요성
- ✅ 전 세계 누구나 접속 가능
- ✅ 실서비스로 사용 가능
- ✅ HTTPS 보안 적용 (데이터 암호화)
- ✅ 빠른 속도 (CDN 사용)

---

## 🎯 추천: Vercel 배포 (가장 쉬움)

초보자에게 가장 추천하는 방법입니다. **무료**이고 **5분**이면 배포할 수 있습니다.

### Vercel이란?
- Next.js를 만든 회사가 제공하는 배포 서비스
- 무료로 사용 가능
- GitHub 연동으로 자동 배포
- SSL 인증서 자동 설정 (HTTPS)

### 비용
- **무료 플랜**: 무제한 프로젝트, 자동 HTTPS
- 개인 프로젝트나 소규모 서비스는 무료로 충분합니다

---

## 📝 방법 1: Vercel로 배포하기 (단계별)

### 준비물
1. GitHub 계정 (없으면 만들기: https://github.com)
2. 이메일 주소

### 1단계: GitHub에 코드 업로드

#### 1-1. Git 저장소 초기화

터미널에서 프로젝트 폴더로 이동:

```bash
cd /Users/kyoungho/Desktop/svctour
```

Git 초기화:

```bash
git init
```

#### 1-2. 파일 추가 및 커밋

```bash
# 모든 파일 추가
git add .

# 커밋 (저장)
git commit -m "첫 배포"
```

**참고**: `git commit` 명령이 안 되면 아래 설정 필요:

```bash
# 처음 한 번만 실행
git config --global user.name "본인이름"
git config --global user.email "본인이메일@example.com"
```

#### 1-3. GitHub에 저장소 만들기

1. https://github.com 접속
2. 로그인
3. 우측 상단 **+** 버튼 → **New repository** 클릭
4. 저장소 이름 입력 (예: `svctour`)
5. **Public** 선택 (무료)
6. **Create repository** 클릭

#### 1-4. 코드를 GitHub에 업로드

GitHub에서 나온 명령어 대신 아래 명령어 사용:

```bash
# GitHub 저장소 주소로 변경 (아래 주소는 예시)
git remote add origin https://github.com/당신의아이디/svctour.git

# 코드 업로드
git branch -M main
git push -u origin main
```

**업로드 시 GitHub 로그인 필요**:
- 사용자명: GitHub 아이디
- 비밀번호: GitHub Personal Access Token 필요
  - GitHub → Settings → Developer settings → Personal access tokens → Tokens (classic)
  - Generate new token → `repo` 체크 → Generate
  - 생성된 토큰을 비밀번호로 사용

---

### 2단계: Vercel에 배포하기

#### 2-1. Vercel 가입

1. https://vercel.com 접속
2. **Sign Up** 클릭
3. **Continue with GitHub** 클릭 (GitHub 계정으로 로그인)

#### 2-2. 프로젝트 연결

1. Vercel 대시보드에서 **Add New...** → **Project** 클릭
2. **Import Git Repository** 섹션에서 방금 만든 `svctour` 저장소 찾기
3. **Import** 클릭

#### 2-3. 프로젝트 설정

- **Framework Preset**: Next.js (자동 감지됨)
- **Root Directory**: `./` (그대로 두기)
- **Build Command**: `npm run build` (자동 입력됨)
- **Output Directory**: `.next` (자동 입력됨)

#### 2-4. 환경 변수 설정 (선택사항)

PHP 백엔드 API 주소가 있다면:

1. **Environment Variables** 섹션 클릭
2. Key: `NEXT_PUBLIC_API_BASE_URL`
3. Value: `https://your-php-api.com/api`
4. **Save** 클릭

**아직 PHP API가 없다면**: 나중에 추가 가능

#### 2-5. 배포 시작

1. **Deploy** 버튼 클릭
2. 약 1-2분 대기
3. ✅ **Success!** 메시지 확인

#### 2-6. 배포 완료!

배포된 사이트 주소 예시:
```
https://svctour-abc123.vercel.app
```

또는 커스텀 도메인 (나중에 추가 가능):
```
https://svctour.com
```

---

### 3단계: 업데이트 배포하기

코드를 수정한 후 다시 배포하려면:

```bash
# 1. 변경사항 저장
git add .
git commit -m "수정 내용 설명"
git push

# 2. 자동으로 Vercel이 다시 배포함! (약 1-2분)
```

**Vercel의 장점**: GitHub에 코드를 푸시하면 자동으로 재배포됩니다!

---

## 🔧 방법 2: 자체 서버 배포 (고급)

VPS나 AWS 등 자체 서버가 있는 경우입니다.

### 준비물
- 리눅스 서버 (Ubuntu, CentOS 등)
- 서버 접속 권한 (SSH)
- 도메인 (선택사항, IP 주소만으로도 가능)

---

### 단계별 배포 가이드

#### 1단계: 서버 접속

```bash
# SSH로 서버 접속
ssh root@서버IP주소
# 또는
ssh 사용자명@서버IP주소
```

#### 2단계: Node.js 설치

```bash
# Ubuntu/Debian
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs

# 설치 확인
node --version  # v18.x.x 이상
npm --version
```

#### 3단계: 프로젝트 파일 업로드

**방법 A: Git 사용 (권장)**

```bash
# 서버에서
cd /var/www  # 또는 원하는 폴더
git clone https://github.com/당신의아이디/svctour.git
cd svctour
npm install
npm run build
```

**방법 B: FTP/SFTP 사용**

- FileZilla 같은 프로그램 사용
- 프로젝트 전체 폴더를 서버에 업로드
- 서버에서 `npm install` 실행

#### 4단계: PM2로 앱 실행

PM2는 Node.js 앱을 백그라운드에서 실행해주는 프로그램입니다.

```bash
# PM2 설치
sudo npm install -g pm2

# 앱 실행
cd /var/www/svctour
pm2 start npm --name "svctour" -- start

# 상태 확인
pm2 status

# 서버 재부팅 시 자동 실행 설정
pm2 startup
pm2 save
```

#### 5단계: Nginx 웹서버 설정

Nginx는 외부에서 접속을 받아서 Node.js 앱으로 전달해주는 웹서버입니다.

```bash
# Nginx 설치 (Ubuntu/Debian)
sudo apt update
sudo apt install nginx

# 설정 파일 생성
sudo nano /etc/nginx/sites-available/svctour
```

아래 내용 입력:

```nginx
server {
    listen 80;
    server_name your-domain.com;  # 도메인이 없다면 서버IP주소

    location / {
        proxy_pass http://localhost:3000;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection 'upgrade';
        proxy_set_header Host $host;
        proxy_cache_bypass $http_upgrade;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}
```

저장: `Ctrl + X` → `Y` → `Enter`

```bash
# 설정 활성화
sudo ln -s /etc/nginx/sites-available/svctour /etc/nginx/sites-enabled/

# 설정 확인
sudo nginx -t

# Nginx 재시작
sudo systemctl restart nginx
```

#### 6단계: 방화벽 설정

```bash
# Ubuntu UFW
sudo ufw allow 80/tcp   # HTTP
sudo ufw allow 443/tcp  # HTTPS
sudo ufw allow 22/tcp   # SSH (필수!)
sudo ufw enable
```

#### 7단계: SSL 인증서 (HTTPS)

Let's Encrypt로 무료 SSL 인증서 발급:

```bash
# Certbot 설치
sudo apt install certbot python3-certbot-nginx

# SSL 인증서 발급 (도메인이 있어야 함)
sudo certbot --nginx -d your-domain.com

# 자동 갱신 설정 (이미 자동 설정됨)
sudo certbot renew --dry-run
```

도메인이 없다면 IP 주소로도 접속 가능하지만 HTTPS는 사용 불가합니다.

#### 8단계: 환경 변수 설정

```bash
cd /var/www/svctour
nano .env.production
```

```env
NEXT_PUBLIC_API_BASE_URL=https://your-php-api.com/api
NODE_ENV=production
```

PM2 재시작:

```bash
pm2 restart svctour
```

---

## 🔗 PHP 백엔드와 함께 배포하기

PHP API와 Next.js를 같은 서버에 배포하는 경우:

### 폴더 구조 예시

```
/var/www/
├── api/              # PHP API (예: /var/www/html)
│   ├── index.php
│   └── ...
└── svctour/          # Next.js 앱
    ├── .next/
    └── ...
```

### Nginx 설정 (PHP + Next.js)

```nginx
server {
    listen 80;
    server_name your-domain.com;

    # PHP API (예: /api/*)
    location /api {
        root /var/www/html;
        try_files $uri $uri/ /index.php?$query_string;
        
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Next.js 앱 (나머지 모든 요청)
    location / {
        proxy_pass http://localhost:3000;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection 'upgrade';
        proxy_set_header Host $host;
        proxy_cache_bypass $http_upgrade;
    }
}
```

---

## 📋 배포 체크리스트

배포 전 확인사항:

- [ ] 로컬에서 `npm run build` 성공 확인
- [ ] `.env.local` 파일이 Git에 올라가지 않았는지 확인 (`.gitignore`에 포함)
- [ ] 환경 변수 설정 (API URL 등)
- [ ] PHP 백엔드가 준비되었는지 확인 (있다면)
- [ ] 도메인 DNS 설정 완료 (도메인을 사용한다면)

---

## ❓ 자주 묻는 질문 (FAQ)

### Q1. 배포 후 사이트가 안 보여요
- **해결**: Vercel 대시보드에서 배포 로그 확인
- **해결**: 빌드 에러가 있다면 로컬에서 `npm run build` 테스트

### Q2. PHP API 연결이 안 돼요
- **확인**: `NEXT_PUBLIC_API_BASE_URL` 환경 변수가 올바른지
- **확인**: PHP API가 CORS를 허용하는지
- **확인**: PHP API가 실제로 작동하는지

### Q3. 배포는 됐는데 업데이트가 반영이 안 돼요
- **해결**: GitHub에 푸시가 제대로 되었는지 확인
- **해결**: Vercel 대시보드에서 최신 배포 확인
- **해결**: 브라우저 캐시 삭제 (Ctrl+Shift+R)

### Q4. 이미지를 업로드했는데 안 보여요
- **확인**: `public/` 폴더에 이미지가 있는지
- **확인**: 이미지 경로가 `/이미지명.jpg` 형식인지 (앞에 `/` 필요)

### Q5. 도메인 연결은 어떻게 해요?
**Vercel에서**:
1. Vercel 대시보드 → Project Settings → Domains
2. 도메인 입력 (예: `svctour.com`)
3. DNS 설정 안내 따라하기

**자체 서버에서**:
1. 도메인 구매 (예: 가비아, Route53 등)
2. DNS 설정에서 A 레코드로 서버 IP 주소 연결
3. Nginx 설정에서 `server_name` 변경

---

## 🆘 문제 해결

### 빌드 오류

```bash
# 캐시 삭제 후 재빌드
rm -rf .next
rm -rf node_modules
npm install
npm run build
```

### 포트 충돌

```bash
# 다른 포트 사용
PORT=3001 npm start

# 또는 PM2로 포트 지정
PORT=3001 pm2 start npm --name "svctour" -- start
```

### 메모리 부족

```bash
# Node.js 메모리 제한 증가
NODE_OPTIONS="--max-old-space-size=4096" npm run build
```

---

## 📚 추가 자료

- [Next.js 공식 배포 문서](https://nextjs.org/docs/deployment)
- [Vercel 문서](https://vercel.com/docs)
- [PM2 문서](https://pm2.keymetrics.io/docs/)
- [Nginx 문서](https://nginx.org/en/docs/)

---

## 🎉 축하합니다!

배포가 완료되면 전 세계 누구나 여러분의 사이트에 접속할 수 있습니다!

**초보자에게는 Vercel 방법을 강력 추천합니다.** 
- 무료
- 5분이면 배포 완료
- 자동 HTTPS
- GitHub 연동으로 자동 재배포

질문이 있으시면 언제든 물어보세요! 😊
