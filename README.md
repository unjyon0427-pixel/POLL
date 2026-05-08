# 📊 Website Feedback System (웹사이트 피드백 시스템)

웹사이트 방문자들의 피드백을 수집하기 위한 **설문조사 페이지**와 이를 관리하기 위한 **어드민 대시보드**입니다.
심미적인 UI/UX와 관리의 편의성을 고려하여 개발되었습니다.

## ✨ 주요 기능 (Features)

- **다이나믹 설문조사 페이지 (`index.php`)**
  - 다크 테마(Dark Theme)와 글래스모피즘(Glassmorphism) 기반의 트렌디하고 세련된 디자인.
  - 마이크로 애니메이션, 그라데이션 글로우 효과가 적용된 직관적인 인터랙션.
  - 객관식(단일/다중), 단답형, 서술형, 추천도 슬라이더 등 다양한 입력 양식 지원.

- **관리자 대시보드 (`admin.php`)**
  - 비밀번호 기반 보안 로그인 세션 처리.
  - **Chart.js**를 활용한 아름다운 통계 데이터 시각화 (도넛, 파이, 막대 그래프 등).
  - 전체 응답 내역을 한눈에 확인할 수 있는 데이터 테이블.
  - 엑셀 호환성(UTF-8 BOM)이 완벽하게 처리된 **CSV 다운로드** 기능 지원.

- **자동화된 데이터베이스 초기화 (`db.php`)**
  - 복잡한 SQL 덤프 파일 실행 없이, 프로젝트 실행 시 데이터베이스와 테이블(`responses`)이 자동으로 생성됩니다.

## 🛠 기술 스택 (Tech Stack)

- **Frontend:** HTML5, Vanilla CSS3 (Custom Variables, Flex/Grid, Glassmorphism), JavaScript (Chart.js)
- **Backend:** PHP 8+ (PDO), Session Management
- **Database:** MySQL / MariaDB

## 🚀 설치 및 실행 방법 (Installation & Setup)

1. **저장소 클론**
   ```bash
   git clone https://github.com/사용자명/레포지토리.git
   cd POLL
   ```

2. **환경 설정 파일 구성 (Security)**
   - 보안을 위해 `config.php` 파일은 `.gitignore`에 등록되어 저장소에 포함되지 않습니다.
   - 루트 디렉토리에 있는 `config.sample.php` 파일을 복사하여 `config.php` 파일을 생성합니다.
   ```bash
   cp config.sample.php config.php
   ```
   - 생성된 `config.php` 파일을 열어 본인의 데이터베이스 계정 정보와 관리자 비밀번호를 입력합니다.

3. **웹 서버 구동 및 자동 설정**
   - Apache 또는 Nginx 등의 웹 서버 디렉토리(예: `htdocs` 또는 `www`)에 프로젝트를 위치시킵니다.
   - 브라우저에서 `index.php` 로 접속하면, 설정한 `config.php` 정보를 바탕으로 **데이터베이스와 테이블이 자동으로 생성**됩니다! 🎉
   - 관리자 페이지는 `/admin.php` 로 접속할 수 있습니다.

## 📁 프로젝트 구조 (Project Structure)

```text
.
├── admin.php           # 관리자 대시보드 (로그인, 통계 차트, CSV 다운로드)
├── config.sample.php   # 환경설정 샘플 파일 (데이터베이스 & 비밀번호)
├── db.php              # 데이터베이스 연결 및 자동 테이블 생성 로직
├── index.php           # 방문자용 피드백 설문조사 페이지
├── submit.php          # 폼 제출 시 데이터베이스 Insert 처리
├── success.php         # 제출 완료 시 표시되는 감사 페이지
└── dummy_data.php      # (선택) 테스트를 위한 50개의 더미 응답 데이터 생성 스크립트
```

## 🔒 보안 참고 사항

- 관리자 비밀번호 및 데이터베이스 계정 정보는 오직 **`config.php`** 내부에만 저장됩니다.
- `.gitignore` 설정을 통해 해당 파일이 Github 등의 퍼블릭 저장소에 노출되지 않도록 주의하십시오.
