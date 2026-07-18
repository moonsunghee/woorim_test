<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/helpers.php';
require_login();

$flash = null;
$flashType = 'success';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'save_sections') {
            $sections = get_page_sections($pdo, 'home');
            $stmt = $pdo->prepare('UPDATE page_sections SET content = ? WHERE page = ? AND section_key = ?');

            foreach ($sections as $key => $row) {
                if ($row['field_type'] === 'image') {
                    $newPath = handle_image_upload("image_{$key}", $row['content']);
                    $stmt->execute([$newPath, 'home', $key]);
                } else {
                    $value = trim($_POST["field_{$key}"] ?? '');
                    $stmt->execute([$value, 'home', $key]);
                }
            }
            $flash = '메인 페이지 콘텐츠가 저장되었습니다.';
        }

        if ($action === 'add_product') {
            $imagePath = handle_image_upload('product_image');
            $stmt = $pdo->prepare('INSERT INTO highlight_products (tag, name, description, image_path, sort_order) VALUES (?, ?, ?, ?, (SELECT next_order FROM (SELECT COALESCE(MAX(sort_order),0)+1 AS next_order FROM highlight_products) t))');
            $stmt->execute([trim($_POST['tag']), trim($_POST['name']), trim($_POST['description']), $imagePath]);
            $flash = '제품이 추가되었습니다.';
        }

        if ($action === 'update_product') {
            $id = (int) $_POST['id'];
            $current = $pdo->prepare('SELECT image_path FROM highlight_products WHERE id = ?');
            $current->execute([$id]);
            $existing = $current->fetch();
            $imagePath = handle_image_upload('product_image', $existing['image_path'] ?? null);

            $stmt = $pdo->prepare('UPDATE highlight_products SET tag = ?, name = ?, description = ?, image_path = ? WHERE id = ?');
            $stmt->execute([trim($_POST['tag']), trim($_POST['name']), trim($_POST['description']), $imagePath, $id]);
            $flash = '제품 정보가 수정되었습니다.';
        }

        if ($action === 'delete_product') {
            $id = (int) $_POST['id'];
            $stmt = $pdo->prepare('DELETE FROM highlight_products WHERE id = ?');
            $stmt->execute([$id]);
            $flash = '제품이 삭제되었습니다.';
        }

        if ($action === 'add_notice') {
            $stmt = $pdo->prepare('INSERT INTO notices (tag, title, notice_date, sort_order) VALUES (?, ?, ?, (SELECT next_order FROM (SELECT COALESCE(MAX(sort_order),0)+1 AS next_order FROM notices) t))');
            $stmt->execute([trim($_POST['tag']), trim($_POST['title']), $_POST['notice_date']]);
            $flash = '공지사항이 추가되었습니다.';
        }

        if ($action === 'update_notice') {
            $id = (int) $_POST['id'];
            $stmt = $pdo->prepare('UPDATE notices SET tag = ?, title = ?, notice_date = ? WHERE id = ?');
            $stmt->execute([trim($_POST['tag']), trim($_POST['title']), $_POST['notice_date'], $id]);
            $flash = '공지사항이 수정되었습니다.';
        }

        if ($action === 'delete_notice') {
            $id = (int) $_POST['id'];
            $stmt = $pdo->prepare('DELETE FROM notices WHERE id = ?');
            $stmt->execute([$id]);
            $flash = '공지사항이 삭제되었습니다.';
        }
    }
} catch (RuntimeException $e) {
    $flash = $e->getMessage();
    $flashType = 'error';
}

$sections = get_page_sections($pdo, 'home');
$products = $pdo->query('SELECT * FROM highlight_products ORDER BY sort_order')->fetchAll();
$notices = $pdo->query('SELECT * FROM notices ORDER BY sort_order')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>메인 페이지 관리 | WOORIM</title>
<link rel="stylesheet" href="css/admin.css">
</head>
<body>
<header class="admin-header">
  <span class="brand">WOORIM 관리자</span>
  <nav>
    <a href="index.php">대시보드</a>
    <a href="home.php" class="active">메인 페이지</a>
    <a href="company.php">회사소개 페이지</a>
    <a href="../index.html" target="_blank">사이트 보기 ↗</a>
    <a href="logout.php" class="logout">로그아웃</a>
  </nav>
</header>

