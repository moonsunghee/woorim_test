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
            $sections = get_page_sections($pdo, 'company');
            $stmt = $pdo->prepare('UPDATE page_sections SET content = ? WHERE page = ? AND section_key = ?');

            foreach ($sections as $key => $row) {
                if ($row['field_type'] === 'image') {
                    $newPath = handle_image_upload("image_{$key}", $row['content']);
                    $stmt->execute([$newPath, 'company', $key]);
                } else {
                    $value = trim($_POST["field_{$key}"] ?? '');
                    $stmt->execute([$value, 'company', $key]);
                }
            }
            $flash = '회사소개 페이지 콘텐츠가 저장되었습니다.';
        }

        if ($action === 'add_history') {
            $stmt = $pdo->prepare('INSERT INTO history_items (year, description, sort_order) VALUES (?, ?, (SELECT next_order FROM (SELECT COALESCE(MAX(sort_order),0)+1 AS next_order FROM history_items) t))');
            $stmt->execute([trim($_POST['year']), trim($_POST['description'])]);
            $flash = '연혁이 추가되었습니다.';
        }
        if ($action === 'update_history') {
            $stmt = $pdo->prepare('UPDATE history_items SET year = ?, description = ? WHERE id = ?');
            $stmt->execute([trim($_POST['year']), trim($_POST['description']), (int) $_POST['id']]);
            $flash = '연혁이 수정되었습니다.';
        }
        if ($action === 'delete_history') {
            $stmt = $pdo->prepare('DELETE FROM history_items WHERE id = ?');
            $stmt->execute([(int) $_POST['id']]);
            $flash = '연혁이 삭제되었습니다.';
        }

        if ($action === 'add_dept') {
            $stmt = $pdo->prepare('INSERT INTO org_departments (name, description, sort_order) VALUES (?, ?, (SELECT next_order FROM (SELECT COALESCE(MAX(sort_order),0)+1 AS next_order FROM org_departments) t))');
            $stmt->execute([trim($_POST['name']), trim($_POST['description'])]);
            $flash = '부서가 추가되었습니다.';
        }
        if ($action === 'update_dept') {
            $stmt = $pdo->prepare('UPDATE org_departments SET name = ?, description = ? WHERE id = ?');
            $stmt->execute([trim($_POST['name']), trim($_POST['description']), (int) $_POST['id']]);
            $flash = '부서가 수정되었습니다.';
        }
        if ($action === 'delete_dept') {
            $stmt = $pdo->prepare('DELETE FROM org_departments WHERE id = ?');
            $stmt->execute([(int) $_POST['id']]);
            $flash = '부서가 삭제되었습니다.';
        }

        if ($action === 'add_business') {
            $stmt = $pdo->prepare('INSERT INTO business_areas (name, description, sort_order) VALUES (?, ?, (SELECT next_order FROM (SELECT COALESCE(MAX(sort_order),0)+1 AS next_order FROM business_areas) t))');
            $stmt->execute([trim($_POST['name']), trim($_POST['description'])]);
            $flash = '사업영역이 추가되었습니다.';
        }
        if ($action === 'update_business') {
            $stmt = $pdo->prepare('UPDATE business_areas SET name = ?, description = ? WHERE id = ?');
            $stmt->execute([trim($_POST['name']), trim($_POST['description']), (int) $_POST['id']]);
            $flash = '사업영역이 수정되었습니다.';
        }
        if ($action === 'delete_business') {
            $stmt = $pdo->prepare('DELETE FROM business_areas WHERE id = ?');
            $stmt->execute([(int) $_POST['id']]);
            $flash = '사업영역이 삭제되었습니다.';
        }

        if ($action === 'update_facility') {
            $slotKey = $_POST['slot_key'];
            $current = $pdo->prepare('SELECT image_path FROM facility_images WHERE slot_key = ?');
            $current->execute([$slotKey]);
            $existing = $current->fetch();
            $imagePath = handle_image_upload('facility_image', $existing['image_path'] ?? null);

            $stmt = $pdo->prepare('UPDATE facility_images SET caption = ?, image_path = ? WHERE slot_key = ?');
            $stmt->execute([trim($_POST['caption']), $imagePath, $slotKey]);
            $flash = '생산시설 이미지가 수정되었습니다.';
        }
    }
} catch (RuntimeException $e) {
    $flash = $e->getMessage();
    $flashType = 'error';
}

