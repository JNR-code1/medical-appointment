CREATE DATABASE IF NOT EXISTS medical_appointment
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE medical_appointment;

CREATE TABLE IF NOT EXISTS admins (
  id INT NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS register (
  id INT NOT NULL AUTO_INCREMENT,
  full_name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  contact BIGINT(15) NOT NULL,
  password VARCHAR(225) NOT NULL,
  profile_pic VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY unique_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS appointment (
  full_name VARCHAR(255) NOT NULL,
  birthdate BIGINT(20) NOT NULL,
  guardian VARCHAR(255) NOT NULL,
  app_date DATE NOT NULL,
  time TIME NOT NULL,
  contacts VARCHAR(15) NOT NULL,
  email VARCHAR(255) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Pending',
  id INT NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
