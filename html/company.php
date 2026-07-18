<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/helpers.php';

$sections = get_page_sections($pdo, 'company');
$historyItems = $pdo->query('SELECT * FROM history_items ORDER BY sort_order')->fetchAll();
$departments = $pdo->query('SELECT * FROM org_departments ORDER BY sort_order')->fetchAll();
$businessAreas = $pdo->query('SELECT * FROM business_areas ORDER BY sort_order')->fetchAll();
$facilities = $pdo->query('SELECT * FROM facility_images ORDER BY sort_order')->fetchAll();

$heroImage = section_image_url($sections, 'hero_image');
$ceoPhoto = section_image_url($sections, 'ceo_photo');
$locationMap = section_image_url($sections, 'location_map');
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>회사소개 | WOORIM</title>
<meta name="description" content="신뢰를 기반으로 성장해온 우림의 역사와 사람들을 소개합니다">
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
        <li><a href="index.php">메인</a></li>
        <li><a href="company.php" class="active">회사소개</a></li>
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

  <!-- 페이지 히어로 -->
  <section class="page-hero">
    <div class="page-hero-bg">
      <?php if ($heroImage): ?>
        <img src="<?= h($heroImage) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
      <?php else: ?>
        <div class="img-slot">회사소개 배경 이미지</div>
      <?php endif; ?>
    </div>
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-content">
      <div class="breadcrumb">
        <a href="index.php">홈</a> &nbsp;›&nbsp; <span class="current">회사소개</span>
      </div>
      <h1>회사소개</h1>
      <p>신뢰를 기반으로 성장해온 우림의 역사와 사람들을 소개합니다</p>
    </div>
  </section>

  <!-- 인사말 -->
  <section class="container greeting-section">
    <div class="greeting-photo">
      <?php if ($ceoPhoto): ?>
        <img src="<?= h($ceoPhoto) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
      <?php else: ?>
        <div class="img-slot">대표이사 사진</div>
      <?php endif; ?>
    </div>
    <div>
      <span class="eyebrow">GREETING</span>
      <h2>인사말</h2>
      <p><?= nl2br_h(section_text($sections, 'greeting_body1')) ?></p>
      <p><?= nl2br_h(section_text($sections, 'greeting_body2')) ?></p>
      <div class="greeting-signature">
        <div class="title">대표이사</div>
        <div class="name"><?= h(section_text($sections, 'ceo_name')) ?></div>
      </div>
    </div>
  </section>

  <!-- 연혁 -->
  <section class="section-white history-section">
    <div class="container">
      <span class="eyebrow">HISTORY</span>
      <h2>연혁</h2>
      <div class="history-list">
        <?php foreach ($historyItems as $item): ?>
          <div class="history-item">
            <div class="history-year"><?= h($item['year']) ?></div>
            <div class="history-dot-wrap"><div class="history-dot"></div></div>
            <div class="history-desc"><?= h($item['description']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 조직도 -->
  <section class="container org-section">
    <span class="eyebrow">ORGANIZATION</span>
    <h2>조직도</h2>
    <div class="org-chart">
      <div class="org-ceo">대표이사</div>
      <div class="org-line-v"></div>
      <div class="org-line-h"></div>
      <div class="org-dept-grid">
        <?php foreach ($departments as $d): ?>
          <div class="org-dept">
            <div class="org-line-v-small"></div>
            <div class="org-dept-box"><?= h($d['name']) ?></div>
            <div class="org-dept-desc"><?= h($d['description']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 사업영역 -->
  <section class="section-white business-section">
    <div class="container">
      <span class="eyebrow">BUSINESS</span>
      <h2>사업영역</h2>
      <div class="business-grid">
        <?php foreach ($businessAreas as $b): ?>
          <div class="business-card">
            <div class="business-icon"><span></span></div>
            <h3><?= h($b['name']) ?></h3>
            <p><?= h($b['description']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 생산시설/설비 -->
  <section class="container facility-section">
    <span class="eyebrow">FACILITY</span>
    <h2>생산시설 &amp; 설비</h2>
    <div class="facility-grid">
      <?php foreach ($facilities as $f): ?>
        <div class="<?= $f['slot_key'] === 'facility_1' ? 'facility-1' : '' ?>">
          <?php if ($f['image_path']): ?>
            <img src="uploads/<?= h($f['image_path']) ?>" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:14px;">
          <?php else: ?>
            <div class="img-slot"><?= h($f['caption']) ?></div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 오시는 길 -->
  <section class="section-white location-section">
    <div class="container">
      <span class="eyebrow">LOCATION</span>
      <h2>오시는 길</h2>
      <div class="location-grid">
        <div class="location-map">
          <?php if ($locationMap): ?>
            <img src="<?= h($locationMap) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
          <?php else: ?>
            <div class="img-slot">지도 이미지</div>
          <?php endif; ?>
        </div>
        <div class="location-info">
          <div>
            <div class="label">주소</div>
            <div class="value"><?= h(section_text($sections, 'location_address')) ?></div>
          </div>
          <div>
            <div class="label">대표전화</div>
            <div class="value"><?= h(section_text($sections, 'location_phone')) ?></div>
          </div>
          <div>
            <div class="label">이메일</div>
            <div class="value"><?= h(section_text($sections, 'location_email')) ?></div>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>

<script src="js/main.js"></script>
</body>
</html>
