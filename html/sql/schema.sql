CREATE DATABASE IF NOT EXISTS woorim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE woorim;

CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 단일 텍스트/이미지 항목 (히어로 문구, 인사말 등)
CREATE TABLE IF NOT EXISTS page_sections (
  id INT AUTO_INCREMENT PRIMARY KEY,
  page VARCHAR(50) NOT NULL,
  section_key VARCHAR(100) NOT NULL,
  label VARCHAR(150) NOT NULL,
  field_type ENUM('text','textarea','image') NOT NULL,
  content TEXT,
  UNIQUE KEY uniq_page_section (page, section_key)
) ENGINE=InnoDB;

-- 메인: 대표 제품 하이라이트
CREATE TABLE IF NOT EXISTS highlight_products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tag VARCHAR(50) NOT NULL,
  name VARCHAR(150) NOT NULL,
  description VARCHAR(255) NOT NULL,
  image_path VARCHAR(255),
  sort_order INT DEFAULT 0
) ENGINE=InnoDB;

-- 메인: 공지사항
CREATE TABLE IF NOT EXISTS notices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tag VARCHAR(30) NOT NULL,
  title VARCHAR(255) NOT NULL,
  notice_date DATE NOT NULL,
  sort_order INT DEFAULT 0
) ENGINE=InnoDB;

-- 회사소개: 연혁
CREATE TABLE IF NOT EXISTS history_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  year VARCHAR(10) NOT NULL,
  description VARCHAR(255) NOT NULL,
  sort_order INT DEFAULT 0
) ENGINE=InnoDB;

-- 회사소개: 조직도
CREATE TABLE IF NOT EXISTS org_departments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description VARCHAR(255) NOT NULL,
  sort_order INT DEFAULT 0
) ENGINE=InnoDB;

-- 회사소개: 사업영역
CREATE TABLE IF NOT EXISTS business_areas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  description VARCHAR(255) NOT NULL,
  sort_order INT DEFAULT 0
) ENGINE=InnoDB;

-- 회사소개: 생산시설/설비 (고정 5슬롯)
CREATE TABLE IF NOT EXISTS facility_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slot_key VARCHAR(30) UNIQUE NOT NULL,
  caption VARCHAR(100) NOT NULL,
  image_path VARCHAR(255),
  sort_order INT DEFAULT 0
) ENGINE=InnoDB;
