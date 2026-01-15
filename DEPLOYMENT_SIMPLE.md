# 🚀 초간단 배포 가이드 (5분 완성)

가장 쉬운 Vercel 배포 방법만 간단히 정리했습니다.

---

## 📝 단계별 가이드

### 1단계: GitHub에 코드 올리기

터미널에서 실행:

```bash
cd /Users/kyoungho/Desktop/svctour

# Git 초기화
git init

# Git 사용자 정보 설정 (처음 한 번만)
git config --global user.name "본인이름"
git config --global user.email "본인이메일@example.com"

# 파일 추가
git add .

# 저장
git commit -m "첫 배포"
```

**GitHub 저장소 만들기**:
1. https://github.com 접속 → 로그인
2. 우측 상단 **+** → **New repository**
3. 이름 입력: `svctour`
4. **Public** 선택
5. **Create repository** 클릭

**코드 업로드**:
```bash
# 아래 주소를 본인 GitHub 주소로 변경하세요!
git remote add origin https://github.com/withjob2023-lang/svctour.git
git branch -M main
git push -u origin main
```

업로드 시 GitHub 아이디와 비밀번호(토큰) 입력 필요.

---

### 2단계: Vercel에 배포하기

1. **가입**: https://vercel.com → **Continue with GitHub** 클릭
2. **프로젝트 추가**: **Add New...** → **Project**
3. **저장소 선택**: `svctour` 선택 → **Import**
4. **배포**: **Deploy** 버튼 클릭

**끝!** 1-2분 후 배포 완료!

배포된 주소 예시: `https://svctour-abc123.vercel.app`

---

### 3단계: 코드 수정 후 재배포

```bash
# 수정 후
git add .
git commit -m "수정 내용"
git push
```

**자동으로 재배포됨!** (Vercel이 자동 감지)

---

## ❓ 문제 해결

### Git push 시 오류
- GitHub Personal Access Token 필요
- GitHub → Settings → Developer settings → Personal access tokens
- **Generate new token** → `repo` 체크 → 생성
- 비밀번호 대신 토큰 사용

### 배포 실패
- Vercel 대시보드에서 로그 확인
- 로컬에서 `npm run build` 테스트

### 사이트가 안 보임
- 브라우저 새로고침 (Ctrl+Shift+R)
- Vercel 대시보드에서 배포 상태 확인

---

**더 자세한 설명은 `DEPLOYMENT.md` 파일을 참고하세요!**
