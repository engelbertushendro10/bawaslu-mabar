-- Run this if you already imported an older schema and don't want to re-import.
-- Safe to run multiple times.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS user_faces (
  user_id BIGINT UNSIGNED NOT NULL,
  model VARCHAR(64) NOT NULL,
  embedding MEDIUMBLOB NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- New: support multiple face samples per user
CREATE TABLE IF NOT EXISTS user_face_embeddings (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  model VARCHAR(64) NOT NULL,
  embedding MEDIUMBLOB NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_face_emb_user (user_id),
  KEY idx_face_emb_model (model)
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

-- Add foreign keys if missing (MySQL doesn't have IF NOT EXISTS for FK, so ignore errors if already added)
ALTER TABLE user_faces
  ADD CONSTRAINT fk_user_faces_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;

ALTER TABLE user_face_embeddings
  ADD CONSTRAINT fk_user_face_embeddings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;

ALTER TABLE attendance_events
  ADD CONSTRAINT fk_attendance_events_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;

SET FOREIGN_KEY_CHECKS = 1;
