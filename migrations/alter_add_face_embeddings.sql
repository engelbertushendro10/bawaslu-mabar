-- Add support for multiple face embeddings per user.
-- Safe to run multiple times.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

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

-- Add foreign key if missing (ignore error if already exists)
ALTER TABLE user_face_embeddings
  ADD CONSTRAINT fk_user_face_embeddings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;

SET FOREIGN_KEY_CHECKS = 1;

