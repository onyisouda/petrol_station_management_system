-- 01_create_database.sql
CREATE DATABASE IF NOT EXISTS petrol_station_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE petrol_station_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Pumps table
CREATE TABLE IF NOT EXISTS pumps (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pumps_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Fuel types table
CREATE TABLE IF NOT EXISTS fuel_types (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00,     -- price per liter
  stock DECIMAL(12,3) NOT NULL DEFAULT 0.000,    -- liters in stock
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_fuel_types_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Transactions table
CREATE TABLE IF NOT EXISTS transactions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  pump_id INT UNSIGNED NOT NULL,
  fuel_type_id INT UNSIGNED NOT NULL,
  quantity DECIMAL(12,3) NOT NULL,               -- liters sold
  total_cost DECIMAL(12,2) NOT NULL,             -- price locked at time of sale
  attendant_id INT UNSIGNED NOT NULL,
  timestamp DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_transactions_timestamp (timestamp),
  KEY idx_transactions_pump (pump_id),
  KEY idx_transactions_fuel (fuel_type_id),
  KEY idx_transactions_attendant (attendant_id),
  CONSTRAINT fk_transactions_pump
    FOREIGN KEY (pump_id) REFERENCES pumps(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_transactions_fuel
    FOREIGN KEY (fuel_type_id) REFERENCES fuel_types(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_transactions_attendant
    FOREIGN KEY (attendant_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS audit_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED DEFAULT NULL,
  username VARCHAR(100) NOT NULL,
  role VARCHAR(20) NOT NULL,
  action ENUM('login','logout') NOT NULL,
  ip_address VARCHAR(45) DEFAULT NULL,
  user_agent VARCHAR(255) DEFAULT NULL,
  timestamp DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_audit_timestamp (timestamp),
  KEY idx_audit_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
