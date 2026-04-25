CREATE DATABASE IF NOT EXISTS vet_site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vet_site;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(120) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','staff') DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(10,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  content TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  service_id INT NULL,
  pet_type VARCHAR(50),
  visit_date DATE NOT NULL,
  message TEXT,
  status ENUM('pending','approved','completed','cancelled') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL
);

CREATE TABLE contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120),
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Services
INSERT INTO services(title, description, price) VALUES
('Pet Checkup', 'General health checkup for dogs/cats and basic advice.', 500),
('Vaccination', 'Dog/Cat vaccination service with record keeping.', 800),
('Farm Consultation', 'Boiler farm health check and disease prevention guidance.', 1500);

-- Sample Blog Posts
INSERT INTO posts(title, content) VALUES
('How to keep your dog healthy', 'Give clean water, balanced food, vaccination, and regular walks. Visit vet when needed.'),
('Boiler farm basic hygiene tips', 'Keep litter dry, clean water line, proper ventilation, and isolate sick birds quickly.');