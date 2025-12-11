-- ============================================
-- schema.sql — College Voting System Database
-- ============================================

CREATE DATABASE IF NOT EXISTS college_vote
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE college_vote;

-- -----------------------------
-- USERS TABLE
-- -----------------------------
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  name VARCHAR(150)
) ENGINE=InnoDB;

-- -----------------------------
-- CANDIDATES TABLE
-- -----------------------------
CREATE TABLE IF NOT EXISTS candidates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  description TEXT NULL,
  photo VARCHAR(255) NULL
) ENGINE=InnoDB;

-- -----------------------------
-- VOTES TABLE
-- -----------------------------
CREATE TABLE IF NOT EXISTS votes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  candidate_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY ux_student (student_id),
  CONSTRAINT fk_votes_student FOREIGN KEY (student_id)
      REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_votes_candidate FOREIGN KEY (candidate_id)
      REFERENCES candidates(id) ON DELETE CASCADE
) ENGINE=InnoDB;
