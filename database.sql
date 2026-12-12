CREATE DATABASE IF NOT EXISTS db_perpustakaan;
USE db_perpustakaan;

CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) NOT NULL,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tahun INT NOT NULL
);

INSERT INTO buku (isbn, judul, penulis, tahun) VALUES
('978-979-3062-79-2', 'Laskar Pelangi', 'Andrea Hirata', 2005),
('978-602-03-3295-6', 'Bumi', 'Tere Liye', 2014);