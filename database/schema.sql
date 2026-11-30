CREATE DATABASE IF NOT EXISTS eazycom_site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eazycom_site;

CREATE TABLE IF NOT EXISTS enquiries (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) DEFAULT NULL,
  service VARCHAR(120) DEFAULT NULL,
  location VARCHAR(190) DEFAULT NULL,
  message TEXT NOT NULL,
  status ENUM('new','contacted','closed') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_enquiries_status_created (status, created_at)
) ENGINE=InnoDB;
