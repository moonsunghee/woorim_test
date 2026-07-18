<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/helpers.php';

$sections = get_page_sections($pdo, 'home');
$products = $pdo->query('SELECT * FROM highlight_products ORDER BY sort_order')->fetchAll();
$notices = $pdo->query('SELECT * FROM notices ORDER BY sort_order')->fetchAll();

$heroImage = section_image_url($sections, 'hero_image');
$aboutImage = section_image_url($sections, 'about_image');
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>WOORIM | PVC 제조 전문기업</title>
<meta name="description" content="PVC 제조 전문기업 WOORIM의 공식 홈페이지">
<link rel="stylesheet" as="style" crossorigin href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
  <div class="container header-inner">
    <a href="index.php" class="logo">
      <span class="logo-badge">W</span>
      <span class="logo-text">
        <span class="logo-name">WOORIM</span>
        <span class="logo-sub">PVC MANUFACTURING</span>
      </span>
    </a>

    <nav class="main-nav">
      <ul>
        <li><a href="index.php" class="active">메인</a></li>
        <li><a href="company.php">회사소개</a></li>
        <li><a href="#" class="disabled">제품소개</a></li>
        <li><a href="#" class="disabled">견적게시판</a></li>
        <li><a href="#" class="disabled">자유게시판</a></li>
      </ul>
    </nav>

    <div class="header-actions">
      <span class="btn-login">로그인</span>
      <button type="button" class="btn-quote">견적 문의</button>
      <button type="button" class="nav-toggle" aria-label="메뉴 열기">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<main>

  <!-- 히어로 배너 -->
  <section class="hero">
    <div class="hero-bg">
      <?php if ($heroImage): ?>
        <img src="<?= h($heroImage) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
      <?php else: ?>
        <div class="img-slot">메인 비주얼 배너 이미지</div>
      <?php endif; ?>
    </div>
    <div class="hero-overlay"></div>
    <div class="container hero-content">
      <span class="hero-badge"><?= h(section_text($sections, 'hero_badge')) ?></span>
      <h1 class="hero-title"><?= nl2br_h(section_text($sections, 'hero_title')) ?></h1>
      <p class="hero-desc"><?= nl2br_h(section_text($sections, 'hero_desc')) ?></p>
      <div class="hero-actions">
        <a href="company.php" class="btn btn-white">회사소개 보기</a>
        <a href="#" class="btn btn-amber">빠른 견적 문의 →</a>
      </div>
    </div>
  </section>

  <!-- 회사소개 요약 -->
  <section class="container about-summary">
    <div class="about-summary-photo">
      <?php if ($aboutImage): ?>
        <img src="<?= h($aboutImage) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
      <?php else: ?>
        <div class="img-slot">공장/생산 현장 사진</div>
      <?php endif; ?>
    </div>
    <div class="about-summary-text">
      <span class="eyebrow"><?= h(section_text($sections, 'about_eyebrow')) ?></span>
      <h2><?= nl2br_h(section_text($sections, 'about_title')) ?></h2>
      <p><?= h(section_text($sections, 'about_body')) ?></p>
      <div class="stat-row">
        <div>
          <div class="stat-num"><?= h(section_text($sections, 'stat1_num')) ?></div>
          <div class="stat-label"><?= h(section_text($sections, 'stat1_label')) ?></div>
        </div>
        <div>
          <div class="stat-num"><?= h(section_text($sections, 'stat2_num')) ?></div>
          <div class="stat-label"><?= h(section_text($sections, 'stat2_label')) ?></div>
        </div>
        <div>
          <div class="stat-num"><?= h(section_text($sections, 'stat3_num')) ?></div>
          <div class="stat-label"><?= h(section_text($sections, 'stat3_label')) ?></div>
        </div>
      </div>
      <a href="company.php" class="link-more">자세히 보기 →</a>
    </div>
  </section>

  <!-- 주요 제품 하이라이트 -->
  <section class="section-white">
    <div class="container">
      <div class="section-header">
        <div>
          <span class="eyebrow">PRODUCTS</span>
          <h2>대표 제품 라인업</h2>
        </div>
        <span class="disabled-label">제품소개 준비중</span>
      </div>
      <div class="product-grid">
        <?php foreach ($products as $p): ?>
          <div class="product-card">
            <div class="product-card-img">
              <?php if ($p['image_path']): ?>
                <img src="uploads/<?= h($p['image_path']) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
              <?php else: ?>
                <div class="img-slot">제품 이미지</div>
              <?php endif; ?>
            </div>
            <div class="product-card-body">
              <span class="product-tag"><?= h($p['tag']) ?></span>
              <h3><?= h($p['name']) ?></h3>
              <p><?= h($p['description']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 신뢰도 strip -->
  <section class="trust-strip">
    <div class="container trust-grid">
      <div>
        <div class="trust-num"><?= h(section_text($sections, 'trust_year')) ?></div>
        <div class="trust-label">설립</div>
      </div>
      <div>
        <div class="trust-num"><?= h(section_text($sections, 'trust_factories')) ?></div>
        <div class="trust-label">생산 공장</div>
      </div>
      <div>
        <div class="trust-num"><?= h(section_text($sections, 'trust_clients')) ?></div>
        <div class="trust-label">거래 기업</div>
      </div>
      <div>
        <div class="trust-num"><?= h(section_text($sections, 'trust_cert')) ?></div>
        <div class="trust-label">품질경영 인증</div>
      </div>
    </div>
  </section>

  <!-- 공지사항 -->
  <section class="container notice-section">
    <div class="section-header">
      <div>
        <span class="eyebrow">NOTICE</span>
        <h2>공지사항</h2>
      </div>
      <span class="disabled-label">게시판 준비중</span>
    </div>
    <div class="notice-list">
      <?php foreach ($notices as $n): ?>
        <div class="notice-item">
          <span class="notice-tag"><?= h($n['tag']) ?></span>
          <span class="notice-title"><?= h($n['title']) ?></span>
          <span class="notice-date"><?= h(date('Y.m.d', strtotime($n['notice_date']))) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>

<script src="js/main.js"></script>
</body>
</html>
