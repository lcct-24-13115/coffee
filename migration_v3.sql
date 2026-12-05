-- Adds dine-in/pickup info and order tracking. Keeps all existing data.
-- Run AFTER migration_v2.sql. Safe to run more than once (MariaDB / XAMPP).

USE kapeh_anne;

ALTER TABLE orders ADD COLUMN IF NOT EXISTS order_type ENUM('dine_in','pickup') NOT NULL DEFAULT 'pickup';
ALTER TABLE orders ADD COLUMN IF NOT EXISTS table_no VARCHAR(10) NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS phone VARCHAR(20) NULL;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS track_token CHAR(16) NULL;
