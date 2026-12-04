-- AI-Based Electricity Bill Management System
CREATE DATABASE IF NOT EXISTS ebill_db CHARACTER SET utf8mb4;
USE ebill_db;

CREATE TABLE IF NOT EXISTS consumers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  consumer_id VARCHAR(20) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  address VARCHAR(255) NOT NULL,
  mobile VARCHAR(15) NOT NULL,
  meter_number VARCHAR(30) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- One row per consumer per month. This table is also the "usage history".
CREATE TABLE IF NOT EXISTS bills (
  id INT AUTO_INCREMENT PRIMARY KEY,
  consumer_id VARCHAR(20) NOT NULL,
  bill_month CHAR(7) NOT NULL,            -- format YYYY-MM
  prev_reading INT NOT NULL,
  curr_reading INT NOT NULL,
  units INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  status ENUM('Unpaid','Paid') DEFAULT 'Unpaid',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_consumer_month (consumer_id, bill_month),
  FOREIGN KEY (consumer_id) REFERENCES consumers(consumer_id) ON DELETE CASCADE
);
