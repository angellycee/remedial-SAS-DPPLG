CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

CREATE TABLE IF NOT EXISTS buku (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    judul        VARCHAR(200) NOT NULL,
    penulis      VARCHAR(100) NOT NULL,
    penerbit     VARCHAR(100) NOT NULL,
    tahun_terbit YEAR        NOT NULL
);

INSERT INTO buku (judul, penulis, penerbit, tahun_terbit) VALUES
('Laskar Pelangi',   'Andrea Hirata',           'Bentang Pustaka', 2005),
('Bumi Manusia',     'Pramoedya Ananta Toer',   'Hasta Mitra',     1980),
('Filosofi Teras',   'Henry Manampiring',       'Kompas',          2018),
('Negeri 5 Menara',  'Ahmad Fuadi',             'Gramedia',        2009),
('Pulang',           'Tere Liye',               'Republika',       2015);