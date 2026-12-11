CREATE DATABASE IF NOT EXISTS technews_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE technews_db;

CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL DEFAULT 'Technology',
    description TEXT NOT NULL,
    image VARCHAR(500) DEFAULT '',
    author VARCHAR(120) DEFAULT 'TechNews',
    published_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    username VARCHAR(100) DEFAULT '',
    email VARCHAR(180) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    dob VARCHAR(50) DEFAULT '',
    gender VARCHAR(30) DEFAULT '',
    interests TEXT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO articles (title, category, description, image, author) VALUES
('OpenAI Announces New AI Technology', 'Technology', 'ChatGPT continues to bring new developments in artificial intelligence and technology.', 'https://cloudfront-us-east-2.images.arcpublishing.com/reuters/LGAM2WZ2NRL5PONLNMX6P7XCPI.jpg', 'TechNews'),
('iPhone 18 Pro Launch', 'Gadgets', 'Latest iPhone features and technology updates.', 'https://www.gadgetinsiders.com/wp-content/uploads/2025/03/Apples-First-Foldable-iPhone-Could-Launch-by-2026-%E2%80%93-Heres-What-We-Know-So-Far-About-the-2500-Device1.webp', 'TechNews'),
('Latest Cybersecurity Updates', 'Technology', 'Important cybersecurity developments and technology news.', '', 'TechNews'),
('Future of Robotics and Artificial Intelligence', 'Science', 'Robotics continues to change industries around the world.', '', 'TechNews'),
('Google Introduces New AI Features', 'Technology', 'Google introduces new artificial intelligence features for users.', '', 'TechNews');
