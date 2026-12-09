<?php

include "../config/config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function getRole() {
    $role = $_SESSION['role'] ?? 'admin';

    if (!in_array($role, ['admin', 'ketua', 'anggota'], true)) {
        $role = 'admin';
    }

    return $role;
}

function getTeamInitials($idJobdesk) {
    global $conn;

    $query = "SELECT user.nama
            FROM penugasan
            JOIN user ON penugasan.id_user = user.id_user
            WHERE penugasan.id_jobdesk = $idJobdesk";
    $result = mysqli_query($conn, $query);
    $initials = [];

    foreach ($result as $row) {
        $initials[] = strtoupper(substr((string) $row['nama'], 0, 1));
    }

    return $initials;
}

// Data kartu ringkasan untuk admin.
function showAdminKpis() {
    global $conn;

    $query = "SELECT 
                (SELECT COUNT(*) FROM divisi) AS divisi,
                (SELECT COUNT(*) FROM user WHERE status_akun = 'aktif') AS panitia,
                (SELECT COUNT(*) FROM jobdesk) AS totalJobdesk,
                (SELECT COUNT(*) FROM jobdesk WHERE id_status = 4) AS selesai,
                (SELECT COUNT(*) FROM permintaan_barang WHERE id_status_permintaan = 1) AS menunggu";
    $row = mysqli_fetch_assoc(mysqli_query($conn, $query));

    $persen = $row['totalJobdesk'] == 0 ? 0 : (int) round($row['selesai'] / $row['totalJobdesk'] * 100);

    return [
        ['label' => 'Total Divisi', 'value' => (int) $row['divisi'], 'note' => 'Divisi terdaftar', 'noteTone' => 'muted', 'tone' => 'primary', 'icon' => 'layers', 'progress' => null],
        ['label' => 'Total Panitia Aktif', 'value' => (int) $row['panitia'], 'note' => 'Akun aktif', 'noteTone' => 'success', 'tone' => 'secondary', 'icon' => 'users', 'progress' => null],
        ['label' => 'Jobdesk Selesai', 'value' => $persen . '%', 'note' => $row['selesai'] . ' dari ' . $row['totalJobdesk'] . ' tugas', 'noteTone' => 'muted', 'tone' => 'primary', 'icon' => 'check', 'progress' => $persen],
        ['label' => 'Permintaan Barang Menunggu', 'value' => (int) $row['menunggu'], 'note' => 'Belum diproses', 'noteTone' => 'accent', 'tone' => 'accent', 'icon' => 'box', 'progress' => null]
    ];
}

function showAdminDivisi() {
    global $conn;

    $query = "SELECT d.nama_divisi,
                    u.nama AS koordinator,
                    COUNT(j.id_jobdesk) AS totalTugas,
                    SUM(j.id_status = 4) AS selesai
            FROM divisi d
            LEFT JOIN anggota_divisi ad ON d.id_divisi = ad.id_divisi AND ad.jabatan = 'koordinator'
            LEFT JOIN user u ON ad.id_user = u.id_user
            LEFT JOIN jobdesk j ON d.id_divisi = j.id_divisi
            GROUP BY d.id_divisi, d.nama_divisi, u.nama
            ORDER BY d.id_divisi";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $total = (int) $row['totalTugas'];
        $selesai = (int) $row['selesai'];

        if ($total === 0) {
            $status = 'Belum ada tugas';
            $tone = 'muted';
        } elseif ($selesai === $total) {
            $status = 'Semua selesai';
            $tone = 'success';
        } else {
            $status = $selesai . '/' . $total . ' selesai';
            $tone = 'primary';
        }

        $data[] = [
            'divisi' => $row['nama_divisi'],
            'koordinator' => $row['koordinator'] ?? '-',
            'totalTugas' => $total,
            'status' => $status,
            'tone' => $tone
        ];
    }

    return $data;
}

function showAdminActivities() {
    global $conn;

    $query = "SELECT r.aktivitas,
                    r.waktu_aktivitas,
                    u.nama AS nama_user,
                    r.id_jobdesk,
                    r.id_permintaan
            FROM riwayat_aktivitas r
            LEFT JOIN user u ON r.id_user = u.id_user
            ORDER BY r.waktu_aktivitas DESC
            LIMIT 5";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $tag = 'User';
        $tone = 'secondary';

        if ($row['id_jobdesk'] !== null) {
            $tag = 'Jobdesk';
            $tone = 'primary';
        } elseif ($row['id_permintaan'] !== null) {
            $tag = 'Permintaan';
            $tone = 'accent';
        }

        $data[] = [
            'user' => $row['nama_user'] ?? '-',
            'time' => date('d/m/Y H:i', strtotime($row['waktu_aktivitas'])),
            'text' => $row['aktivitas'],
            'tag' => $tag,
            'tone' => $tone
        ];
    }

    return $data;
}

