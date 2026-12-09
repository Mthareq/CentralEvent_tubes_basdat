<?php

$pageTitle = 'Jobdesk';

$adminRows    = [];
$ketuaRows    = [];
$anggotaTasks = [];
$assignees    = [];
$previews     = [];

require_once __DIR__ . '/../function/func_jobdesk.php';

// =========================================================================
// PROSES TOMBOL AKSI (POST & GET)
// =========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['aksi_tambah'])) {
        tambahJobdesk($_POST['id_divisi'], $_POST['judul'], $_POST['deskripsi'], $_POST['prioritas'], $_POST['deadline']);
        header("Location: jobdesk.php");
        exit;
    }

    if (isset($_POST['aksi_edit'])) {
        editJobdesk($_POST['id_jobdesk'], $_POST['id_divisi'], $_POST['judul'], $_POST['deskripsi'], $_POST['prioritas'], $_POST['deadline'], $_POST['status']);
        header("Location: jobdesk.php?detail=" . (int)$_POST['id_jobdesk']);
        exit;
    }

    if (isset($_POST['aksi_tugaskan'])) {
        tugaskanAnggota($_POST['id_jobdesk'], $_POST['id_user'], $_POST['peran']);
        header("Location: jobdesk.php?detail=" . (int)$_POST['id_jobdesk']);
        exit;
    }

    if (isset($_POST['simpan_progres'])) {
        updateProgresAnggota($_POST['id_jobdesk'], $_POST['status']);
        header("Location: jobdesk.php");
        exit;
    }
}

if (isset($_GET['hapus'])) {
    hapusJobdesk((int)$_GET['hapus']);
    header("Location: jobdesk.php");
    exit;
}

$role = $_SESSION['role'] ?? 'admin';
if (!in_array($role, ['admin', 'ketua', 'anggota'], true)) {
    $role = 'admin';
}

// =========================================================================
// ISI DATA KE VARIABEL ASLI
// =========================================================================
$filterDivisi    = $_GET['divisi'] ?? 'Semua Divisi';
$filterStatus    = $_GET['status'] ?? 'Semua Status';
$filterPrioritas = $_GET['prioritas'] ?? 'Semua Prioritas';

$adminRows    = getAdminJobdesk($filterDivisi, $filterStatus, $filterPrioritas);
$ketuaRows    = $adminRows;
$anggotaTasks = getAnggotaTasks($_SESSION['user_id'] ?? 1);
$previews     = getPreviewJobdesk();

// Data untuk Panel Detail Kanan
$idDetail  = isset($_GET['detail']) ? (int)$_GET['detail'] : ($adminRows[0]['id_jobdesk'] ?? 0);
$detailJob = $idDetail > 0 ? getDetailJobdesk($idDetail) : null;
$assignees = $detailJob['assignees'] ?? [];
$riwayat   = $detailJob['riwayat'] ?? [];

require_once __DIR__ . '/../includes/header.php';
?>

