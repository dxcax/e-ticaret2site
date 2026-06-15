-- eticaret veritabani
CREATE DATABASE IF NOT EXISTS eticaret
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE eticaret;

-- kullanicilar tablosu
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    role VARCHAR(20) DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ornek kullanicilar
INSERT INTO users (username, password, email, role) VALUES 
('admin123', '1234', 'admin@eticaret.com', 'admin'),
('yusuf_emir', 'emir2024', 'emir@sahin.com', 'admin'),
('test_user', 'test1234', 'test@user.com', 'customer'),
('john_doe', 'password123', 'john@doe.com', 'customer'),
('support_agent', 'destek77', 'destek@eticaret.com', 'support');

-- urunler tablosu
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    category VARCHAR(50),
    price DECIMAL(10,2) DEFAULT 0.00,
    stock INT DEFAULT 0
);

-- ornek urunler
INSERT INTO products (name, description, category, price, stock) VALUES 
('Apple iPhone 15 Pro Max', 'Titanyum kasa, A17 Pro çip, 256GB hafıza.', 'Telefon', 75999.00, 15),
('Samsung Galaxy S24 Ultra', 'Yapay zeka destekli, titanyum çerçeveli Android amiral gemisi.', 'Telefon', 69999.00, 24),
('Apple MacBook Pro M3', '14 inç Liquid Retina XDR ekran, 18GB Birleşik Bellek, 512GB SSD.', 'Bilgisayar', 89999.00, 5),
('Asus ROG Strix G16', 'Intel Core i9 13980HX, RTX 4070, 32GB RAM Oyuncu Bilgisayarı.', 'Bilgisayar', 65499.00, 10),
('Sony PlayStation 5', '825GB SSD, Çift DualSense kontrolcü dahil.', 'Oyun Konsolu', 24999.00, 50),
('Microsoft Xbox Series X', '1TB Özel SSD, 4K 120 FPS destekli yeni nesil konsol.', 'Oyun Konsolu', 22499.00, 30),
('AirPods Pro (2. Nesil)', 'Aktif Gürültü Engelleme ve Adaptif Ses özellikli kablosuz kulaklık.', 'Aksesuar', 8499.00, 100),
('Samsung Odyssey G9', '49 inç Kavisli, 240Hz, 1ms, Ultra Geniş Oyuncu Monitörü.', 'Monitör', 42999.00, 8),
('Logitech MX Master 3S', 'Sessiz tıklama, 8K DPI hassasiyetli kablosuz profesyonel mouse.', 'Aksesuar', 3499.00, 45),
('Nintendo Switch OLED', '7 inç OLED ekranlı taşınabilir oyun konsolu.', 'Oyun Konsolu', 14999.00, 20);

-- ---------------------------------------------------------
-- stored xss icin guvensiz mesajlar tablosu
CREATE TABLE IF NOT EXISTS messages_acik (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(255),
    message TEXT,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- stored xss icin guvenli mesajlar tablosu
CREATE TABLE IF NOT EXISTS messages_kapali (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(255),
    message TEXT,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
