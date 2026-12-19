-- 5olala Learn database (CONTRACT section 5).
-- Import into an empty database you created yourself (locally: 5olala).
-- Then import seed.sql. Running this file again deletes all data.

SET NAMES utf8mb4;

-- Drop children before parents so the foreign keys allow it.
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS completions;
DROP TABLE IF EXISTS lessons;
DROP TABLE IF EXISTS chapters;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(20)  NOT NULL UNIQUE,
  email         VARCHAR(254) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE courses (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug       VARCHAR(60)  NOT NULL UNIQUE,
  title      VARCHAR(100) NOT NULL,
  summary    VARCHAR(300) NOT NULL,
  level      ENUM('beginner','intermediate') NOT NULL,
  topic      ENUM('basics','functions','arrays','dom','async') NOT NULL,
  position   SMALLINT UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE chapters (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  course_id  INT UNSIGNED NOT NULL,
  title      VARCHAR(100) NOT NULL,
  position   SMALLINT UNSIGNED NOT NULL,
  UNIQUE (course_id, position),
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lessons (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  chapter_id INT UNSIGNED NOT NULL,
  position   SMALLINT UNSIGNED NOT NULL,
  type       ENUM('reading','quiz','code') NOT NULL,
  title      VARCHAR(100) NOT NULL,
  intro      TEXT NOT NULL,
  hint       TEXT NULL,
  xp_reward  SMALLINT UNSIGNED NOT NULL DEFAULT 10,
  data       JSON NOT NULL,          -- shape depends on type, see CONTRACT section 5
  UNIQUE (chapter_id, position),
  FOREIGN KEY (chapter_id) REFERENCES chapters(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- One row per finished lesson. The primary key makes a second completion of
-- the same lesson impossible, so XP can never be earned twice.
CREATE TABLE completions (
  user_id      INT UNSIGNED NOT NULL,
  lesson_id    INT UNSIGNED NOT NULL,
  completed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, lesson_id),
  FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
  FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contact_messages (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NULL,
  name       VARCHAR(60)  NOT NULL,
  email      VARCHAR(254) NOT NULL,
  topic      ENUM('bug','content','account','other') NOT NULL,
  message    TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