<div class="admin-wrap">
  <h1>메인 페이지 관리</h1>
  <p class="desc">히어로 배너부터 공지사항까지 메인 페이지의 이미지와 텍스트를 수정합니다.</p>

  <?php if ($flash): ?>
    <div class="flash flash-<?= $flashType ?>"><?= h($flash) ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="save_sections">

    <div class="card">
      <h2>히어로 배너</h2>
      <?php $img = $sections['hero_image']; ?>
      <div class="field">
        <label>배너 이미지</label>
        <div class="current-image">
          <?php if ($img['content']): ?>
            <img src="../uploads/<?= h($img['content']) ?>" alt="">
          <?php else: ?>
            <span class="no-image">등록된 이미지 없음</span>
          <?php endif; ?>
        </div>
        <input type="file" name="image_hero_image" accept="image/*">
      </div>
      <div class="field">
        <label for="field_hero_badge">배지 문구</label>
        <input type="text" id="field_hero_badge" name="field_hero_badge" value="<?= h(section_text($sections, 'hero_badge')) ?>">
      </div>
      <div class="field">
        <label for="field_hero_title">타이틀 (줄바꿈 = Enter)</label>
        <textarea id="field_hero_title" name="field_hero_title"><?= h(section_text($sections, 'hero_title')) ?></textarea>
      </div>
      <div class="field">
        <label for="field_hero_desc">서브 카피 (줄바꿈 = Enter)</label>
        <textarea id="field_hero_desc" name="field_hero_desc"><?= h(section_text($sections, 'hero_desc')) ?></textarea>
      </div>
    </div>

    <div class="card">
      <h2>회사소개 요약</h2>
      <?php $img = $sections['about_image']; ?>
      <div class="field">
        <label>사진</label>
        <div class="current-image">
          <?php if ($img['content']): ?>
            <img src="../uploads/<?= h($img['content']) ?>" alt="">
          <?php else: ?>
            <span class="no-image">등록된 이미지 없음</span>
          <?php endif; ?>
        </div>
        <input type="file" name="image_about_image" accept="image/*">
      </div>
      <div class="field">
        <label for="field_about_eyebrow">라벨</label>
        <input type="text" id="field_about_eyebrow" name="field_about_eyebrow" value="<?= h(section_text($sections, 'about_eyebrow')) ?>">
      </div>
      <div class="field">
        <label for="field_about_title">타이틀 (줄바꿈 = Enter)</label>
        <textarea id="field_about_title" name="field_about_title"><?= h(section_text($sections, 'about_title')) ?></textarea>
      </div>
      <div class="field">
        <label for="field_about_body">본문</label>
        <textarea id="field_about_body" name="field_about_body"><?= h(section_text($sections, 'about_body')) ?></textarea>
      </div>
      <div class="repeat-grid">
        <div class="field">
          <label for="field_stat1_num">통계1 숫자</label>
          <input type="text" id="field_stat1_num" name="field_stat1_num" value="<?= h(section_text($sections, 'stat1_num')) ?>">
        </div>
        <div class="field">
          <label for="field_stat1_label">통계1 라벨</label>
          <input type="text" id="field_stat1_label" name="field_stat1_label" value="<?= h(section_text($sections, 'stat1_label')) ?>">
        </div>
        <div class="field">
          <label for="field_stat2_num">통계2 숫자</label>
          <input type="text" id="field_stat2_num" name="field_stat2_num" value="<?= h(section_text($sections, 'stat2_num')) ?>">
        </div>
        <div class="field">
          <label for="field_stat2_label">통계2 라벨</label>
          <input type="text" id="field_stat2_label" name="field_stat2_label" value="<?= h(section_text($sections, 'stat2_label')) ?>">
        </div>
        <div class="field">
          <label for="field_stat3_num">통계3 숫자</label>
          <input type="text" id="field_stat3_num" name="field_stat3_num" value="<?= h(section_text($sections, 'stat3_num')) ?>">
        </div>
        <div class="field">
          <label for="field_stat3_label">통계3 라벨</label>
          <input type="text" id="field_stat3_label" name="field_stat3_label" value="<?= h(section_text($sections, 'stat3_label')) ?>">
        </div>
      </div>
    </div>

    <div class="card">
      <h2>신뢰도 스트립</h2>
      <div class="repeat-grid">
        <div class="field">
          <label for="field_trust_year">설립연도</label>
          <input type="text" id="field_trust_year" name="field_trust_year" value="<?= h(section_text($sections, 'trust_year')) ?>">
        </div>
        <div class="field">
          <label for="field_trust_factories">생산 공장 수</label>
          <input type="text" id="field_trust_factories" name="field_trust_factories" value="<?= h(section_text($sections, 'trust_factories')) ?>">
        </div>
        <div class="field">
          <label for="field_trust_clients">거래 기업 수</label>
          <input type="text" id="field_trust_clients" name="field_trust_clients" value="<?= h(section_text($sections, 'trust_clients')) ?>">
        </div>
        <div class="field">
          <label for="field_trust_cert">품질 인증</label>
          <input type="text" id="field_trust_cert" name="field_trust_cert" value="<?= h(section_text($sections, 'trust_cert')) ?>">
        </div>
      </div>
    </div>

    <button type="submit" class="btn btn-primary">전체 저장</button>
  </form>

  <div class="card">
    <h2>대표 제품 하이라이트</h2>
    <?php foreach ($products as $p): ?>
      <div class="repeat-item">
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="action" value="update_product">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <div class="current-image">
            <?php if ($p['image_path']): ?>
              <img src="../uploads/<?= h($p['image_path']) ?>" alt="">
            <?php else: ?>
              <span class="no-image">등록된 이미지 없음</span>
            <?php endif; ?>
          </div>
          <div class="field"><input type="file" name="product_image" accept="image/*"></div>
          <div class="repeat-grid">
            <div class="field">
              <label>태그</label>
              <input type="text" name="tag" value="<?= h($p['tag']) ?>">
            </div>
            <div class="field">
              <label>제품명</label>
              <input type="text" name="name" value="<?= h($p['name']) ?>">
            </div>
          </div>
          <div class="field">
            <label>설명</label>
            <input type="text" name="description" value="<?= h($p['description']) ?>">
          </div>
          <div class="row-actions">
            <button type="submit" class="btn btn-secondary">수정</button>
          </div>
        </form>
        <form method="post" onsubmit="return confirm('삭제하시겠습니까?');">
          <input type="hidden" name="action" value="delete_product">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <div class="row-actions">
            <button type="submit" class="btn btn-danger">삭제</button>
          </div>
        </form>
      </div>
    <?php endforeach; ?>

    <form method="post" enctype="multipart/form-data" class="add-form">
      <input type="hidden" name="action" value="add_product">
      <div class="field"><label>이미지</label><input type="file" name="product_image" accept="image/*"></div>
      <div class="repeat-grid">
        <div class="field"><label>태그</label><input type="text" name="tag" required></div>
        <div class="field"><label>제품명</label><input type="text" name="name" required></div>
      </div>
      <div class="field"><label>설명</label><input type="text" name="description" required></div>
      <button type="submit" class="btn btn-primary">제품 추가</button>
    </form>
  </div>

  <div class="card">
    <h2>공지사항</h2>
    <?php foreach ($notices as $n): ?>
      <div class="repeat-item">
        <form method="post">
          <input type="hidden" name="action" value="update_notice">
          <input type="hidden" name="id" value="<?= $n['id'] ?>">
          <div class="repeat-grid">
            <div class="field"><label>태그</label><input type="text" name="tag" value="<?= h($n['tag']) ?>"></div>
            <div class="field"><label>날짜</label><input type="text" name="notice_date" value="<?= h($n['notice_date']) ?>" placeholder="YYYY-MM-DD"></div>
          </div>
          <div class="field"><label>제목</label><input type="text" name="title" value="<?= h($n['title']) ?>"></div>
          <div class="row-actions">
            <button type="submit" class="btn btn-secondary">수정</button>
          </div>
        </form>
        <form method="post" onsubmit="return confirm('삭제하시겠습니까?');">
          <input type="hidden" name="action" value="delete_notice">
          <input type="hidden" name="id" value="<?= $n['id'] ?>">
          <div class="row-actions">
            <button type="submit" class="btn btn-danger">삭제</button>
          </div>
        </form>
      </div>
    <?php endforeach; ?>

    <form method="post" class="add-form">
      <input type="hidden" name="action" value="add_notice">
      <div class="repeat-grid">
        <div class="field"><label>태그</label><input type="text" name="tag" required></div>
        <div class="field"><label>날짜</label><input type="text" name="notice_date" placeholder="YYYY-MM-DD" required></div>
      </div>
      <div class="field"><label>제목</label><input type="text" name="title" required></div>
      <button type="submit" class="btn btn-primary">공지 추가</button>
    </form>
  </div>
</div>
</body>
</html>
