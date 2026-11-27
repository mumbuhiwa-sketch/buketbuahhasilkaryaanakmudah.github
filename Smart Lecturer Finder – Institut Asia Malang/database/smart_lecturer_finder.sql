CREATE DATABASE IF NOT EXISTS smart_lecturer_finder CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_lecturer_finder;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','lecturer','admin') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS students (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  student_code VARCHAR(30) NOT NULL UNIQUE,
  full_name VARCHAR(120) NOT NULL,
  study_program VARCHAR(120) NOT NULL DEFAULT 'Teknik Informatika',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS lecturers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL UNIQUE,
  lecturer_code VARCHAR(30) NOT NULL UNIQUE,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  expertise VARCHAR(100) NOT NULL,
  photo_path VARCHAR(255) NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS buildings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  building_code VARCHAR(10) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  building_type VARCHAR(60) NOT NULL DEFAULT 'Akademik',
  description VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS floors (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  building_id INT UNSIGNED NOT NULL,
  floor_number INT NOT NULL,
  name VARCHAR(80) NOT NULL,
  UNIQUE KEY unique_building_floor(building_id, floor_number),
  FOREIGN KEY (building_id) REFERENCES buildings(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS rooms (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  building_id INT UNSIGNED NULL,
  floor_id INT UNSIGNED NULL,
  name VARCHAR(120) NOT NULL,
  room_number VARCHAR(30) NULL UNIQUE,
  room_type VARCHAR(60) NOT NULL DEFAULT 'Ruang Kelas',
  capacity INT NOT NULL DEFAULT 30,
  width INT NOT NULL DEFAULT 1000,
  height INT NOT NULL DEFAULT 620,
  FOREIGN KEY (building_id) REFERENCES buildings(id) ON DELETE SET NULL,
  FOREIGN KEY (floor_id) REFERENCES floors(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS desks (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  room_id INT UNSIGNED NOT NULL,
  desk_code VARCHAR(10) NOT NULL,
  x INT NOT NULL,
  y INT NOT NULL,
  UNIQUE KEY unique_room_desk(room_id, desk_code),
  FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS lecturer_assignments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lecturer_id INT UNSIGNED NOT NULL UNIQUE,
  desk_id INT UNSIGNED NOT NULL UNIQUE,
  assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (lecturer_id) REFERENCES lecturers(id) ON DELETE CASCADE,
  FOREIGN KEY (desk_id) REFERENCES desks(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS lecturer_schedules (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lecturer_id INT UNSIGNED NOT NULL,
  day_name VARCHAR(20) NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  course_name VARCHAR(120) NOT NULL,
  FOREIGN KEY (lecturer_id) REFERENCES lecturers(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS lecturer_status (
  lecturer_id INT UNSIGNED PRIMARY KEY,
  attendance ENUM('Hadir','Tidak hadir','Tidak diketahui') NOT NULL DEFAULT 'Tidak diketahui',
  busyness ENUM('Tersedia','Sibuk') NOT NULL DEFAULT 'Tersedia',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (lecturer_id) REFERENCES lecturers(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS search_history (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  lecturer_id INT UNSIGNED NULL,
  query_text VARCHAR(160),
  searched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (lecturer_id) REFERENCES lecturers(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS activity_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  action VARCHAR(120) NOT NULL,
  metadata JSON NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS navigation_nodes (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  node_code VARCHAR(40) NOT NULL UNIQUE,
  building_id INT UNSIGNED NULL,
  floor_id INT UNSIGNED NULL,
  node_name VARCHAR(120) NOT NULL,
  node_type ENUM('Entrance','Corridor','Stair','Elevator','Room','Lecturer Room','Desk') NOT NULL,
  x INT NOT NULL DEFAULT 0,
  y INT NOT NULL DEFAULT 0,
  FOREIGN KEY (building_id) REFERENCES buildings(id) ON DELETE SET NULL,
  FOREIGN KEY (floor_id) REFERENCES floors(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS navigation_edges (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  from_node_id BIGINT UNSIGNED NOT NULL,
  to_node_id BIGINT UNSIGNED NOT NULL,
  distance_m DECIMAL(8,2) NOT NULL DEFAULT 1,
  bidirectional TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (from_node_id) REFERENCES navigation_nodes(id) ON DELETE CASCADE,
  FOREIGN KEY (to_node_id) REFERENCES navigation_nodes(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS location_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  source ENUM('simulation','gps','qr','ble','wifi','iot') NOT NULL DEFAULT 'simulation',
  building_id INT UNSIGNED NULL,
  floor_id INT UNSIGNED NULL,
  latitude DECIMAL(10,7) NULL,
  longitude DECIMAL(10,7) NULL,
  accuracy_m DECIMAL(8,2) NULL,
  recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (building_id) REFERENCES buildings(id) ON DELETE SET NULL,
  FOREIGN KEY (floor_id) REFERENCES floors(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS qr_locations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  qr_code VARCHAR(120) NOT NULL UNIQUE,
  node_id BIGINT UNSIGNED NOT NULL,
  label VARCHAR(120) NOT NULL,
  active TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (node_id) REFERENCES navigation_nodes(id) ON DELETE CASCADE
);

-- Seed gedung dan lantai simulasi
INSERT IGNORE INTO buildings (building_code, name, building_type, description) VALUES
('A', 'Gedung A', 'Akademik', 'Pusat kegiatan akademik dan ruang kelas.'),
('B', 'Gedung B', 'Ruang Dosen', 'Gedung penempatan dosen dan konsultasi mahasiswa.'),
('C', 'Gedung C', 'Laboratorium', 'Laboratorium komputasi dan ruang praktikum.'),
('D', 'Gedung D', 'Administrasi', 'Layanan administrasi akademik kampus.'),
('LAB', 'Gedung Laboratorium', 'Riset', 'Area riset, eksperimen teknologi, dan studio.');

INSERT IGNORE INTO floors (building_id, floor_number, name)
SELECT id, 1, 'Lantai 1' FROM buildings WHERE building_code IN ('A','B','C','D','LAB');
INSERT IGNORE INTO floors (building_id, floor_number, name)
SELECT id, 2, 'Lantai 2' FROM buildings WHERE building_code IN ('A','B','C','D','LAB');
INSERT IGNORE INTO floors (building_id, floor_number, name)
SELECT id, 3, 'Lantai 3' FROM buildings WHERE building_code IN ('A','LAB');

-- Seed ruangan utama (id=1 Ruang Dosen Utama)
INSERT IGNORE INTO rooms (id, building_id, floor_id, name, room_number, room_type, capacity, width, height)
SELECT 1, b.id, f.id, 'Ruang Dosen Utama', 'R-201', 'Ruang Dosen', 24, 1000, 620
FROM buildings b JOIN floors f ON f.building_id = b.id AND f.floor_number = 2
WHERE b.building_code = 'B';

INSERT IGNORE INTO desks (room_id, desk_code, x, y) VALUES
(1,'A1',190,90),(1,'A2',370,90),(1,'A3',630,90),(1,'A4',810,90),
(1,'B1',190,165),(1,'B2',370,165),(1,'B3',630,165),(1,'B4',810,165),
(1,'C1',190,230),(1,'C2',370,230),(1,'C3',630,230),(1,'C4',810,230),
(1,'D1',190,390),(1,'D2',370,390),(1,'D3',630,390),(1,'D4',810,390),
(1,'E1',190,465),(1,'E2',370,465),(1,'E3',630,465),(1,'E4',810,465),
(1,'F1',190,540),(1,'F2',370,540),(1,'F3',630,540),(1,'F4',810,540);

-- Seed akun demo (password hash Bcrypt untuk mahasiswa123 / dosen123 / admin123)
INSERT IGNORE INTO users (id, email, password_hash, role) VALUES
(1, 'mahasiswa@asia.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
(2, 'dosen@asia.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'lecturer'),
(3, 'admin@asia.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT IGNORE INTO students (user_id, student_code, full_name, study_program) VALUES
(1, '23110042', 'Nadia Putri', 'Teknik Informatika');

INSERT IGNORE INTO lecturers (id, user_id, lecturer_code, full_name, email, expertise) VALUES
(1, 2, 'DSN-001', 'Andi Pratama', 'dosen@asia.ac.id', 'Artificial Intelligence'),
(2, NULL, 'DSN-002', 'Budi Santoso', 'budi.santoso@asia.ac.id', 'Software Engineering'),
(3, NULL, 'DSN-003', 'Citra Lestari', 'citra.lestari@asia.ac.id', 'Data Science'),
(4, NULL, 'DSN-004', 'Dewi Anggraini', 'dewi.anggraini@asia.ac.id', 'Cyber Security');

INSERT IGNORE INTO lecturer_assignments (lecturer_id, desk_id)
SELECT 1, id FROM desks WHERE room_id = 1 AND desk_code = 'A1';
INSERT IGNORE INTO lecturer_assignments (lecturer_id, desk_id)
SELECT 2, id FROM desks WHERE room_id = 1 AND desk_code = 'A2';
INSERT IGNORE INTO lecturer_assignments (lecturer_id, desk_id)
SELECT 3, id FROM desks WHERE room_id = 1 AND desk_code = 'A3';
INSERT IGNORE INTO lecturer_assignments (lecturer_id, desk_id)
SELECT 4, id FROM desks WHERE room_id = 1 AND desk_code = 'A4';

INSERT IGNORE INTO lecturer_status (lecturer_id, attendance, busyness) VALUES
(1, 'Hadir', 'Tersedia'),
(2, 'Hadir', 'Tersedia'),
(3, 'Hadir', 'Sibuk'),
(4, 'Tidak hadir', 'Tersedia');

INSERT IGNORE INTO lecturer_schedules (lecturer_id, day_name, start_time, end_time, course_name) VALUES
(1, 'Senin', '08:00:00', '10:30:00', 'Pemrograman Web'),
(1, 'Rabu', '13:00:00', '15:30:00', 'Praktikum Artificial Intelligence'),
(2, 'Selasa', '09:00:00', '11:30:00', 'Rekayasa Perangkat Lunak');