function idDivisiSaya() {
    global $conn;

    $idUser = $_SESSION['user_id'] ?? 0;
    $result = mysqli_query($conn, "SELECT id_divisi 
            FROM anggota_divisi 
            WHERE id_user = $idUser AND jabatan = 'koordinator' LIMIT 1");
    $row = mysqli_fetch_assoc($result);

    return $row['id_divisi'] ?? 2;
}

function showKetuaSummary() {
    global $conn;

    $idDivisi = idDivisiSaya();
    $result = mysqli_query($conn, "SELECT nama_divisi 
                    FROM divisi 
                    WHERE id_divisi = $idDivisi LIMIT 1");
    $row = mysqli_fetch_assoc($result);
    $nama = $row['nama_divisi'] ?? 'Divisi';

    return [
        'title' => 'Ringkasan Operasional ' . $nama,
        'desc' => 'Kelola distribusi tugas anggota, pantau tenggat waktu perlengkapan, dan tinjau pengajuan barang ' . $nama . '.'
    ];
}

function showKetuaKpis() {
    global $conn;

    $idDivisi = idDivisiSaya();

    $result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM jobdesk
         WHERE id_divisi = $idDivisi"
    );
    $jobdesk = mysqli_fetch_assoc($result);

    $result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
        FROM jobdesk
        WHERE id_divisi = $idDivisi
        AND NOT EXISTS (
            SELECT 1
            FROM penugasan
            WHERE penugasan.id_jobdesk = jobdesk.id_jobdesk
           )"
    );
    $belum = mysqli_fetch_assoc($result);

    $result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM permintaan_barang
         WHERE id_divisi = $idDivisi"
    );
    $permintaan = mysqli_fetch_assoc($result);

    return [
        ['label' => 'Jobdesk Divisi', 'value' => (int) $jobdesk['total'], 'note' => 'Tugas terdaftar', 'tone' => 'secondary', 'icon' => 'check'],
        ['label' => 'Belum Ditugaskan', 'value' => (int) $belum['total'], 'note' => 'Tanpa pelaksana', 'tone' => 'accent', 'icon' => 'user-plus'],
        ['label' => 'Permintaan Barang Divisi', 'value' => (int) $permintaan['total'], 'note' => 'Pengajuan masuk', 'tone' => 'secondary', 'icon' => 'box']
    ];
}

function showKetuaJobdesk() {
    global $conn;

    $idDivisi = idDivisiSaya();

    $query = "SELECT j.id_jobdesk,
                    j.judul_jobdesk,
                    j.prioritas,
                    j.deadline,
                    s.nama_status
            FROM jobdesk j
            LEFT JOIN status_jobdesk s ON j.id_status = s.id_status
            WHERE j.id_divisi = $idDivisi
            ORDER BY j.id_jobdesk";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = [
            'title' => $row['judul_jobdesk'],
            'priority' => ucfirst($row['prioritas']),
            'team' => getTeamInitials($row['id_jobdesk']),
            'deadline' => date('d/m/Y', strtotime($row['deadline'])),
            'status' => $row['nama_status'] ?? '-'
        ];
    }

    return $data;
}

function showKetuaPengajuan() {
    global $conn;

    $idDivisi = idDivisiSaya();

    $query = "SELECT pb.id_permintaan,
                    u.nama AS pembuat,
                    sp.nama_status
            FROM permintaan_barang pb
            LEFT JOIN user u ON pb.id_pembuat = u.id_user
            LEFT JOIN status_permintaan sp ON pb.id_status_permintaan = sp.id_status_permintaan
            WHERE pb.id_divisi = $idDivisi
            ORDER BY pb.id_permintaan DESC
            LIMIT 5";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $status = $row['nama_status'] ?? '-';
        $tone = 'secondary';

        if ($status === 'Menunggu') {
            $tone = 'accent';
        } elseif ($status === 'Terpenuhi') {
            $tone = 'success';
        } elseif ($status === 'Ditolak') {
            $tone = 'danger';
        }

        $data[] = [
            'title' => 'Permintaan ' . str_pad((string) $row['id_permintaan'], 3, '0', STR_PAD_LEFT),
            'by' => $row['pembuat'] ?? '-',
            'status' => $status,
            'tone' => $tone
        ];
    }

    return $data;
}

