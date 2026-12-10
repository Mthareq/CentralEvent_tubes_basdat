<?php

include "../config/config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function getAllDivisi() {
    global $conn;

    $query = "SELECT id_divisi, nama_divisi 
            FROM divisi 
            ORDER BY nama_divisi ASC";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = $row;
    }

    return $data;
}

function getAllUsers() {
    global $conn;

    $query = "SELECT id_user, nama 
            FROM user 
            WHERE status_akun = 'aktif' 
            ORDER BY nama ASC";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = $row;
    }

    return $data;
}

function buatInisial($nama) {
    $kata = explode(" ", trim($nama));
    $inisial = "";

    foreach ($kata as $k) {
        if ($k !== "") {
            $inisial .= strtoupper($k[0]);
        }
    }

    return substr($inisial, 0, 2);
}

function getAdminJobdesk($divisi = 'Semua Divisi', $status = 'Semua Status', $prioritas = 'Semua Prioritas') {
    global $conn;

    $query = "SELECT j.id_jobdesk,
                    j.judul_jobdesk,
                    j.deskripsi,
                    d.nama_divisi,
                    j.prioritas,
                    j.deadline,
                    sj.nama_status
            FROM jobdesk j
            LEFT JOIN divisi d ON j.id_divisi = d.id_divisi
            LEFT JOIN status_jobdesk sj ON j.id_status = sj.id_status
            WHERE (d.nama_divisi = '$divisi' OR '$divisi' = 'Semua Divisi')
                AND (sj.nama_status = '$status' OR '$status' = 'Semua Status')
                AND (j.prioritas = '$prioritas' OR '$prioritas' = 'Semua Prioritas')
            ORDER BY j.id_jobdesk DESC";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = [
            'id_jobdesk' => $row['id_jobdesk'],
            'title'      => $row['judul_jobdesk'],
            'desc'       => $row['deskripsi'] ?? '',
            'divisi'     => $row['nama_divisi'],
            'priority'   => ucfirst($row['prioritas']),
            'deadline'   => date('d M Y, H:i', strtotime($row['deadline'])) . ' WIB',
            'status'     => $row['nama_status']
        ];
    }

    return $data;
}

function getDetailJobdesk($idJobdesk) {
    global $conn;

    $queryJob = "SELECT j.id_jobdesk, j.judul_jobdesk, j.prioritas, j.deadline, d.nama_divisi
                FROM jobdesk j
                LEFT JOIN divisi d ON j.id_divisi = d.id_divisi
                WHERE j.id_jobdesk = $idJobdesk LIMIT 1";
    $resJob = mysqli_query($conn, $queryJob);
    $info = mysqli_fetch_assoc($resJob);

    $info['judul']     = $info['judul_jobdesk'];
    $info['prioritas'] = ucfirst($info['prioritas']);

    $queryAnggota = "SELECT p.peran_penugasan, u.nama
                    FROM penugasan p
                    JOIN user u ON p.id_user = u.id_user
                    WHERE p.id_jobdesk = $idJobdesk";
    $resAnggota = mysqli_query($conn, $queryAnggota);
    $assignees = [];

    foreach ($resAnggota as $a) {
        $assignees[] = [
            'nama_lengkap' => $a['nama'],
            'peran'        => ucfirst($a['peran_penugasan'])
        ];
    }

    $queryRiwayat = "SELECT aktivitas, waktu_aktivitas
                    FROM riwayat_aktivitas
                    WHERE id_jobdesk = $idJobdesk
                    ORDER BY id_riwayat DESC";
    $resRiwayat = mysqli_query($conn, $queryRiwayat);
    $riwayat = [];

    foreach ($resRiwayat as $r) {
        $riwayat[] = [
            'aktivitas' => $r['aktivitas'],
            'waktu'     => $r['waktu_aktivitas']
        ];
    }

    return [
        'info'      => $info,
        'assignees' => $assignees,
        'riwayat'   => $riwayat
    ];
}

