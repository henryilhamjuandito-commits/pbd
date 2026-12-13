CREATE DATABASE IF NOT EXISTS db_ci3_auth CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_ci3_auth;

CREATE TABLE IF NOT EXISTS users (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  name             VARCHAR(100) NOT NULL,
  email            VARCHAR(100) NOT NULL UNIQUE,
  password         VARCHAR(255) NOT NULL,          -- hasil password_hash(), bukan teks biasa
  reset_token      VARCHAR(64)  DEFAULT NULL,      -- bin2hex(random_bytes(32))
  reset_expires_at DATETIME     DEFAULT NULL,      -- berlaku 1 jam
  created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
