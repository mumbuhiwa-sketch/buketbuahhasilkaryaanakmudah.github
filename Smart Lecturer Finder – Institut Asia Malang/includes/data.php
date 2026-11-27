<?php
declare(strict_types=1);

/**
 * Repository data terpadu berbasis JSON storage (`storage/store.json`)
 * sehingga perubahan dari Admin, Dosen, dan Mahasiswa tersinkron secara persisten
 * tanpa wajib setup MySQL terlebih dahulu.
 */

function store_file_path(): string {
    return __DIR__ . '/../storage/store.json';
}

function default_store_seed(): array {
    $buildings = [
        [
            'code' => 'A',
            'name' => 'Gedung A',
            'type' => 'Akademik',
            'floors' => 3,
            'description' => 'Pusat kegiatan akademik, ruang kelas teori, dan ruang konsultasi.',
            'svg' => ['x' => 95, 'y' => 80, 'w' => 205, 'h' => 130],
            'pos3d' => ['x' => -7, 'z' => -5, 'color' => '#2563eb'],
        ],
        [
            'code' => 'B',
            'name' => 'Gedung B',
            'type' => 'Ruang Dosen',
            'floors' => 2,
            'description' => 'Gedung utama penempatan dosen Teknik Informatika dan ruang kerja.',
            'svg' => ['x' => 665, 'y' => 75, 'w' => 220, 'h' => 145],
            'pos3d' => ['x' => 7, 'z' => -5, 'color' => '#06b6d4'],
        ],
        [
            'code' => 'C',
            'name' => 'Gedung C',
            'type' => 'Laboratorium',
            'floors' => 2,
            'description' => 'Laboratorium komputasi, jaringan, dan ruang praktikum.',
            'svg' => ['x' => 95, 'y' => 420, 'w' => 205, 'h' => 120],
            'pos3d' => ['x' => -7, 'z' => 5, 'color' => '#16a34a'],
        ],
        [
            'code' => 'D',
            'name' => 'Gedung D',
            'type' => 'Administrasi',
            'floors' => 2,
            'description' => 'Layanan administrasi akademik, kemahasiswaan, dan BAAK.',
            'svg' => ['x' => 665, 'y' => 420, 'w' => 220, 'h' => 120],
            'pos3d' => ['x' => 7, 'z' => 5, 'color' => '#f59e0b'],
        ],
        [
            'code' => 'LAB',
            'name' => 'Gedung Laboratorium',
            'type' => 'Riset',
            'floors' => 3,
            'description' => 'Area riset AI, studio multimedia, dan eksperimen IoT.',
            'svg' => ['x' => 398, 'y' => 430, 'w' => 204, 'h' => 110],
            'pos3d' => ['x' => 0, 'z' => 5.6, 'color' => '#7c3aed'],
        ],
    ];

    $floors = [];
    foreach ($buildings as $b) {
        for ($i = 1; $i <= $b['floors']; $i++) {
            $floors[] = [
                'building' => $b['code'],
                'floor_number' => $i,
                'name' => 'Lantai ' . $i,
                'facilities' => $i === 1 ? 'Pintu Utama · Tangga · Lift · Resepsionis' : 'Tangga Utama · Lift · Lorong Akademik',
            ];
        }
    }

    $rooms = [
        ['number' => 'R-201', 'name' => 'Ruang Dosen Utama', 'building' => 'B', 'floor' => 2, 'type' => 'Ruang Dosen', 'capacity' => 24, 'description' => 'Ruang kerja dosen utama dengan 24 meja terpetakan (A1–F4).'],
        ['number' => 'R-202', 'name' => 'Ruang Riset AI', 'building' => 'B', 'floor' => 2, 'type' => 'Ruang Dosen', 'capacity' => 6, 'description' => 'Ruang riset dan bimbingan tugas akhir bidang AI.'],
        ['number' => 'R-101B', 'name' => 'Lobby & Layanan Dosen', 'building' => 'B', 'floor' => 1, 'type' => 'Administrasi', 'capacity' => 12, 'description' => 'Area informasi tamu dan transit mahasiswa di Gedung B.'],
        ['number' => 'R-101', 'name' => 'Ruang Kelas 101', 'building' => 'A', 'floor' => 1, 'type' => 'Ruang Kelas', 'capacity' => 40, 'description' => 'Ruang perkuliahan reguler lantai 1 Gedung A.'],
        ['number' => 'R-102', 'name' => 'Ruang Kelas 102', 'building' => 'A', 'floor' => 1, 'type' => 'Ruang Kelas', 'capacity' => 40, 'description' => 'Ruang perkuliahan reguler lantai 1 Gedung A.'],
        ['number' => 'R-201A', 'name' => 'Ruang Koordinator Prodi', 'building' => 'A', 'floor' => 2, 'type' => 'Ruang Dosen', 'capacity' => 8, 'description' => 'Ruang koordinator program studi & perwalian.'],
        ['number' => 'R-301A', 'name' => 'Aula Seminar Mini', 'building' => 'A', 'floor' => 3, 'type' => 'Ruang Seminar', 'capacity' => 60, 'description' => 'Ruang seminar skripsi dan workshop mahasiswa.'],
        ['number' => 'R-101C', 'name' => 'Lab Jaringan Dasar', 'building' => 'C', 'floor' => 1, 'type' => 'Laboratorium', 'capacity' => 32, 'description' => 'Laboratorium jaringan komputer dan keamanan siber.'],
        ['number' => 'R-201C', 'name' => 'Ruang Kepala Lab', 'building' => 'C', 'floor' => 2, 'type' => 'Ruang Dosen', 'capacity' => 6, 'description' => 'Ruang kerja dosen kepala laboratorium komputasi.'],
        ['number' => 'R-101D', 'name' => 'Ruang Layanan Akademik', 'building' => 'D', 'floor' => 1, 'type' => 'Administrasi', 'capacity' => 15, 'description' => 'Loket layanan administrasi akademik dan kemahasiswaan.'],
        ['number' => 'R-201D', 'name' => 'Ruang Pimpinan Akademik', 'building' => 'D', 'floor' => 2, 'type' => 'Administrasi', 'capacity' => 10, 'description' => 'Ruang rapat pimpinan dan tata usaha.'],
        ['number' => 'R-101L', 'name' => 'Studio IoT & Embedded', 'building' => 'LAB', 'floor' => 1, 'type' => 'Laboratorium', 'capacity' => 20, 'description' => 'Studio perangkat keras IoT dan mikrokontroler.'],
        ['number' => 'R-201L', 'name' => 'Lab Data Science', 'building' => 'LAB', 'floor' => 2, 'type' => 'Laboratorium', 'capacity' => 24, 'description' => 'Laboratorium analitik data dan machine learning.'],
        ['number' => 'R-301L', 'name' => 'Ruang Peneliti Senior', 'building' => 'LAB', 'floor' => 3, 'type' => 'Ruang Dosen', 'capacity' => 8, 'description' => 'Ruang dosen peneliti dan inovasi teknologi.'],
    ];

    $names = [
        'Andi Pratama', 'Budi Santoso', 'Citra Lestari', 'Dewi Anggraini',
        'Eko Saputra', 'Fajar Nugroho', 'Gita Permata', 'Hendra Wijaya',
        'Intan Maharani', 'Joko Susilo', 'Kartika Sari', 'Lukman Hakim',
        'Maya Putri', 'Nanda Kurniawan', 'Oki Firmansyah', 'Putri Amelia',
        'Rizky Ramadhan', 'Sari Wulandari', 'Teguh Haryanto', 'Vina Oktaviani',
        'Wahyu Setiawan', 'Yuni Astuti', 'Zaki Maulana', 'Ayu Larasati',
    ];
    $fields = ['Artificial Intelligence', 'Software Engineering', 'Data Science', 'Cyber Security', 'UI/UX Design', 'Cloud Computing'];
    $desks = [];
    foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $row) {
        foreach (range(1, 4) as $col) {
            $desks[] = $row . $col;
        }
    }

    $lecturers = [];
    foreach ($names as $i => $name) {
        $id = $i + 1;
        $field = $fields[$i % count($fields)];
        $email = $i === 0 ? 'dosen@asia.ac.id' : strtolower(str_replace(' ', '.', $name)) . '@asia.ac.id';
        $lecturers[] = [
            'id' => $id,
            'name' => $name,
            'code' => 'DSN-' . str_pad((string)$id, 3, '0', STR_PAD_LEFT),
            'email' => $email,
            'field' => $field,
            'building' => 'B',
            'floor' => 2,
            'room_number' => 'R-201',
            'desk' => $desks[$i],
            'attendance' => $i % 5 === 0 ? 'Tidak hadir' : ($i % 7 === 0 ? 'Tidak diketahui' : 'Hadir'),
            'busy' => $i % 4 === 0 ? 'Sibuk' : 'Tersedia',
            'updated' => '08:00',
            'schedule' => [
                ['day' => 'Senin', 'time' => '08:00–10:30', 'course' => 'Pemrograman Web'],
                ['day' => 'Rabu', 'time' => '13:00–15:30', 'course' => 'Praktikum ' . $field],
            ],
        ];
    }

    // Tambahan dosen simulasi di gedung lain agar filter Gedung A/C/D/LAB dan Lantai 1/3 dapat diuji langsung
    $extra = [
        [
            'id' => 25,
            'name' => 'Bagus Wicaksono',
            'code' => 'DSN-025',
            'email' => 'bagus.wicaksono@asia.ac.id',
            'field' => 'Software Engineering',
            'building' => 'A',
            'floor' => 2,
            'room_number' => 'R-201A',
            'desk' => 'M1',
            'attendance' => 'Hadir',
            'busy' => 'Tersedia',
            'updated' => '08:15',
            'schedule' => [['day' => 'Selasa', 'time' => '09:00–11:30', 'course' => 'Arsitektur Perangkat Lunak']],
        ],
        [
            'id' => 26,
            'name' => 'Ratna Kusuma',
            'code' => 'DSN-026',
            'email' => 'ratna.kusuma@asia.ac.id',
            'field' => 'Cyber Security',
            'building' => 'C',
            'floor' => 2,
            'room_number' => 'R-201C',
            'desk' => 'M1',
            'attendance' => 'Hadir',
            'busy' => 'Sibuk',
            'updated' => '08:30',
            'schedule' => [['day' => 'Kamis', 'time' => '10:00–12:30', 'course' => 'Keamanan Jaringan']],
        ],
        [
            'id' => 27,
            'name' => 'Dimas Prayoga',
            'code' => 'DSN-027',
            'email' => 'dimas.prayoga@asia.ac.id',
            'field' => 'Cloud Computing',
            'building' => 'D',
            'floor' => 1,
            'room_number' => 'R-101D',
            'desk' => 'M1',
            'attendance' => 'Hadir',
            'busy' => 'Tersedia',
            'updated' => '09:00',
            'schedule' => [['day' => 'Jumat', 'time' => '08:00–10:30', 'course' => 'Komputasi Awan']],
        ],
        [
            'id' => 28,
            'name' => 'Laila Rahmawati',
            'code' => 'DSN-028',
            'email' => 'laila.rahmawati@asia.ac.id',
            'field' => 'Data Science',
            'building' => 'LAB',
            'floor' => 3,
            'room_number' => 'R-301L',
            'desk' => 'M1',
            'attendance' => 'Hadir',
            'busy' => 'Tersedia',
            'updated' => '09:10',
            'schedule' => [['day' => 'Selasa', 'time' => '13:00–15:30', 'course' => 'Deep Learning Terapan']],
        ],
    ];
    foreach ($extra as $e) {
        $lecturers[] = $e;
    }

    $users = [
        'mahasiswa@asia.ac.id' => [
            'password' => 'mahasiswa123',
            'role' => 'student',
            'name' => 'Nadia Putri',
            'student_code' => '23110042',
            'study_program' => 'Teknik Informatika',
        ],
        'dosen@asia.ac.id' => [
            'password' => 'dosen123',
            'role' => 'lecturer',
            'name' => 'Andi Pratama',
            'lecturer_id' => 1,
        ],
        'admin@asia.ac.id' => [
            'password' => 'admin123',
            'role' => 'admin',
            'name' => 'Administrator',
        ],
    ];

    $qrLocations = [
        ['code' => 'QR-GD-A1', 'building' => 'A', 'floor' => 1, 'area' => 'entrance', 'label' => 'Pintu Utama Gedung A (Lantai 1)'],
        ['code' => 'QR-GD-B1', 'building' => 'B', 'floor' => 1, 'area' => 'entrance', 'label' => 'Lobby Gedung B (Lantai 1)'],
        ['code' => 'QR-GD-B2', 'building' => 'B', 'floor' => 2, 'area' => 'stair', 'label' => 'Tangga Utama Gedung B Lantai 2'],
        ['code' => 'QR-R201', 'building' => 'B', 'floor' => 2, 'area' => 'corridor', 'label' => 'Pintu Masuk Ruang Dosen Utama (R-201)'],
        ['code' => 'QR-GD-C1', 'building' => 'C', 'floor' => 1, 'area' => 'entrance', 'label' => 'Pintu Utama Gedung C (Laboratorium)'],
        ['code' => 'QR-GD-D1', 'building' => 'D', 'floor' => 1, 'area' => 'entrance', 'label' => 'Pintu Utama Gedung D (Administrasi)'],
        ['code' => 'QR-GD-LAB1', 'building' => 'LAB', 'floor' => 1, 'area' => 'entrance', 'label' => 'Pintu Utama Gedung Laboratorium'],
    ];

    $searchHistory = [
        [
            'id' => 1,
            'user_email' => 'mahasiswa@asia.ac.id',
            'lecturer_id' => 10,
            'lecturer_name' => 'Joko Susilo',
            'desk' => 'C2',
            'room_number' => 'R-201',
            'building_name' => 'Gedung B',
            'query' => 'C2',
            'action' => 'Navigasi ke meja C2',
            'timestamp' => date('Y-m-d H:i', strtotime('-15 minutes')),
        ],
        [
            'id' => 2,
            'user_email' => 'mahasiswa@asia.ac.id',
            'lecturer_id' => 1,
            'lecturer_name' => 'Andi Pratama',
            'desk' => 'A1',
            'room_number' => 'R-201',
            'building_name' => 'Gedung B',
            'query' => 'Andi',
            'action' => 'Melihat profil dosen',
            'timestamp' => date('Y-m-d H:i', strtotime('-1 day')),
        ],
    ];

    $activityLogs = [
        [
            'id' => 1,
            'user_email' => 'system',
            'role' => 'admin',
            'action' => 'Inisialisasi Data',
            'detail' => 'Data simulasi Smart Lecturer Finder siap digunakan.',
            'timestamp' => date('Y-m-d H:i'),
        ],
    ];

    return [
        'buildings' => $buildings,
        'floors' => $floors,
        'rooms' => $rooms,
        'lecturers' => $lecturers,
        'users' => $users,
        'qr_locations' => $qrLocations,
        'search_history' => $searchHistory,
        'activity_logs' => $activityLogs,
    ];
}