function getAnggotaTasks($idUser) {
    global $conn;

    $query = "SELECT j.id_jobdesk,
                    j.judul_jobdesk,
                    j.deskripsi,
                    j.prioritas,
                    j.deadline,
                    d.nama_divisi,
                    sj.nama_status,
                    p.peran_penugasan
            FROM penugasan p
            JOIN jobdesk j ON p.id_jobdesk = j.id_jobdesk
            LEFT JOIN divisi d ON j.id_divisi = d.id_divisi
            LEFT JOIN status_jobdesk sj ON j.id_status = sj.id_status
            WHERE p.id_user = $idUser";
    $result = mysqli_query($conn, $query);

    return $result;
}

function getPreviewJobdesk() {
    global $conn;

    $query = "SELECT jobdesk.judul_jobdesk, divisi.nama_divisi, status_jobdesk.nama_status
            FROM jobdesk
            LEFT JOIN divisi ON jobdesk.id_divisi = divisi.id_divisi
            LEFT JOIN status_jobdesk ON jobdesk.id_status = status_jobdesk.id_status
            ORDER BY jobdesk.id_jobdesk DESC";
    $result = mysqli_query($conn, $query);
    $previews = [];

    foreach ($result as $row) {
        $status = $row['nama_status'] ?? 'Belum dimulai';

        if ($status === 'Selesai') {
            $tone = 'success';
        } elseif ($status === 'Sedang dikerjakan') {
            $tone = 'primary';
        } else {
            $tone = 'secondary';
        }

        $previews[] = [
            $row['judul_jobdesk'],
            $row['nama_divisi'] ?? '-',
            $status,
            $tone
        ];
    }

    return $previews;
}

function tambahJobdesk($idDivisi, $judul, $deskripsi, $prioritas, $deadline) {
    global $conn;

    $idPembuat = $_SESSION['user_id'] ?? $_SESSION['id_user'] ?? 1;
    $prioritas = strtolower($prioritas);

    // id_status = 1 ('Belum dimulai')
    $query = "INSERT INTO jobdesk (id_divisi, id_pembuat, id_status, judul_jobdesk, deskripsi, prioritas, deadline, tanggal_dibuat)
            VALUES ($idDivisi, $idPembuat, 1, '$judul', '$deskripsi', '$prioritas', '$deadline', NOW())";
    return mysqli_query($conn, $query);
}

function editJobdesk($idJobdesk, $idDivisi, $judul, $deskripsi, $prioritas, $deadline, $status) {
    global $conn;

    $prioritas = strtolower($prioritas);

    // Cari id_status dari tabel status_jobdesk
    $queryStatus = "SELECT id_status
                    FROM status_jobdesk
                    WHERE nama_status = '$status' LIMIT 1";
    $resSt = mysqli_query($conn, $queryStatus);
    $rowSt = mysqli_fetch_assoc($resSt);
    $idStatus = $rowSt['id_status'] ?? 1;

    $query = "UPDATE jobdesk
            SET id_divisi = $idDivisi,
                id_status = $idStatus,
                judul_jobdesk = '$judul',
                deskripsi = '$deskripsi',
                prioritas = '$prioritas',
                deadline = '$deadline'
            WHERE id_jobdesk = $idJobdesk";
    return mysqli_query($conn, $query);
}

function hapusJobdesk($idJobdesk) {
    global $conn;

    // Hapus data relasi terlebih dahulu karena ada Foreign Key Constraint
    $query1 = "DELETE FROM penugasan
            WHERE id_jobdesk = $idJobdesk";
    mysqli_query($conn, $query1);

    $query2 = "DELETE FROM riwayat_aktivitas
            WHERE id_jobdesk = $idJobdesk";
    mysqli_query($conn, $query2);

    $query = "DELETE FROM jobdesk
            WHERE id_jobdesk = $idJobdesk";
    return mysqli_query($conn, $query);
}

