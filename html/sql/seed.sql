USE woorim;

-- 기본 관리자 계정: admin / woorim1994!  (최초 로그인 후 반드시 비밀번호 변경)
INSERT INTO admin_users (username, password_hash) VALUES
  ('admin', '$2y$12$z.mDA2AA7EsUbxxBbvO6ZezSNBNtwiN1rbAX7aklRi7IMN5Lsxrqi')
ON DUPLICATE KEY UPDATE username = username;

-- ===== 메인 페이지 =====
INSERT INTO page_sections (page, section_key, label, field_type, content) VALUES
  ('home', 'hero_image', '히어로 배너 이미지', 'image', NULL),
  ('home', 'hero_badge', '히어로 배지 문구', 'text', 'PVC 제조 전문기업'),
  ('home', 'hero_title', '히어로 타이틀 (줄바꿈은 Enter로 구분)', 'textarea', '정밀한 기술이\n만드는 신뢰, WOORIM'),
  ('home', 'hero_desc', '히어로 서브 카피 (줄바꿈은 Enter로 구분)', 'textarea', '엄격한 품질관리와 생산 역량을 바탕으로\n고객사의 성공적인 사업 파트너가 되겠습니다.'),
  ('home', 'about_image', '회사소개 요약 이미지', 'image', NULL),
  ('home', 'about_eyebrow', '회사소개 요약 라벨', 'text', 'ABOUT WOORIM'),
  ('home', 'about_title', '회사소개 요약 타이틀 (줄바꿈은 Enter로 구분)', 'textarea', '30년 이상 축적된 기술력으로\nPVC 산업을 선도합니다'),
  ('home', 'about_body', '회사소개 요약 본문', 'textarea', '우림은 엄선된 원자재와 정밀한 생산 공정을 바탕으로 다양한 산업 분야에 최적화된 PVC 제품을 공급하고 있습니다. 지속적인 설비 투자와 품질 인증을 통해 거래처와의 신뢰를 쌓아왔습니다.'),
  ('home', 'stat1_num', '통계1 숫자', 'text', '30년+'),
  ('home', 'stat1_label', '통계1 라벨', 'text', '업력'),
  ('home', 'stat2_num', '통계2 숫자', 'text', '200+'),
  ('home', 'stat2_label', '통계2 라벨', 'text', '거래처'),
  ('home', 'stat3_num', '통계3 숫자', 'text', 'ISO 인증'),
  ('home', 'stat3_label', '통계3 라벨', 'text', '품질 인증'),
  ('home', 'trust_year', '신뢰도-설립연도', 'text', '1994년'),
  ('home', 'trust_factories', '신뢰도-생산공장수', 'text', '3개소'),
  ('home', 'trust_clients', '신뢰도-거래기업수', 'text', '200+'),
  ('home', 'trust_cert', '신뢰도-품질인증', 'text', 'ISO 9001')
ON DUPLICATE KEY UPDATE content = VALUES(content);

-- ===== 회사소개 페이지 =====
INSERT INTO page_sections (page, section_key, label, field_type, content) VALUES
  ('company', 'hero_image', '페이지 히어로 배경 이미지', 'image', NULL),
  ('company', 'ceo_photo', '대표이사 사진', 'image', NULL),
  ('company', 'greeting_body1', '인사말 문단 1', 'textarea', '안녕하십니까, 우림 홈페이지를 방문해 주셔서 감사합니다.\n당사는 창립 이래 최고 품질의 PVC 제품을 생산하기 위해 끊임없이 노력해 왔으며, 고객과의 신뢰를 최우선 가치로 삼아 성장해 왔습니다.'),
  ('company', 'greeting_body2', '인사말 문단 2', 'textarea', '앞으로도 지속적인 설비 투자와 기술 혁신을 통해 더욱 안정적인 품질과 서비스를 제공하는 기업이 되겠습니다. 변함없는 관심과 성원 부탁드립니다.'),
  ('company', 'ceo_name', '대표이사 성함', 'text', '홍 길 동'),
  ('company', 'location_map', '오시는 길 지도 이미지', 'image', NULL),
  ('company', 'location_address', '주소', 'text', '경기도 OO시 OO구 OO로 123 우림빌딩'),
  ('company', 'location_phone', '대표전화', 'text', '02-000-0000'),
  ('company', 'location_email', '이메일', 'text', 'info@woorim.co.kr')
ON DUPLICATE KEY UPDATE content = VALUES(content);

-- 대표 제품 하이라이트
INSERT INTO highlight_products (tag, name, description, image_path, sort_order) VALUES
  ('PIPE', '경질 PVC 파이프', '내구성과 내화학성이 뛰어난 산업용 배관재', NULL, 1),
  ('SHEET', 'PVC 시트/판재', '가공성이 우수한 산업·건축용 시트', NULL, 2),
  ('PROFILE', 'PVC 이형압출재', '용도별 맞춤 설계가 가능한 압출 성형품', NULL, 3),
  ('COMPOUND', 'PVC 컴파운드', '용도에 최적화된 배합 원료', NULL, 4);

-- 공지사항
INSERT INTO notices (tag, title, notice_date, sort_order) VALUES
  ('공지', '2026년 하계 휴무 안내', '2026-07-02', 1),
  ('인증', 'ISO 9001 품질경영시스템 갱신 인증 완료', '2026-05-18', 2),
  ('공지', '신규 생산라인 증설 안내', '2026-04-11', 3),
  ('채용', '2026년 상반기 생산직/영업직 채용 공고', '2026-03-02', 4);

-- 연혁
INSERT INTO history_items (year, description, sort_order) VALUES
  ('2026', '3공장 신설 및 생산능력 확대', 1),
  ('2019', 'ISO 9001 품질경영시스템 인증 획득', 2),
  ('2011', '2공장 준공 및 이형압출 라인 도입', 3),
  ('2003', '수출 거래처 확대, 연 매출 100억원 달성', 4),
  ('1994', '우림 설립, PVC 파이프 생산 개시', 5);

-- 조직도
INSERT INTO org_departments (name, description, sort_order) VALUES
  ('영업팀', '영업/견적/거래처 관리', 1),
  ('생산팀', '제조/생산 공정 운영', 2),
  ('품질관리팀', '품질 검사 및 인증 관리', 3),
  ('경영관리팀', '총무/인사/회계', 4);

-- 사업영역
INSERT INTO business_areas (name, description, sort_order) VALUES
  ('PVC 파이프 제조', '산업용·건축용 배관재 생산 및 공급', 1),
  ('이형압출 가공', '고객 맞춤형 압출 성형 제품 제작', 2),
  ('수출입 거래', '해외 파트너사 대상 수출 사업 운영', 3);

-- 생산시설/설비
INSERT INTO facility_images (slot_key, caption, image_path, sort_order) VALUES
  ('facility_1', '공장 전경', NULL, 1),
  ('facility_2', '생산 설비', NULL, 2),
  ('facility_3', '생산 라인', NULL, 3),
  ('facility_4', '품질 검사', NULL, 4),
  ('facility_5', '창고/물류', NULL, 5)
ON DUPLICATE KEY UPDATE caption = VALUES(caption);
