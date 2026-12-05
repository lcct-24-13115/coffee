-- For people who ALREADY have the kapeh_anne database (your current XAMPP one).
-- Keeps all your existing orders. Safe to run more than once.
-- Works on MariaDB (the one bundled with XAMPP).

USE kapeh_anne;

-- Old orders are marked 'done' so they don't flood the new admin queue,
-- then new orders default to 'pending'.
ALTER TABLE orders
  ADD COLUMN IF NOT EXISTS status ENUM('pending','preparing','ready','done','cancelled') NOT NULL DEFAULT 'done';
ALTER TABLE orders
  MODIFY status ENUM('pending','preparing','ready','done','cancelled') NOT NULL DEFAULT 'pending';

ALTER TABLE products
  ADD COLUMN IF NOT EXISTS available TINYINT(1) NOT NULL DEFAULT 1;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
