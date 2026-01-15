# Git 저장소 설정 가이드

IDE에서 빨간색으로 표시되는 이유와 해결 방법입니다.

---

## 🔴 빨간색 표시의 의미

IDE (VS Code 등)에서 파일들이 빨간색으로 표시되는 이유:

1. **Git 저장소가 아직 초기화되지 않음**
   - 모든 파일이 "추적되지 않는 파일"(Untracked)로 표시됨
   
2. **파일들이 Git에 추가되지 않음**
   - 변경사항이 커밋되지 않았음

---

## ✅ 해결 방법

### 방법 1: Git 저장소 초기화 및 파일 추가 (권장)

```bash
cd /Users/kyoungho/Desktop/svctour

# Git 저장소 초기화
git init

# 모든 파일 추가
git add .

# 첫 커밋
git commit -m "Initial commit: SVC Tour 프로젝트 생성"

# GitHub에 업로드 (선택사항)
git remote add origin https://github.com/withjob2023-lang/svctour.git
git branch -M main
git push -u origin main
```

### 방법 2: IDE 설정 변경 (임시 해결)

VS Code에서:
1. `Cmd + Shift + P` (또는 `Ctrl + Shift + P`)
2. "Git: Ignore Git" 검색
3. 또는 Git 확장 기능 비활성화

---

## 📁 .gitignore 확인

현재 `.gitignore` 파일이 올바르게 설정되어 있습니다:

### 무시되는 파일/폴더:
- `node_modules/` - Node.js 패키지
- `.next/` - Next.js 빌드 파일
- `backend/vendor/` - Laravel 패키지
- `backend/.env` - 환경 변수 (중요!)
- `.env.local` - 로컬 환경 변수
- 기타 임시/빌드 파일들

### 포함되는 파일:
- ✅ 모든 소스 코드 (`.tsx`, `.ts`, `.php` 파일)
- ✅ 설정 파일 (`package.json`, `composer.json` 등)
- ✅ 문서 파일 (`.md` 파일)
- ✅ 마이그레이션 파일

---

## 🎯 정상적인 상태

Git 저장소를 초기화한 후:

- **초록색/파란색**: 정상적으로 추적되는 파일
- **노란색**: 수정된 파일
- **빨간색**: 추적되지 않는 새 파일 (아직 `git add` 하지 않음)

---

## 💡 권장 사항

1. **Git 저장소 초기화**: 프로젝트 버전 관리 필수
2. **첫 커밋**: 모든 파일 추가 및 커밋
3. **GitHub 연결**: 원격 저장소에 백업

빨간색 표시는 정상입니다. Git 저장소를 초기화하면 해결됩니다! 🚀
