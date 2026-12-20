CREATE DATABASE IF NOT EXISTS ehealthcare CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ehealthcare;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 phone VARCHAR(20),
 role ENUM('patient','admin') NOT NULL DEFAULT 'patient',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE doctors (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 specialization VARCHAR(100) NOT NULL,
 qualification VARCHAR(150),
 experience_years INT DEFAULT 0,
 consultation_fee DECIMAL(10,2) DEFAULT 0,
 available_days VARCHAR(150) DEFAULT 'Monday-Friday',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE appointments (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 doctor_id INT NOT NULL,
 appointment_date DATE NOT NULL,
 appointment_time TIME NOT NULL,
 reason VARCHAR(500),
 status ENUM('Booked','Cancelled','Completed') NOT NULL DEFAULT 'Booked',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_appointment_user FOREIGN KEY (user_id) REFERENCES users(id),
 CONSTRAINT fk_appointment_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id),
 UNIQUE KEY unique_doctor_slot (doctor_id, appointment_date, appointment_time)
);

INSERT INTO doctors (name,specialization,qualification,experience_years,consultation_fee,available_days) VALUES
('Dr. Aditi Sharma','Cardiologist','MBBS, MD (Cardiology)',8,600,'Monday, Wednesday, Friday'),
('Dr. Rahul Verma','Dermatologist','MBBS, MD (Dermatology)',6,500,'Tuesday, Thursday, Saturday'),
('Dr. Neha Patel','General Physician','MBBS',5,300,'Monday-Friday'),
('Dr. Arjun Mehta','Orthopedic','MBBS, MS (Orthopedics)',10,700,'Monday, Tuesday, Thursday');