function showKetuaPantauan() {
    global $conn;

    $query = "SELECT d.nama_divisi,
                    u.nama AS koordinator,
                    COUNT(j.id_jobdesk) AS total,
                    SUM(j.id_status = 4) AS selesai
            FROM divisi d
            LEFT JOIN anggota_divisi ad ON d.id_divisi = ad.id_divisi AND ad.jabatan = 'koordinator'
            LEFT JOIN user u ON ad.id_user = u.id_user
            LEFT JOIN jobdesk j ON d.id_divisi = j.id_divisi
            GROUP BY d.id_divisi, d.nama_divisi, u.nama
            ORDER BY d.id_divisi";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $total = (int) $row['total'];
        $selesai = (int) $row['selesai'];
        $persen = $total === 0 ? 0 : (int) round($selesai / $total * 100);

        $data[] = [
            'divisi' => $row['nama_divisi'],
            'koordinator' => $row['koordinator'] ?? '-',
            'progress' => $persen . '% selesai',
            'tone' => $persen === 100 ? 'success' : 'primary'
        ];
    }

    return $data;
}

function showAnggotaKpis() {
    global $conn;

    $idUser = $_SESSION['user_id'] ?? 0;

    $result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM penugasan
         JOIN jobdesk ON penugasan.id_jobdesk = jobdesk.id_jobdesk
         WHERE penugasan.id_user = $idUser
           AND jobdesk.id_status <> 4"
    );
    $aktif = mysqli_fetch_assoc($result);

    $result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM penugasan
         JOIN jobdesk ON penugasan.id_jobdesk = jobdesk.id_jobdesk
         WHERE penugasan.id_user = $idUser
           AND jobdesk.id_status <> 4
           AND jobdesk.deadline BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 3 DAY)"
    );
    $deadline = mysqli_fetch_assoc($result);

    $result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM permintaan_barang
         WHERE id_pembuat = $idUser"
    );
    $pengajuan = mysqli_fetch_assoc($result);

    return [
        ['label' => 'Tugas Saya Aktif', 'value' => (int) $aktif['total'], 'note' => 'Sedang berjalan', 'tone' => 'secondary', 'icon' => 'check', 'highlight' => false],
        ['label' => 'Mendekati Deadline', 'value' => (int) $deadline['total'], 'note' => '3 hari ke depan', 'tone' => 'accent', 'icon' => 'clock', 'highlight' => true],
        ['label' => 'Pengajuan Barang Saya', 'value' => (int) $pengajuan['total'], 'note' => 'Permintaan dibuat', 'tone' => 'secondary', 'icon' => 'box', 'highlight' => false]
    ];
}

function showAnggotaTasks() {
    global $conn;

    $idUser = $_SESSION['user_id'] ?? 0;

    $query = "SELECT j.judul_jobdesk,
                    j.deskripsi,
                    j.prioritas,
                    j.deadline,
                    d.nama_divisi,
                    p.peran_penugasan,
                    s.nama_status
            FROM penugasan p
            LEFT JOIN jobdesk j ON p.id_jobdesk = j.id_jobdesk
            LEFT JOIN divisi d ON j.id_divisi = d.id_divisi
            LEFT JOIN status_jobdesk s ON j.id_status = s.id_status
            WHERE p.id_user = $idUser AND j.id_status <> 4
            ORDER BY j.deadline";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = [
            'divisi' => $row['nama_divisi'] ?? '-',
            'peran' => ucfirst($row['peran_penugasan']),
            'priority' => ucfirst($row['prioritas']),
            'title' => $row['judul_jobdesk'],
            'desc' => $row['deskripsi'] ?? '-',
            'deadline' => date('d/m/Y', strtotime($row['deadline'])),
            'status' => $row['nama_status'] ?? '-'
        ];
    }

    return $data;
}

function showAnggotaAllRows() {
    global $conn;

    $query = "SELECT j.id_jobdesk,
                    j.judul_jobdesk,
                    d.nama_divisi,
                    s.nama_status
            FROM jobdesk j
            LEFT JOIN divisi d ON j.id_divisi = d.id_divisi
            LEFT JOIN status_jobdesk s ON j.id_status = s.id_status
            ORDER BY j.id_jobdesk";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = [
            'title' => $row['judul_jobdesk'],
            'divisi' => $row['nama_divisi'] ?? '-',
            'team' => getTeamInitials($row['id_jobdesk']),
            'status' => $row['nama_status'] ?? '-'
        ];
    }

    return $data;
}

?>