<!-- ==================== SIDEBAR ==================== -->
<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<!-- ==================== MAIN ==================== -->
<main class="relative min-h-screen bg-cream lg:pl-[280px]">

    <section class="overflow-y-auto pt-2">

        <?php if ($role === 'admin' || $role === 'ketua'): ?>
            <!-- ============================================================
                 ADMIN — Manajemen Jobdesk (Admin)
                 ============================================================ -->
            <section class="px-6 pb-10">
                <!-- Filter dan aksi -->
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <form method="GET" action="jobdesk.php" class="flex flex-wrap items-center gap-2">
                        <select name="divisi" onchange="this.form.submit()" class="h-10 rounded-[10px] border border-secondary bg-white px-3 text-sm font-medium text-ink focus:border-primary focus:outline-none focus:ring-[3px] focus:ring-secondary/35">
                            <option value="Semua Divisi">Semua Divisi</option>
                            <?php foreach (getAllDivisi() as $d): ?>
                                <option value="<?= e($d['nama_divisi']) ?>" <?= $filterDivisi === $d['nama_divisi'] ? 'selected' : '' ?>><?= e($d['nama_divisi']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select name="status" onchange="this.form.submit()" class="h-10 rounded-[10px] border border-secondary bg-white px-3 text-sm font-medium text-ink focus:border-primary focus:outline-none focus:ring-[3px] focus:ring-secondary/35">
                            <?php foreach (['Semua Status', 'Belum dimulai', 'Sedang dikerjakan', 'Selesai'] as $opt): ?>
                                <option value="<?= e($opt) ?>" <?= $filterStatus === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select name="prioritas" onchange="this.form.submit()" class="h-10 rounded-[10px] border border-secondary bg-white px-3 text-sm font-medium text-ink focus:border-primary focus:outline-none focus:ring-[3px] focus:ring-secondary/35">
                            <?php foreach (['Semua Prioritas', 'Tinggi', 'Sedang', 'Rendah'] as $opt): ?>
                                <option value="<?= e($opt) ?>" <?= $filterPrioritas === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>

                    <a href="#formTambahJobdesk" class="inline-flex h-10 items-center gap-2 rounded-[10px] bg-accent px-4 text-sm font-bold text-primary shadow-sm transition hover:bg-[#F5BE58]">
                        <?= icon('plus', 'h-4 w-4') ?> Buat Jobdesk Baru
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
                    <!-- Tabel lintas divisi -->
                    <div class="overflow-hidden rounded-2xl bg-white shadow-card">
                        <div class="border-b border-slate-100 px-5 py-4">
                            <h2 class="text-base font-semibold text-ink">Daftar Jobdesk Kepanitiaan</h2>
                            <p class="mt-0.5 text-xs text-muted">Seluruh divisi · <?= count($adminRows) ?> jobdesk ditampilkan</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[860px] text-left text-sm">
                                <thead>
                                    <tr class="border-b border-slate-100 bg-cream/60 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                        <th class="px-5 py-3">Judul Jobdesk</th>
                                        <th class="px-3 py-3">Divisi</th>
                                        <th class="px-3 py-3">Prioritas</th>
                                        <th class="px-3 py-3">Deadline</th>
                                        <th class="px-3 py-3">Status</th>
                                        <th class="px-5 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php foreach ($adminRows as $i => $row): ?>
                                        <?php $isSelected = (($row['id_jobdesk'] ?? 0) == $idDetail); ?>
                                        <tr class="<?= $isSelected ? 'bg-secondary/10' : 'transition hover:bg-cream/50' ?>">
                                            <td class="px-5 py-4">
                                                <a href="?detail=<?= $row['id_jobdesk'] ?? '' ?>" class="font-semibold text-ink hover:text-primary hover:underline">
                                                    <?= e($row['title']) ?>
                                                </a>
                                                <p class="mt-0.5 text-xs text-muted"><?= e($row['desc']) ?></p>
                                            </td>
                                            <td class="px-3 py-4"><?= chip($row['divisi'], 'secondary') ?></td>
                                            <td class="px-3 py-4"><?= priorityChip($row['priority']) ?></td>
                                            <td class="whitespace-nowrap px-3 py-4 text-xs text-muted"><?= e($row['deadline']) ?></td>
                                            <td class="px-3 py-4"><?= statusChip($row['status']) ?></td>
                                            <td class="px-5 py-4">
                                                <div class="flex items-center justify-end gap-1">
                                                    <button type="button"
                                                            data-id="<?= $row['id_jobdesk'] ?? '' ?>"
                                                            data-judul="<?= e($row['title']) ?>"
                                                            data-desc="<?= e($row['desc']) ?>"
                                                            data-priority="<?= e($row['priority']) ?>"
                                                            data-status="<?= e($row['status']) ?>"
                                                            onclick="bukaModalEdit(this)"
                                                            aria-label="Edit jobdesk" title="Edit jobdesk"
                                                            class="rounded-lg p-2 text-primary transition hover:bg-secondary/30">
                                                        <?= icon('edit', 'h-4 w-4') ?>
                                                    </button>
                                                    <a href="?hapus=<?= $row['id_jobdesk'] ?? '' ?>"
                                                       onclick="return confirm('Yakin hapus jobdesk ini?')"
                                                       aria-label="Hapus jobdesk" title="Hapus jobdesk"
                                                       class="rounded-lg p-2 text-red-500 transition hover:bg-red-50">
                                                        <?= icon('trash', 'h-4 w-4') ?>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Panel detail & penugasan -->
                    <aside class="h-fit rounded-2xl bg-white shadow-card">
                        <div class="border-b border-slate-100 px-5 py-4">
                            <h2 class="text-base font-semibold text-ink">Detail &amp; Penugasan Jobdesk</h2>
                        </div>
                        <div class="space-y-5 px-5 py-5">
                            <?php if ($detailJob): ?>
                                <div class="rounded-xl p-4">
                                    <div class="mb-2 flex flex-wrap items-center gap-2">
                                        <?= chip($detailJob['info']['nama_divisi'] ?? '-', 'secondary') ?>
                                        <?= priorityChip($detailJob['info']['prioritas'] ?? 'Tidak diketahui') ?>
                                    </div>
                                    <h3 class="text-base font-semibold text-ink"><?= e($detailJob['info']['judul']) ?></h3>
                                    <p class="mt-1 flex items-center gap-1.5 text-xs text-muted">
                                        <?= icon('clock', 'h-3.5 w-3.5') ?> Deadline: <?= date('d M Y, H:i', strtotime($detailJob['info']['deadline'])) ?> WIB
                                    </p>
                                </div>

                                <div>
                                    <div class="mb-3 flex items-center justify-between">
                                        <h4 class="text-sm font-semibold text-ink">Anggota Ditugaskan</h4>
                                        <button type="button"
                                                data-id="<?= $detailJob['info']['id_jobdesk'] ?>"
                                                data-judul="<?= e($detailJob['info']['judul']) ?>"
                                                onclick="bukaModalTugaskan(this.dataset.id, this.dataset.judul)"
                                                class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline">
                                            <?= icon('plus', 'h-3.5 w-3.5') ?> Tambah Anggota
                                        </button>
                                    </div>
                                    <div class="space-y-2">
                                        <?php foreach ($assignees as $agt): ?>
                                            <div class="flex items-center justify-between rounded-xl border border-slate-100 px-3 py-2.5">
                                                <div class="flex items-center gap-2.5">
                                                    <span class="text-sm font-medium text-ink"><?= e($agt['nama_lengkap']) ?></span>
                                                </div>
                                                <span class="rounded-lg border border-secondary bg-white px-2 py-1 text-xs text-ink"><?= e($agt['peran']) ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <div>
                                    <h4 class="mb-3 text-sm font-semibold text-ink">Audit Trail Jobdesk</h4>
                                    <ol class="space-y-3 border-l-2 border-secondary/60 pl-4">
                                        <?php foreach ($riwayat as $rw): ?>
                                            <li>
                                                <p class="text-xs font-medium text-ink"><?= e($rw['aktivitas']) ?></p>
                                                <p class="mt-0.5 text-[11px] text-muted"><?= date('d M Y, H:i', strtotime($rw['waktu'])) ?> WIB</p>
                                            </li>
                                        <?php endforeach; ?>
                                    </ol>
                                </div>
                            <?php else: ?>
                                <p class="text-xs text-muted">Pilih salah satu jobdesk pada tabel untuk melihat detail.</p>
                            <?php endif; ?>
                        </div>
                    </aside>
                </div>

                <!-- Form Buat Jobdesk Baru (gaya inline seperti permintaanBR.php) -->
                <form id="formTambahJobdesk" method="POST" action="jobdesk.php" class="mt-5 rounded-2xl bg-white p-5 shadow-card">
                    <div class="mb-4 flex flex-wrap items-center gap-3">
                        <h2 class="text-base font-semibold text-ink">Buat Jobdesk Baru</h2>
                        <label class="flex items-center gap-2 text-xs font-semibold text-ink">
                            Divisi
                            <select name="id_divisi" required class="h-9 rounded-[10px] border border-secondary bg-white px-3 text-xs text-ink">
                                <?php foreach (getAllDivisi() as $d): ?>
                                    <option value="<?= $d['id_divisi'] ?>"><?= e($d['nama_divisi']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>

                    <div class="mb-3">
                        <h3 class="text-sm font-semibold text-ink">Detail Jobdesk</h3>
                    </div>
                    <div class="space-y-3">
                        <div class="grid grid-cols-1 gap-3 rounded-xl border border-slate-100 p-3 md:grid-cols-6">
                            <label class="block md:col-span-2">
                                <span class="mb-1 block text-[11px] font-semibold text-muted">Judul Jobdesk</span>
                                <input type="text" name="judul" required placeholder="Judul jobdesk"
                                       class="h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                            </label>
                            <label class="block md:col-span-2">
                                <span class="mb-1 block text-[11px] font-semibold text-muted">Deskripsi</span>
                                <input type="text" name="deskripsi" placeholder="Deskripsi jobdesk"
                                       class="h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                            </label>
                            <label class="block">
                                <span class="mb-1 block text-[11px] font-semibold text-muted">Prioritas</span>
                                <select name="prioritas" class="h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                                    <option value="Tinggi">Tinggi</option>
                                    <option value="Sedang" selected>Sedang</option>
                                    <option value="Rendah">Rendah</option>
                                </select>
                            </label>
                            <label class="block">
                                <span class="mb-1 block text-[11px] font-semibold text-muted">Deadline</span>
                                <input type="datetime-local" name="deadline" required
                                       class="h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                            </label>
                        </div>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <button type="submit" name="aksi_tambah" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-primary px-4 text-xs font-semibold text-white transition hover:bg-[#1A5170]">
                            <?= icon('clipboard', 'h-3.5 w-3.5') ?> Simpan Jobdesk
                        </button>
                    </div>
                </form>
            </section>

        <?php endif; ?>
        <?php if ($role === 'anggota'): ?>

            <!-- ============================================================
                 ANGGOTA — Daftar Jobdesk (Anggota)
                 ============================================================ -->
            <section class="px-6 pb-10">
                <div class="mb-5 flex flex-wrap gap-2" role="tablist" aria-label="Tampilan daftar jobdesk">
                    <button type="button" role="tab" aria-selected="true" data-tab="panelTugasSaya" class="js-tab h-10 rounded-[10px] bg-primary px-4 text-sm font-semibold text-white">Tugas Saya (<?= mysqli_num_rows($anggotaTasks) ?>)</button>
                    <button type="button" role="tab" aria-selected="false" data-tab="panelSemuaJobdesk" class="js-tab h-10 rounded-[10px] border border-secondary bg-white px-4 text-sm font-medium text-muted transition hover:bg-secondary/20">Semua Jobdesk Kepanitiaan — Mode Lihat (<?= count($adminRows) ?>)</button>
                </div>

                <div id="panelTugasSaya">
                    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                        <label class="relative block">
                            <span class="sr-only">Cari tugas</span>
                            <input type="search" id="cariTugasInput" placeholder="Cari tugas..."
                                   class="h-10 w-56 rounded-[10px] border border-secondary bg-white pl-9 pr-3 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-[3px] focus:ring-secondary/35 md:w-72">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><?= icon('search', 'h-4 w-4') ?></span>
                        </label>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach (['Semua', 'Belum dimulai', 'Sedang dikerjakan', 'Tertunda', 'Selesai'] as $i => $filter): ?>
                                <button type="button" data-filter="<?= e($filter) ?>" class="js-chip h-8 rounded-full border px-3 text-xs font-semibold transition <?= $i === 0 ? 'border-primary bg-primary text-white' : 'border-secondary bg-white text-muted hover:bg-secondary/20' ?>"><?= e($filter) ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <?php foreach ($anggotaTasks as $task): ?>
                            <article class="js-task-card rounded-2xl bg-white p-5 shadow-card"
                                     data-status="<?= e($task['nama_status']) ?>"
                                     data-text="<?= e(strtolower($task['judul_jobdesk'] . ' ' . ($task['deskripsi'] ?? ''))) ?>">
                                <div class="mb-3 flex flex-wrap items-center gap-2">
                                    <?= chip($task['nama_divisi'], 'secondary') ?>
                                    <?= chip(ucfirst($task['peran_penugasan']), 'primary') ?>
                                    <?= priorityChip(ucfirst($task['prioritas'])) ?>
                                    <span class="ml-auto flex items-center gap-1 text-[11px] text-muted"><?= icon('clock', 'h-3.5 w-3.5') ?> <?= date('d M Y, H:i', strtotime($task['deadline'])) . ' WIB' ?></span>
                                </div>
                                <h2 class="text-lg font-semibold text-ink"><?= e($task['judul_jobdesk']) ?></h2>
                                <p class="mt-1.5 text-sm leading-relaxed text-muted"><?= e($task['deskripsi'] ?? '') ?></p>
                                <form method="POST" action="jobdesk.php" class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                    <input type="hidden" name="id_jobdesk" value="<?= $task['id_jobdesk'] ?>">
                                    <div class="flex items-center gap-2">
                                        <select name="status" class="h-9 rounded-[10px] border border-secondary bg-white px-2.5 text-xs font-medium text-ink">
                                            <?php foreach (['Belum dimulai', 'Sedang dikerjakan', 'Tertunda', 'Selesai'] as $st): ?>
                                                <option value="<?= e($st) ?>" <?= $task['nama_status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" name="simpan_progres" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-accent px-3 text-xs font-bold text-primary transition hover:bg-[#F5BE58]">
                                            <?= icon('save', 'h-3.5 w-3.5') ?> Simpan Progres
                                        </button>
                                    </div>
                                    <a href="riwayat.php?id=<?= $task['id_jobdesk'] ?>" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline">
                                        <?= icon('history', 'h-3.5 w-3.5') ?> Lihat Riwayat
                                    </a>
                                </form>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Tab Semua Jobdesk (Mode Baca) -->
                <div id="panelSemuaJobdesk" class="hidden rounded-2xl bg-white p-5 shadow-card">
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                        <?php foreach ($adminRows as $row): ?>
                            <div class="rounded-xl border border-slate-100 px-4 py-3">
                                <p class="text-sm font-semibold text-ink"><?= e($row['title']) ?></p>
                                <p class="mt-0.5 text-xs text-muted"><?= e($row['divisi']) ?></p>
                                <div class="mt-2"><?= statusChip($row['status']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <!-- Banner baca-saja -->
                <div class="mt-6 rounded-2xl bg-white p-5 shadow-card">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
                        <p class="flex items-center gap-2 text-sm font-medium text-ink">
                            <?= icon('info', 'h-4 w-4 text-primary') ?> Mode Baca-Saja: Anda dapat memantau progres seluruh divisi
                        </p>
                        <button type="button" onclick="document.querySelector('[data-tab=\'panelSemuaJobdesk\']').click()" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline">
                            <?= icon('eye', 'h-3.5 w-3.5') ?> Buka daftar lengkap (<?= count($adminRows) ?>)
                        </button>
                    </div>
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                        <?php foreach ($previews as [$title, $divisi, $status, $tone]): ?>
                            <div class="rounded-xl border border-slate-100 px-4 py-3">
                                <p class="text-sm font-semibold text-ink"><?= e($title) ?></p>
                                <p class="mt-0.5 text-xs text-muted"><?= e($divisi) ?></p>
                                <div class="mt-2"><?= chip($status, $tone) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </section>
</main>

<!-- ==================== MODAL EDIT JOBDESK ==================== -->
<div id="modalEdit" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="text-base font-semibold text-ink">Edit Jobdesk</h3>
            <button type="button" onclick="tutupModal('modalEdit')" class="text-muted hover:text-ink">✕</button>
        </div>
        <form method="POST" action="jobdesk.php" class="space-y-3 text-sm">
            <input type="hidden" name="id_jobdesk" id="editId">
            <div>
                <label class="mb-1 block font-medium text-ink">Judul Jobdesk</label>
                <input type="text" name="judul" id="editJudul" required class="w-full rounded-xl border border-secondary px-3 py-2">
            </div>
            <div>
                <label class="mb-1 block font-medium text-ink">Divisi</label>
                <select name="id_divisi" required class="w-full rounded-xl border border-secondary bg-white px-3 py-2">
                    <?php foreach (getAllDivisi() as $d): ?>
                        <option value="<?= $d['id_divisi'] ?>"><?= e($d['nama_divisi']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="mb-1 block font-medium text-ink">Deskripsi</label>
                <textarea name="deskripsi" id="editDesc" rows="2" class="w-full rounded-xl border border-secondary px-3 py-2"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="mb-1 block font-medium text-ink">Prioritas</label>
                    <select name="prioritas" id="editPriority" class="w-full rounded-xl border border-secondary bg-white px-3 py-2">
                        <option value="Tinggi">Tinggi</option>
                        <option value="Sedang">Sedang</option>
                        <option value="Rendah">Rendah</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block font-medium text-ink">Status</label>
                    <select name="status" id="editStatus" class="w-full rounded-xl border border-secondary bg-white px-3 py-2">
                        <option value="Belum dimulai">Belum dimulai</option>
                        <option value="Sedang dikerjakan">Sedang dikerjakan</option>
                        <option value="Tertunda">Tertunda</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="mb-1 block font-medium text-ink">Deadline</label>
                <input type="datetime-local" name="deadline" required class="w-full rounded-xl border border-secondary px-3 py-2">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="tutupModal('modalEdit')" class="rounded-xl border border-secondary px-4 py-2 font-medium text-muted">Batal</button>
                <button type="submit" name="aksi_edit" class="rounded-xl bg-accent px-4 py-2 font-bold text-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL TUGASKAN ANGGOTA ==================== -->
<div id="modalTugaskan" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="text-base font-semibold text-ink">Tugaskan Anggota</h3>
            <button type="button" onclick="tutupModal('modalTugaskan')" class="text-muted hover:text-ink">✕</button>
        </div>
        <p id="tugaskanJudul" class="mb-3 text-xs font-semibold text-primary"></p>
        <form method="POST" action="jobdesk.php" class="space-y-3 text-sm">
            <input type="hidden" name="id_jobdesk" id="tugaskanId">
            <div>
                <label class="mb-1 block font-medium text-ink">Anggota</label>
                <select name="id_user" required class="w-full rounded-xl border border-secondary bg-white px-3 py-2">
                    <?php foreach (getAllUsers() as $u): ?>
                        <option value="<?= $u['id_user'] ?>"><?= e($u['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="mb-1 block font-medium text-ink">Peran</label>
                <select name="peran" class="w-full rounded-xl border border-secondary bg-white px-3 py-2">
                    <option value="Pelaksana">Pelaksana</option>
                    <option value="Koordinator">Koordinator</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="tutupModal('modalTugaskan')" class="rounded-xl border border-secondary px-4 py-2 font-medium text-muted">Batal</button>
                <button type="submit" name="aksi_tugaskan" class="rounded-xl bg-accent px-4 py-2 font-bold text-primary">Tugaskan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const button = document.getElementById('sidebarToggle');
        const isOpen = !sidebar.classList.contains('-translate-x-full');

        sidebar.classList.toggle('-translate-x-full', isOpen);
        backdrop.classList.toggle('hidden', isOpen);
        button.setAttribute('aria-expanded', String(!isOpen));
    }

    function bukaModal(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.remove('hidden');
            el.classList.add('flex');
        }
    }

    function tutupModal(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.add('hidden');
            el.classList.remove('flex');
        }
    }

    function bukaModalEdit(btn) {
        document.getElementById('editId').value = btn.dataset.id;
        document.getElementById('editJudul').value = btn.dataset.judul;
        document.getElementById('editDesc').value = btn.dataset.desc;
        document.getElementById('editPriority').value = btn.dataset.priority;
        document.getElementById('editStatus').value = btn.dataset.status;
        bukaModal('modalEdit');
    }

    function bukaModalTugaskan(id, title) {
        document.getElementById('tugaskanId').value = id;
        document.getElementById('tugaskanJudul').textContent = title;
        bukaModal('modalTugaskan');
    }

    let activeStatus = 'Semua';
    function filterTugasAnggota() {
        const keyword = (document.getElementById('cariTugasInput')?.value || '').toLowerCase();
        document.querySelectorAll('.js-task-card').forEach(function (card) {
            const matchStatus = activeStatus === 'Semua' || card.dataset.status === activeStatus;
            const matchText = card.dataset.text.includes(keyword);
            card.classList.toggle('hidden', !(matchStatus && matchText));
        });
    }

    document.querySelectorAll('.js-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
            chip.parentElement.querySelectorAll('.js-chip').forEach(function (other) {
                other.className = other.className
                    .replace('border-primary bg-primary text-white', 'border-secondary bg-white text-muted hover:bg-secondary/20');
                other.setAttribute('aria-pressed', 'false');
            });
            chip.className = chip.className
                .replace('border-secondary bg-white text-muted hover:bg-secondary/20', 'border-primary bg-primary text-white');
            chip.setAttribute('aria-pressed', 'true');

            activeStatus = chip.dataset.filter;
            filterTugasAnggota();
        });
    });

    document.getElementById('cariTugasInput')?.addEventListener('input', filterTugasAnggota);

    document.querySelectorAll('.js-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            tab.parentElement.querySelectorAll('.js-tab').forEach(function (other) {
                other.className = other.className
                    .replace('bg-primary text-white', 'border border-secondary bg-white text-muted hover:bg-secondary/20');
                other.setAttribute('aria-selected', 'false');
            });
            tab.className = tab.className
                .replace('border border-secondary bg-white text-muted hover:bg-secondary/20', 'bg-primary text-white');
            tab.setAttribute('aria-selected', 'true');

            const target = tab.dataset.tab;
            document.getElementById('panelTugasSaya')?.classList.toggle('hidden', target !== 'panelTugasSaya');
            document.getElementById('panelSemuaJobdesk')?.classList.toggle('hidden', target !== 'panelSemuaJobdesk');
        });
    });
</script>
</body>