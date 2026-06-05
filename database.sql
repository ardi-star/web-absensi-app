

------------------------ DELETE DATABASE ------------------------
DELETE FROM mahasiswa;


------------------------ CREATE DATABASE ------------------------
CREATE TABLE users (
    -> 
    ->     id INT AUTO_INCREMENT PRIMARY KEY,
    -> 
    ->     nama VARCHAR(100),
    -> 
    ->     nim VARCHAR(30),
    -> 
    ->     password VARCHAR(255)
    -> 
    -> );

--------------------- ADD ROLE -----------------------
ALTER TABLE users
ADD role VARCHAR(20);

---------------------- INSERT DATA LOGIN -----------------------
INSERT INTO users
(nama, nim, password, role)

VALUES

(
    'Administrator',
    'admin',
    md5('admin123'),
    'admin'
),

(
    'Dosen Informatika',
    'dosen',
    md5('dosen123'),
    'dosen'
),

(
    'Ardi',
    '231091700123',
    md5('12345'),
    'mahasiswa'
);

-- Tabel jadwal mata kuliah
CREATE TABLE jadwal_matkul (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nim VARCHAR(20),
    matkul VARCHAR(100),
    dosen VARCHAR(100),
    hari VARCHAR(20),
    jam_mulai TIME,
    jam_selesai TIME,
    ruang VARCHAR(50)
);

-- Tabel jadwal UTS/UAS
CREATE TABLE jadwal_uts_uas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nim VARCHAR(20),
    matkul VARCHAR(100),
    jenis ENUM('UTS','UAS'),
    tanggal DATE,
    jam TIME,
    ruang VARCHAR(50)
);