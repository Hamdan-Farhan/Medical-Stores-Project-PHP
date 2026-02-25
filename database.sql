-- أنشئ قاعدة البيانات
CREATE DATABASE IF NOT EXISTS medical_store CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE medical_store;

-- جدول المستخدمين
DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') DEFAULT 'user',
  is_online TINYINT(1) DEFAULT 0,
  last_login TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- كلمة المرور لكلٍ منهما: 123456 (مشّفرة مسبقًا بـ password_hash)
INSERT INTO users (username, password, role) VALUES
('admin', '$2y$10$G2p9znyeT/PgklU.oRSPw.RoUEV3Qfi8tPZFtvl1x/OcFYXJzR6O6', 'admin'),
('user1', '$2y$10$G2p9znyeT/PgklU.oRSPw.RoUEV3Qfi8tPZFtvl1x/OcFYXJzR6O6', 'user');

-- جدول الموردين (للتوسعة لاحقًا)
DROP TABLE IF EXISTS suppliers;
CREATE TABLE suppliers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  phone VARCHAR(30),
  email VARCHAR(120),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO suppliers (name, phone, email) VALUES
('مؤسسة الشفاء', '777000111', 'info@shifa.com'),
('دوائي للتوريد', '777000222', 'sales@dawaee.com');

-- جدول الأصناف
DROP TABLE IF EXISTS items;
CREATE TABLE items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  quantity INT NOT NULL DEFAULT 0,
  price DECIMAL(10,2) DEFAULT 0,
  supplier_id INT NULL,
  production_date DATE,
  expiry_date DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_items_suppliers FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL ON UPDATE CASCADE
);

INSERT INTO items (name, quantity, price, supplier_id, production_date, expiry_date) VALUES
('باراسيتامول 500mg', 120, 2.50, 1, '2025-01-01', '2027-01-01'),
('أموكسيسيلين 250mg', 15, 5.00, 2, '2024-12-01', '2025-09-10'),
('فيتامين C 1000mg', 8, 3.75, 2, '2025-03-01', '2025-09-25');
