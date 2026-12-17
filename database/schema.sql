CREATE DATABASE IF NOT EXISTS student_management
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_management;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nim       VARCHAR(20)  NOT NULL UNIQUE,
    nama       VARCHAR(100) NOT NULL,
    jurusan      ENUM('Teknik Informatika','Sistem Informasi','Teknik Elektro','Teknik Mesin') NOT NULL,
    email      VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO mahasiswa (nim, nama, jurusan, email) VALUES
('231001', 'Rizky Saputra', 'Teknik Informatika', 'rizky@mail.com'),
('231002', 'Nadia Putri', 'Sistem Informasi', 'nadia@mail.com'),
('231003', 'Bagas Wicaksono', 'Teknik Elektro', 'bagas@mail.com'),
('231004', 'Salsa Amelia', 'Teknik Mesin', 'salsa@mail.com'),
('231005', 'Dimas Ardian', 'Teknik Informatika', 'dimas@mail.com'),
('231006', 'Putri Maharani', 'Sistem Informasi', 'putri@mail.com'),
('231007', 'Fajar Nugroho', 'Teknik Elektro', 'fajar@mail.com'),
('231008', 'Intan Permata', 'Teknik Mesin', 'intan@mail.com'),
('231009', 'Yoga Prasetyo', 'Teknik Informatika', 'yoga@mail.com');