function tugaskanAnggota($idJobdesk, $idUserTarget, $peran) {
    global $conn;

    $idAdmin = $_SESSION['user_id'] ?? $_SESSION['id_user'] ?? 1;
    $peranDb = strtolower($peran); // 'koordinator' atau 'pelaksana'

    if ($idJobdesk <= 0 || $idUserTarget <= 0) {
        return false;
    }

    $queryCek = "SELECT id_penugasan
                FROM penugasan
                WHERE id_jobdesk = $idJobdesk AND id_user = $idUserTarget";
    $cek = mysqli_query($conn, $queryCek);

    if (mysqli_num_rows($cek) > 0) {
        $querySimpan = "UPDATE penugasan
                        SET peran_penugasan = '$peranDb', tanggal_penugasan = NOW()
                        WHERE id_jobdesk = $idJobdesk AND id_user = $idUserTarget";
    } else {
        $querySimpan = "INSERT INTO penugasan (id_jobdesk, id_user, peran_penugasan, tanggal_penugasan)
                        VALUES ($idJobdesk, $idUserTarget, '$peranDb', NOW())";
    }

    $simpan = mysqli_query($conn, $querySimpan);

    if ($simpan) {
        $queryUser = "SELECT nama FROM user WHERE id_user = $idUserTarget";
        $resUser = mysqli_query($conn, $queryUser);
        $u = mysqli_fetch_assoc($resUser);
        $namaTarget = $u['nama'] ?? 'Anggota';
        $aktivitas = "Menugaskan $namaTarget sebagai $peran";

        $queryRiwayat = "INSERT INTO riwayat_aktivitas (id_user, id_jobdesk, aktivitas, nilai_baru, waktu_aktivitas)
                        VALUES ($idAdmin, $idJobdesk, '$aktivitas', '$peranDb', NOW())";
        mysqli_query($conn, $queryRiwayat);
    }

    return $simpan;
}

function updateProgresAnggota($idJobdesk, $statusBaru) {
    global $conn;

    $idUser = $_SESSION['user_id'] ?? $_SESSION['id_user'] ?? 1;

    $queryLama = "SELECT status_jobdesk.nama_status
                FROM jobdesk
                JOIN status_jobdesk ON jobdesk.id_status = status_jobdesk.id_status
                WHERE jobdesk.id_jobdesk = $idJobdesk";
    $resLama = mysqli_query($conn, $queryLama);
    $rowLama = mysqli_fetch_assoc($resLama);
    $statusLama = $rowLama['nama_status'] ?? '';

    // Cari id_status baru
    $queryStatus = "SELECT id_status
                    FROM status_jobdesk
                    WHERE nama_status = '$statusBaru' LIMIT 1";
    $resSt = mysqli_query($conn, $queryStatus);
    $rowSt = mysqli_fetch_assoc($resSt);
    $idStatus = $rowSt['id_status'] ?? 1;

    $query = "UPDATE jobdesk
            SET id_status = $idStatus
            WHERE id_jobdesk = $idJobdesk";
    $update = mysqli_query($conn, $query);

    if ($update) {
        $queryUser = "SELECT nama FROM user WHERE id_user = $idUser";
        $resUser = mysqli_query($conn, $queryUser);
        $u = mysqli_fetch_assoc($resUser);
        $namaUser = $u['nama'] ?? 'Anggota';
        $aktivitas = "$namaUser mengubah status → $statusBaru";

        $queryRiwayat = "INSERT INTO riwayat_aktivitas (id_user, id_jobdesk, aktivitas, nilai_lama, nilai_baru, waktu_aktivitas)
                        VALUES ($idUser, $idJobdesk, '$aktivitas', '$statusLama', '$statusBaru', NOW())";
        mysqli_query($conn, $queryRiwayat);
    }

    return $update;
}
?>