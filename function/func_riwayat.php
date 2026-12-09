<?php

include "../config/config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function showData() {
    global $conn;

    $halaman = (int) ($_GET['halaman'] ?? 1);
    if ($halaman < 1) {
        $halaman = 1;
    }
    $perHalaman = 10;
    $mulai = ($halaman - 1) * $perHalaman;

    $query = "SELECT r.waktu_aktivitas,
                    r.aktivitas,
                    r.nilai_lama,
                    r.nilai_baru,
                    u.nama AS nama_user,
                    COALESCE(d.nama_divisi, dp.nama_divisi) AS nama_divisi,
                    j.judul_jobdesk,
                    p.id_permintaan
            FROM riwayat_aktivitas r
            LEFT JOIN user u ON r.id_user = u.id_user
            LEFT JOIN jobdesk j ON r.id_jobdesk = j.id_jobdesk
            LEFT JOIN divisi d ON j.id_divisi = d.id_divisi
            LEFT JOIN permintaan_barang p ON r.id_permintaan = p.id_permintaan
            LEFT JOIN divisi dp ON p.id_divisi = dp.id_divisi
            ORDER BY r.waktu_aktivitas DESC
            LIMIT $mulai, $perHalaman";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $referensi = 'Riwayat';
        $referensiTone = 'primary';

        if ($row['judul_jobdesk'] !== null) {
            $referensi = 'Jobdesk • ' . $row['judul_jobdesk'];
            $referensiTone = 'accent';
        } elseif ($row['id_permintaan'] !== null) {
            $referensi = 'Permintaan • ' . str_pad((string) $row['id_permintaan'], 3, '0', STR_PAD_LEFT);
            $referensiTone = 'primary';
        }

        $data[] = [
            'waktu' => date('d/m/Y H:i', strtotime($row['waktu_aktivitas'])),
            'inisial' => strtoupper(substr((string) $row['nama_user'], 0, 1)),
            'nama' => $row['nama_user'] ?? '-',
            'divisi' => $row['nama_divisi'] ?? '-',
            'aktivitas' => $row['aktivitas'],
            'referensi' => $referensi,
            'referensiTone' => $referensiTone,
            'dari' => $row['nilai_lama'] ?? '-',
            'ke' => $row['nilai_baru'] ?? '-'
        ];
    }

    return $data;
}

function showRingkasan() {
    global $conn;

    $query = "SELECT 
                    COUNT(*) AS semua,
                    SUM(id_jobdesk IS NOT NULL) AS jobdesk,
                    SUM(id_permintaan IS NOT NULL) AS permintaan
            FROM riwayat_aktivitas";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    return [
        'semua' => (int) $row['semua'],
        'jobdesk' => (int) $row['jobdesk'],
        'permintaan' => (int) $row['permintaan']
    ];
}

function showPaginasi() {
    global $conn;

    $halaman = (int) ($_GET['halaman'] ?? 1);
    if ($halaman < 1) {
        $halaman = 1;
    }
    $perHalaman = 10;

    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM riwayat_aktivitas");
    $row = mysqli_fetch_assoc($result);
    $total = (int) $row['total'];
    $totalHalaman = max(1, ceil($total / $perHalaman));

    if ($halaman > $totalHalaman) {
        $halaman = $totalHalaman;
    }

    $dari = $total === 0 ? 0 : ($halaman - 1) * $perHalaman + 1;
    $sampai = min($halaman * $perHalaman, $total);

    return [
        'dari' => $dari,
        'sampai' => $sampai,
        'total' => $total,
        'halamanAktif' => $halaman,
        'totalHalaman' => $totalHalaman
    ];
}

?>