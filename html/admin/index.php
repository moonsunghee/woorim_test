<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/helpers.php';
require_login();
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>관리자 대시보드 | WOORIM</title>
<link rel="stylesheet" href="css/admin.css">
</head>
<body>
<header class="admin-header">
  <span class="brand">WOORIM 관리자</span>
  <nav>
    <a href="index.php" class="active">대시보드</a>
    <a href="home.php">메인 페이지</a>
    <a href="company.php">회사소개 페이지</a>
    <a href="../index.html" target="_blank">사이트 보기 ↗</a>
    <a href="logout.php" class="logout">로그아웃 (<?= h($_SESSION['admin_username']) ?>)</a>
  </nav>
</header>

<div class="admin-wrap">
  <h1>대시보드</h1>
  <p class="desc">수정할 페이지를 선택하세요. 각 페이지의 이미지와 텍스트를 등록·수정·삭제할 수 있습니다.</p>

  <div class="dashboard-grid">
    <a href="home.php" class="dashboard-card">
      <h3>메인 (Home)</h3>
      <p>히어로 배너, 회사소개 요약, 대표 제품 하이라이트, 신뢰도 통계, 공지사항</p>
    </a>
    <a href="company.php" class="dashboard-card">
      <h3>회사소개</h3>
      <p>인사말, 연혁, 조직도, 사업영역, 생산시설, 오시는 길</p>
    </a>
  </div>
</div>
</body>
</html>
