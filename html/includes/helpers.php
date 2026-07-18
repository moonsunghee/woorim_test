<?php

function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function nl2br_h(?string $value): string
{
    return nl2br(h($value));
}

/**
 * 섹션 콘텐츠 맵에서 페이지의 key => content 배열을 가져온다.
 */
function get_page_sections(PDO $pdo, string $page): array
{
    $stmt = $pdo->prepare('SELECT section_key, label, field_type, content FROM page_sections WHERE page = ?');
    $stmt->execute([$page]);
    $rows = $stmt->fetchAll();

    $map = [];
    foreach ($rows as $row) {
        $map[$row['section_key']] = $row;
    }
    return $map;
}

function section_text(array $sections, string $key, string $default = ''): string
{
    return $sections[$key]['content'] ?? $default;
}

function section_image_url(array $sections, string $key): ?string
{
    $path = $sections[$key]['content'] ?? null;
    return $path ? '/uploads/' . $path : null;
}

/**
 * 업로드된 이미지 파일을 저장하고 저장된 파일명을 반환한다. 업로드가 없으면 null.
 */
function handle_image_upload(string $inputName, ?string $previousPath = null): ?string
{
    if (empty($_FILES[$inputName]) || $_FILES[$inputName]['error'] === UPLOAD_ERR_NO_FILE) {
        return $previousPath;
    }

    $file = $_FILES[$inputName];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('이미지 업로드 중 오류가 발생했습니다.');
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $mime = mime_content_type($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('jpg, png, webp, gif 형식의 이미지만 업로드할 수 있습니다.');
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('이미지 용량은 5MB 이하여야 합니다.');
    }

    $uploadDir = __DIR__ . '/../uploads/';
    $filename = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];

    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
        throw new RuntimeException('이미지 저장에 실패했습니다.');
    }

    if ($previousPath && is_file($uploadDir . $previousPath)) {
        @unlink($uploadDir . $previousPath);
    }

    return $filename;
}
