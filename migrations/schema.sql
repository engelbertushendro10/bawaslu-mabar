geofences-- Backend Absensi Bawaslu Manggarai Barat
-- MySQL / MariaDB

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nip VARCHAR(32) NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','employee') NOT NULL DEFAULT 'employee',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_nip (nip)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS api_tokens (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  token_hash CHAR(64) NOT NULL,
  device_name VARCHAR(80) NULL,
  expires_at DATETIME NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  revoked_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_tokens_hash (token_hash),
  KEY idx_tokens_user (user_id),
  KEY idx_tokens_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS geofences (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(80) NOT NULL,
  center_lat DECIMAL(10,7) NOT NULL,
  center_lng DECIMAL(10,7) NOT NULL,
  radius_m INT NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS attendance (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  work_date DATE NOT NULL,
  checkin_at DATETIME NULL,
  checkin_lat DECIMAL(10,7) NULL,
  checkin_lng DECIMAL(10,7) NULL,
  checkin_distance_m INT NULL,
  checkin_in_radius TINYINT(1) NULL,
  checkout_at DATETIME NULL,
  checkout_lat DECIMAL(10,7) NULL,
  checkout_lng DECIMAL(10,7) NULL,
  checkout_distance_m INT NULL,
  checkout_in_radius TINYINT(1) NULL,
  note VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_attendance_user_date (user_id, work_date),
  KEY idx_attendance_date (work_date),
  KEY idx_attendance_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS leave_requests (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  type ENUM('izin','sakit','cuti','perjalanan_dinas','libur','alpa') NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  reason VARCHAR(255) NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  admin_note VARCHAR(255) NULL,
  decided_by BIGINT UNSIGNED NULL,
  decided_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_leave_user (user_id),
  KEY idx_leave_status (status),
  KEY idx_leave_decided_by (decided_by),
  KEY idx_leave_dates (start_date, end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS user_faces (
  user_id BIGINT UNSIGNED NOT NULL,
  model VARCHAR(64) NOT NULL,
  embedding MEDIUMBLOB NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS attendance_events (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  event_id CHAR(64) NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  type ENUM('checkin','checkout') NOT NULL,
  client_time DATETIME NOT NULL,
  received_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  lat DECIMAL(10,7) NOT NULL,
  lng DECIMAL(10,7) NOT NULL,
  accuracy_m INT NULL,
  distance_m INT NULL,
  in_radius TINYINT(1) NULL,
  face_score DOUBLE NULL,
  face_match TINYINT(1) NULL,
  status ENUM('pending','accepted','rejected','duplicate') NOT NULL DEFAULT 'pending',
  reject_reason VARCHAR(64) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_att_event_id (event_id),
  KEY idx_att_event_user (user_id),
  KEY idx_att_event_type (type),
  KEY idx_att_event_time (client_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add foreign keys after all tables exist (avoids import-order issues in some tools)
ALTER TABLE api_tokens
  ADD CONSTRAINT fk_tokens_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;

ALTER TABLE attendance
  ADD CONSTRAINT fk_attendance_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;

ALTER TABLE leave_requests
  ADD CONSTRAINT fk_leave_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  ADD CONSTRAINT fk_leave_admin FOREIGN KEY (decided_by) REFERENCES users(id) ON DELETE SET NULL;

ALTER TABLE user_faces
  ADD CONSTRAINT fk_user_faces_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;

ALTER TABLE attendance_events
  ADD CONSTRAINT fk_attendance_events_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;

-- Seed default geofence (change later in admin)
INSERT INTO geofences (name, center_lat, center_lng, radius_m, is_active)
SELECT 'Kantor', -8.4960000, 119.8870000, 200, 1
WHERE NOT EXISTS (SELECT 1 FROM geofences);

-- Admin user dibuat lewat halaman /admin/setup (lebih aman karena hash dibuat oleh PHP di server)

SET FOREIGN_KEY_CHECKS = 1;
