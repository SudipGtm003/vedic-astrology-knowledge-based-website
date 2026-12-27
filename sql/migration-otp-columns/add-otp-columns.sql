-- Password reset OTP (email) मा चाहिने स्तम्भहरू
-- Idempotent + portable: MySQL 8.0 has no "ADD COLUMN IF NOT EXISTS"
-- (MariaDB-only), so each column is added only when information_schema
-- says it is missing.  Safe to run on every install / upgrade.
USE vedic_astrology_learn;

SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users'
               AND COLUMN_NAME = 'otp_hash');
SET @sql := IF(@col = 0,
    'ALTER TABLE users ADD COLUMN otp_hash VARCHAR(255) NULL AFTER password_hash',
    'DO 0');   -- no-op, keeps install output clean
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @col := (SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users'
               AND COLUMN_NAME = 'otp_expires_at');
SET @sql := IF(@col = 0,
    'ALTER TABLE users ADD COLUMN otp_expires_at DATETIME NULL AFTER otp_hash',
    'DO 0');   -- no-op, keeps install output clean
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
