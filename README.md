# 동네 카페 탐방 일지

방문한 카페를 기록하고 관리하는 웹 애플리케이션입니다.

## 기능

- 카페 등록 (이름, 주소, 방문 날짜, 별점, 메모)
- 카페 목록 조회 (최근 방문순, 그리드 카드 레이아웃)
- 카페 상세 보기
- 카페 정보 수정
- 카페 삭제

## 요구 사항

- PHP 8.2 이상
- Composer
- Node.js 18 이상

## 설치

```bash
# 의존성 설치
composer install
npm install

# 환경 설정
cp .env.example .env
php artisan key:generate

# SQLite 데이터베이스 생성 및 마이그레이션
touch database/database.sqlite
php artisan migrate
```

## 실행

터미널 두 개에서 각각 실행하거나, 하나의 터미널에서 백그라운드로 실행합니다.

```bash
# Vite 개발 서버 (Tailwind CSS 빌드)
npm run dev

# Laravel 개발 서버
php artisan serve
```

브라우저에서 http://localhost:8000/cafes 로 접속합니다.

## 주요 경로

| 경로 | 설명 |
|------|------|
| `/cafes` | 카페 목록 |
| `/cafes/create` | 카페 등록 |
| `/cafes/{id}` | 카페 상세 |
| `/cafes/{id}/edit` | 카페 수정 |

## 기술 스택

- Laravel 13 (PHP 8.4)
- SQLite
- Tailwind CSS 4
- Vite
