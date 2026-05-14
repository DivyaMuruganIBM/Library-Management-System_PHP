CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;
CREATE TABLE IF NOT EXISTS books(
id INT AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(150),
author VARCHAR(120),
category VARCHAR(100),
quantity INT
);
INSERT INTO books(title,author,category,quantity) VALUES
('Atomic Habits','James Clear','Self Help',10),
('Clean Code','Robert Martin','Programming',5);