function load_store(): array {
    $path = store_file_path();
    $dir = dirname($path);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    if (!file_exists($path)) {
        $seed = default_store_seed();
        save_store($seed);
        return $seed;
    }
    $raw = file_get_contents($path);
    $data = is_string($raw) ? json_decode($raw, true) : null;
    if (!is_array($data) || empty($data['buildings']) || empty($data['lecturers'])) {
        $seed = default_store_seed();
        save_store($seed);
        return $seed;
    }
    return $data;
}

function save_store(array $data): void {
    $path = store_file_path();
    $dir = dirname($path);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

function building_map(): array {
    $map = [];
    foreach (load_store()['buildings'] as $b) {
        $map[$b['code']] = $b;
    }
    return $map;
}

function hydrate_lecturer(array $l, array $bMap, array $rMap): array {
    $bCode = $l['building'] ?? 'B';
    $roomNo = $l['room_number'] ?? 'R-201';
    $b = $bMap[$bCode] ?? ['name' => 'Gedung ' . $bCode];
    $r = $rMap[$roomNo] ?? ['name' => 'Ruang ' . $roomNo];
    $l['building'] = $bCode;
    $l['building_name'] = $b['name'];
    $l['floor'] = (int)($l['floor'] ?? 2);
    $l['room_number'] = $roomNo;
    $l['room'] = $r['name'] . ' (' . $roomNo . ')';
    $l['updated'] = $l['updated'] ?? date('H:i');
    $l['schedule'] = $l['schedule'] ?? [];
    return $l;
}

function demo_buildings(): array {
    $store = load_store();
    $rooms = $store['rooms'];
    return array_map(function (array $b) use ($rooms): array {
        $roomCount = count(array_filter($rooms, fn($r) => $r['building'] === $b['code']));
        $b['rooms'] = $roomCount;
        return $b;
    }, $store['buildings']);
}

function building_by_code(string $code): ?array {
    foreach (demo_buildings() as $b) {
        if (strcasecmp($b['code'], $code) === 0) {
            return $b;
        }
    }
    return null;
}

function demo_floors(?string $buildingCode = null): array {
    $floors = load_store()['floors'];
    if ($buildingCode !== null && $buildingCode !== '') {
        return array_values(array_filter($floors, fn($f) => strcasecmp($f['building'], $buildingCode) === 0));
    }
    return $floors;
}

function demo_rooms(): array {
    $store = load_store();
    $bMap = building_map();
    return array_map(function (array $r) use ($bMap): array {
        $bCode = $r['building'] ?? 'B';
        $r['building_name'] = $bMap[$bCode]['name'] ?? ('Gedung ' . $bCode);
        return $r;
    }, $store['rooms']);
}

function room_by_number(string $number): ?array {
    foreach (demo_rooms() as $r) {
        if (strcasecmp($r['number'], $number) === 0) {
            return $r;
        }
    }
    return null;
}

function demo_lecturers(): array {
    $store = load_store();
    $bMap = [];
    foreach ($store['buildings'] as $b) {
        $bMap[$b['code']] = $b;
    }
    $rMap = [];
    foreach ($store['rooms'] as $r) {
        $rMap[$r['number']] = $r;
    }
    return array_map(fn(array $l) => hydrate_lecturer($l, $bMap, $rMap), $store['lecturers']);
}

function lecturer_by_desk(string $desk, ?string $roomNumber = null): ?array {
    foreach (demo_lecturers() as $l) {
        if (strcasecmp($l['desk'], $desk) === 0 && ($roomNumber === null || strcasecmp($l['room_number'], $roomNumber) === 0)) {
            return $l;
        }
    }
    return null;
}

function lecturer_by_id(int $id): ?array {
    foreach (demo_lecturers() as $l) {
        if ((int)$l['id'] === $id) {
            return $l;
        }
    }
    return null;
}

function lecturer_by_email(string $email): ?array {
    foreach (demo_lecturers() as $l) {
        if (strcasecmp($l['email'], $email) === 0) {
            return $l;
        }
    }
    return null;
}

function demo_users(): array {
    return load_store()['users'];
}

function qr_locations(): array {
    return load_store()['qr_locations'] ?? [];
}

function qr_by_code(string $code): ?array {
    foreach (qr_locations() as $q) {
        if (strcasecmp($q['code'], $code) === 0) {
            return $q;
        }
    }
    return null;
}

function record_search_history(string $userEmail, ?array $lecturer, string $query, string $action): void {
    $store = load_store();
    $history = $store['search_history'] ?? [];
    $nextId = $history ? max(array_column($history, 'id')) + 1 : 1;
    array_unshift($history, [
        'id' => $nextId,
        'user_email' => $userEmail,
        'lecturer_id' => $lecturer['id'] ?? null,
        'lecturer_name' => $lecturer['name'] ?? ($query !== '' ? $query : 'Pencarian'),
        'desk' => $lecturer['desk'] ?? '-',
        'room_number' => $lecturer['room_number'] ?? '-',
        'building_name' => $lecturer['building_name'] ?? '-',
        'query' => $query,
        'action' => $action,
        'timestamp' => date('Y-m-d H:i'),
    ]);
    $store['search_history'] = array_slice($history, 0, 50);
    save_store($store);
}

function user_search_history(string $userEmail): array {
    $all = load_store()['search_history'] ?? [];
    return array_values(array_filter($all, fn($h) => ($h['user_email'] ?? '') === $userEmail));
}

function log_activity(string $userEmail, string $role, string $action, string $detail): void {
    $store = load_store();
    $logs = $store['activity_logs'] ?? [];
    $nextId = $logs ? max(array_column($logs, 'id')) + 1 : 1;
    array_unshift($logs, [
        'id' => $nextId,
        'user_email' => $userEmail,
        'role' => $role,
        'action' => $action,
        'detail' => $detail,
        'timestamp' => date('Y-m-d H:i'),
    ]);
    $store['activity_logs'] = array_slice($logs, 0, 100);
    save_store($store);
}

function activity_logs(): array {
    return load_store()['activity_logs'] ?? [];
}

function status_badge_class(string $attendance): string {
    return strtolower(str_replace(' ', '-', trim($attendance)));
}
