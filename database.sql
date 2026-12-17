-- Langkah 3: buat database
CREATE DATABASE IF NOT EXISTS vue_chat;
USE vue_chat;

-- Langkah 4: tabel users
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  status ENUM('online','offline') NOT NULL DEFAULT 'offline'
);

-- Langkah 4: tabel chat
CREATE TABLE IF NOT EXISTS chat (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  message TEXT NOT NULL,
  created_at DATETIME NOT NULL
);