$sections = get_page_sections($pdo, 'company');
$historyItems = $pdo->query('SELECT * FROM history_items ORDER BY sort_order')->fetchAll();
$departments = $pdo->query('SELECT * FROM org_departments ORDER BY sort_order')->fetchAll();
$businessAreas = $pdo->query('SELECT * FROM business_areas ORDER BY sort_order')->fetchAll();
$facilities = $pdo->query('SELECT * FROM facility_images ORDER BY sort_order')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>회사소개 페이지 관리 | WOORIM</title>
<link rel="stylesheet" href="css/admin.css">
</head>
<body>
<header class="admin-header">
  <span class="brand">WOORIM 관리자</span>
  <nav>
    <a href="index.php">대시보드</a>
    <a href="home.php">메인 페이지</a>
    <a href="company.php" class="active">회사소개 페이지</a>
    <a href="../company.html" target="_blank">사이트 보기 ↗</a>
    <a href="logout.php" class="logout">로그아웃</a>
  </nav>
</header>

<div class="admin-wrap">
  <h1>회사소개 페이지 관리</h1>
  <p class="desc">인사말부터 오시는 길까지 회사소개 페이지의 이미지와 텍스트를 수정합니다.</p>

  <?php if ($flash): ?>
    <div class="flash flash-<?= $flashType ?>"><?= h($flash) ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="save_sections">

    <div class="card">
      <h2>페이지 히어로</h2>
      <?php $img = $sections['hero_image']; ?>
      <div class="field">
        <label>배경 이미지</label>
        <div class="current-image">
          <?php if ($img['content']): ?>
            <img src="../uploads/<?= h($img['content']) ?>" alt="">
          <?php else: ?>
            <span class="no-image">등록된 이미지 없음</span>
          <?php endif; ?>
        </div>
        <input type="file" name="image_hero_image" accept="image/*">
      </div>
    </div>

    <div class="card">
      <h2>인사말</h2>
      <?php $img = $sections['ceo_photo']; ?>
      <div class="field">
        <label>대표이사 사진</label>
        <div class="current-image">
          <?php if ($img['content']): ?>
            <img src="../uploads/<?= h($img['content']) ?>" alt="">
          <?php else: ?>
            <span class="no-image">등록된 이미지 없음</span>
          <?php endif; ?>
        </div>
        <input type="file" name="image_ceo_photo" accept="image/*">
      </div>
      <div class="field">
        <label for="field_greeting_body1">인사말 문단 1</label>
        <textarea id="field_greeting_body1" name="field_greeting_body1"><?= h(section_text($sections, 'greeting_body1')) ?></textarea>
      </div>
      <div class="field">
        <label for="field_greeting_body2">인사말 문단 2</label>
        <textarea id="field_greeting_body2" name="field_greeting_body2"><?= h(section_text($sections, 'greeting_body2')) ?></textarea>
      </div>
      <div class="field">
        <label for="field_ceo_name">대표이사 성함</label>
        <input type="text" id="field_ceo_name" name="field_ceo_name" value="<?= h(section_text($sections, 'ceo_name')) ?>">
      </div>
    </div>

    <div class="card">
      <h2>오시는 길</h2>
      <?php $img = $sections['location_map']; ?>
      <div class="field">
        <label>지도 이미지</label>
        <div class="current-image">
          <?php if ($img['content']): ?>
            <img src="../uploads/<?= h($img['content']) ?>" alt="">
          <?php else: ?>
            <span class="no-image">등록된 이미지 없음</span>
          <?php endif; ?>
        </div>
        <input type="file" name="image_location_map" accept="image/*">
      </div>
      <div class="field">
        <label for="field_location_address">주소</label>
        <input type="text" id="field_location_address" name="field_location_address" value="<?= h(section_text($sections, 'location_address')) ?>">
      </div>
      <div class="field">
        <label for="field_location_phone">대표전화</label>
        <input type="text" id="field_location_phone" name="field_location_phone" value="<?= h(section_text($sections, 'location_phone')) ?>">
      </div>
      <div class="field">
        <label for="field_location_email">이메일</label>
        <input type="text" id="field_location_email" name="field_location_email" value="<?= h(section_text($sections, 'location_email')) ?>">
      </div>
    </div>

    <button type="submit" class="btn btn-primary">전체 저장</button>
  </form>

  <div class="card">
    <h2>연혁</h2>
    <?php foreach ($historyItems as $item): ?>
      <div class="repeat-item">
        <form method="post">
          <input type="hidden" name="action" value="update_history">
          <input type="hidden" name="id" value="<?= $item['id'] ?>">
          <div class="repeat-grid">
            <div class="field"><label>연도</label><input type="text" name="year" value="<?= h($item['year']) ?>"></div>
          </div>
          <div class="field"><label>내용</label><input type="text" name="description" value="<?= h($item['description']) ?>"></div>
          <div class="row-actions"><button type="submit" class="btn btn-secondary">수정</button></div>
        </form>
        <form method="post" onsubmit="return confirm('삭제하시겠습니까?');">
          <input type="hidden" name="action" value="delete_history">
          <input type="hidden" name="id" value="<?= $item['id'] ?>">
          <div class="row-actions"><button type="submit" class="btn btn-danger">삭제</button></div>
        </form>
      </div>
    <?php endforeach; ?>
    <form method="post" class="add-form">
      <input type="hidden" name="action" value="add_history">
      <div class="repeat-grid">
        <div class="field"><label>연도</label><input type="text" name="year" required></div>
      </div>
      <div class="field"><label>내용</label><input type="text" name="description" required></div>
      <button type="submit" class="btn btn-primary">연혁 추가</button>
    </form>
  </div>

  <div class="card">
    <h2>조직도</h2>
    <?php foreach ($departments as $d): ?>
      <div class="repeat-item">
        <form method="post">
          <input type="hidden" name="action" value="update_dept">
          <input type="hidden" name="id" value="<?= $d['id'] ?>">
          <div class="field"><label>부서명</label><input type="text" name="name" value="<?= h($d['name']) ?>"></div>
          <div class="field"><label>설명</label><input type="text" name="description" value="<?= h($d['description']) ?>"></div>
          <div class="row-actions"><button type="submit" class="btn btn-secondary">수정</button></div>
        </form>
        <form method="post" onsubmit="return confirm('삭제하시겠습니까?');">
          <input type="hidden" name="action" value="delete_dept">
          <input type="hidden" name="id" value="<?= $d['id'] ?>">
          <div class="row-actions"><button type="submit" class="btn btn-danger">삭제</button></div>
        </form>
      </div>
    <?php endforeach; ?>
    <form method="post" class="add-form">
      <input type="hidden" name="action" value="add_dept">
      <div class="field"><label>부서명</label><input type="text" name="name" required></div>
      <div class="field"><label>설명</label><input type="text" name="description" required></div>
      <button type="submit" class="btn btn-primary">부서 추가</button>
    </form>
  </div>

  <div class="card">
    <h2>사업영역</h2>
    <?php foreach ($businessAreas as $b): ?>
      <div class="repeat-item">
        <form method="post">
          <input type="hidden" name="action" value="update_business">
          <input type="hidden" name="id" value="<?= $b['id'] ?>">
          <div class="field"><label>영역명</label><input type="text" name="name" value="<?= h($b['name']) ?>"></div>
          <div class="field"><label>설명</label><input type="text" name="description" value="<?= h($b['description']) ?>"></div>
          <div class="row-actions"><button type="submit" class="btn btn-secondary">수정</button></div>
        </form>
        <form method="post" onsubmit="return confirm('삭제하시겠습니까?');">
          <input type="hidden" name="action" value="delete_business">
          <input type="hidden" name="id" value="<?= $b['id'] ?>">
          <div class="row-actions"><button type="submit" class="btn btn-danger">삭제</button></div>
        </form>
      </div>
    <?php endforeach; ?>
    <form method="post" class="add-form">
      <input type="hidden" name="action" value="add_business">
      <div class="field"><label>영역명</label><input type="text" name="name" required></div>
      <div class="field"><label>설명</label><input type="text" name="description" required></div>
      <button type="submit" class="btn btn-primary">사업영역 추가</button>
    </form>
  </div>

  <div class="card">
    <h2>생산시설 &amp; 설비</h2>
    <?php foreach ($facilities as $f): ?>
      <div class="repeat-item">
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="action" value="update_facility">
          <input type="hidden" name="slot_key" value="<?= h($f['slot_key']) ?>">
          <div class="current-image">
            <?php if ($f['image_path']): ?>
              <img src="../uploads/<?= h($f['image_path']) ?>" alt="">
            <?php else: ?>
              <span class="no-image">등록된 이미지 없음</span>
            <?php endif; ?>
          </div>
          <div class="field"><input type="file" name="facility_image" accept="image/*"></div>
          <div class="field"><label>캡션</label><input type="text" name="caption" value="<?= h($f['caption']) ?>"></div>
          <div class="row-actions"><button type="submit" class="btn btn-secondary">저장</button></div>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</div>
</body>
</html>
