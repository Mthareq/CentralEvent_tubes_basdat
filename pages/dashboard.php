<?php
/**
 * Dashboard — tiga tampilan berdasarkan role (FRONTEND SAJA).
 *
 * Layer FigCraft:
 *  admin   -> (dashboard admin yang sudah ada)
 *  ketua   -> Dashboard Ketua Divisi
 *  anggota -> Dashboard Panitia (Anggota)
 *
 * Semua variabel di bawah nanti diisi oleh function/func_dashboard.php.
 * $role juga akan ditentukan backend sebelum halaman ini dirender.
 */

$pageTitle = 'Dashboard';

/* ---------------------------------------------------------------------------
 * Role & data (kosong — akan disediakan function/func_dashboard.php)
 * ------------------------------------------------------------------------- */
$role = 'admin';

$adminKpis       = []; // ['label', 'value', 'note', 'noteTone', 'tone', 'icon', 'progress' => null|0-100]
$adminDivisi     = []; // ['divisi', 'koordinator', 'totalTugas', 'status', 'tone']
$adminActivities = []; // ['user', 'time', 'text', 'tag', 'tone']

// Fallback: tetap tampilkan 4 kartu dengan nilai 0 saat data belum ada.
if (empty($adminKpis)) {
    $adminKpis = [
        ['label' => 'Total Divisi', 'value' => 0, 'note' => 'Belum ada data', 'noteTone' => 'muted', 'tone' => 'primary',   'icon' => 'layers', 'progress' => null],
        ['label' => 'Total Panitia Aktif', 'value' => 0, 'note' => 'Belum ada data', 'noteTone' => 'muted', 'tone' => 'secondary', 'icon' => 'users',  'progress' => null],
        ['label' => 'Jobdesk Selesai', 'value' => '0%', 'note' => 'Belum ada data', 'noteTone' => 'muted', 'tone' => 'primary',   'icon' => 'check',  'progress' => 0],
        ['label' => 'Permintaan Barang Menunggu', 'value' => 0, 'note' => 'Belum ada data', 'noteTone' => 'muted', 'tone' => 'accent',    'icon' => 'box',    'progress' => null],
    ];
}

$ketuaDivision  = 'Divisi Logistik';
$ketuaSummary   = [
    'title' => 'Ringkasan Operasional Divisi Logistik',
    'desc'  => 'Kelola distribusi tugas anggota, pantau tenggat waktu perlengkapan, dan tinjau pengajuan barang divisi.',
];
$ketuaKpis      = []; // ['label', 'value', 'note', 'tone', 'icon']
$ketuaJobdesk   = []; // ['title', 'priority', 'team' => [], 'deadline', 'status']
$ketuaPengajuan = []; // ['title', 'by', 'status', 'tone']
$ketuaPantauan  = []; // ['divisi', 'koordinator', 'progress', 'tone']

// Fallback: tetap tampilkan 3 kartu metrik divisi dengan nilai 0 saat data belum ada.
if (empty($ketuaKpis)) {
    $ketuaKpis = [
        ['label' => 'Jobdesk Divisi Logistik', 'value' => 0, 'note' => 'Belum ada data', 'tone' => 'secondary', 'icon' => 'check'],
        ['label' => 'Belum Ditugaskan',       'value' => 0, 'note' => 'Belum ada data', 'tone' => 'accent',    'icon' => 'user-plus'],
        ['label' => 'Permintaan Barang Divisi', 'value' => 0, 'note' => 'Belum ada data', 'tone' => 'secondary', 'icon' => 'box'],
    ];
}

$anggotaSummary = [
    'title' => 'Ringkasan Tugas Saya',
    'desc'  => 'Perbarui progres tugas Anda atau ajukan kebutuhan barang ke Divisi Logistik.',
];
$anggotaKpis    = []; // ['label', 'value', 'note', 'tone', 'icon', 'highlight']
$anggotaTasks   = []; // ['divisi', 'peran', 'priority', 'title', 'desc', 'deadline', 'status']
$anggotaAllRows = []; // ['title', 'divisi', 'team' => [], 'status']

// Fallback: tetap tampilkan 3 kartu metrik dengan nilai 0 saat data belum ada.
if (empty($anggotaKpis)) {
    $anggotaKpis = [
        ['label' => 'Tugas Saya Aktif', 'value' => 0, 'note' => 'Belum ada data', 'tone' => 'secondary', 'icon' => 'check',    'highlight' => false],
        ['label' => 'Mendekati Deadline', 'value' => 0, 'note' => 'Belum ada data', 'tone' => 'accent',    'icon' => 'clock',   'highlight' => true],
        ['label' => 'Pengajuan Barang Saya', 'value' => 0, 'note' => 'Belum ada data', 'tone' => 'secondary', 'icon' => 'box',  'highlight' => false],
    ];
}

require_once __DIR__ . '/../includes/header.php';
?>
<!-- ==================== MAIN ==================== -->
<main class="relative min-h-screen bg-cream font-sans text-ink antialiased lg:pl-[280px]">

    <!-- Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <!-- ================= CONTENT ================= -->
    <section class="overflow-y-auto pt-6">

        <?php if ($role === 'admin'): ?>
            <!-- ============================================================
                ADMIN — Dashboard Admin (FigCraft: Dashboard Admin)
                ============================================================ -->
            <section class="px-6 pb-10">

                <!-- Ringkasan metrik admin -->
                <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <?php foreach ($adminKpis as $kpi): ?>
                        <div class="rounded-2xl border border-secondary/50 bg-white p-5 shadow-card">
                            <div class="flex items-start justify-between gap-3">
                                <p class="text-sm font-medium text-muted"><?= e($kpi['label']) ?></p>
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-[10px] <?= ($kpi['tone'] ?? 'primary') === 'accent' ? 'bg-accent text-primary' : (($kpi['tone'] ?? '') === 'secondary' ? 'bg-secondary text-primary' : 'bg-primary text-white') ?>">
                                    <?= icon($kpi['icon'] ?? 'check', 'h-5 w-5') ?>
                                </span>
                            </div>
                            <div class="mt-5 flex items-end justify-between gap-2">
                                <p class="text-4xl font-bold text-primary"><?= e($kpi['value']) ?></p>
                                <?= chip($kpi['note'], $kpi['noteTone'] ?? 'muted') ?>
                            </div>
                            <?php if (isset($kpi['progress'])): ?>
                                <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-secondary/40">
                                    <div class="h-full rounded-full bg-primary" style="width: <?= (float) $kpi['progress'] ?>%"></div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Progres divisi & riwayat aktivitas -->
                <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.85fr)_minmax(0,1fr)]">
                    <div class="overflow-hidden rounded-2xl border border-secondary/50 bg-white shadow-card">
                        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                            <div>
                                <h2 class="text-base font-semibold text-ink">Progres Jobdesk Lintas Divisi</h2>
                                <p class="mt-0.5 text-xs text-muted">Rekapitulasi tugas dan status penyelesaian tiap divisi</p>
                            </div>
                            <button type="button" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-accent px-3 text-xs font-bold text-primary transition hover:bg-[#F5BE58]">
                                <?= icon('plus', 'h-3.5 w-3.5') ?> Tambah Divisi
                            </button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[560px] text-left text-sm">
                                <thead>
                                    <tr class="border-y border-secondary/30 bg-cream/50 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                        <th class="px-5 py-3">Nama Divisi</th>
                                        <th class="px-3 py-3">Koordinator</th>
                                        <th class="px-3 py-3">Total Tugas</th>
                                        <th class="px-5 py-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php foreach ($adminDivisi as $row): ?>
                                        <tr class="transition hover:bg-cream/40">
                                            <td class="px-5 py-3 font-medium text-ink"><?= e($row['divisi']) ?></td>
                                            <td class="px-3 py-3 text-muted"><?= e($row['koordinator']) ?></td>
                                            <td class="px-3 py-3 text-muted"><?= e($row['totalTugas']) ?></td>
                                            <td class="px-5 py-3"><?= chip($row['status'], $row['tone'] ?? 'secondary') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-secondary/50 bg-white p-5 shadow-card">
                        <div class="mb-4 flex items-center justify-between gap-2">
                            <h2 class="text-base font-semibold text-ink">Riwayat Aktivitas Terbaru</h2>
                            <a href="riwayat.php" class="text-xs font-semibold text-primary hover:underline">Semua</a>
                        </div>
                        <ol class="space-y-4 border-l-2 border-secondary/50 pl-4">
                            <?php foreach ($adminActivities as $item): ?>
                                <li class="relative">
                                    <span class="absolute -left-[21px] top-1 h-2.5 w-2.5 rounded-full bg-primary ring-2 ring-white"></span>
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs font-semibold text-ink"><?= e($item['user']) ?></p>
                                        <p class="text-[11px] text-muted"><?= e($item['time']) ?></p>
                                    </div>
                                    <p class="mt-1 text-xs leading-relaxed text-muted"><?= e($item['text']) ?></p>
                                    <div class="mt-2"><?= chip($item['tag'], $item['tone'] ?? 'secondary') ?></div>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                </div>
            </section>
        <?php elseif ($role === 'ketua'): ?>
            <!-- ============================================================
                KETUA DIVISI — Dashboard Ketua Divisi
                ============================================================ -->
            <section class="px-6 pb-10">

                <!-- Action header banner -->
                <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-white p-5 shadow-card">
                    <div class="max-w-2xl">
                        <h2 class="text-lg font-semibold text-ink"><?= e($ketuaSummary['title']) ?></h2>
                        <p class="mt-1 text-sm leading-relaxed text-muted"><?= e($ketuaSummary['desc']) ?></p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" class="inline-flex h-10 items-center gap-2 rounded-[10px] bg-accent px-4 text-sm font-bold text-primary transition hover:bg-[#F5BE58]">
                            <?= icon('plus', 'h-4 w-4') ?> Buat Jobdesk Baru
                        </button>
                        <button type="button" class="inline-flex h-10 items-center gap-2 rounded-[10px] bg-primary px-4 text-sm font-semibold text-white transition hover:bg-[#1A5170]">
                            <?= icon('users', 'h-4 w-4') ?> Kelola Penugasan Anggota
                        </button>
                    </div>
                </div>

                <!-- KPI divisi -->
                <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach ($ketuaKpis as $kpi): ?>
                        <div class="rounded-2xl bg-white p-5 shadow-card">
                            <div class="flex items-start justify-between gap-3">
                                <p class="text-sm font-medium text-muted"><?= e($kpi['label']) ?></p>
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] bg-primary text-white">
                                    <?= icon($kpi['icon'] ?? 'check', 'h-5 w-5') ?>
                                </span>
                            </div>
                            <div class="mt-4 flex items-end justify-between gap-2">
                                <p class="text-3xl font-bold text-ink"><?= e($kpi['value']) ?></p>
                                <?= chip($kpi['note'], $kpi['tone'] ?? 'secondary') ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Tabel jobdesk divisi -->
                <div class="mb-6 overflow-hidden rounded-2xl bg-white shadow-card">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-4">
                        <div>
                            <h2 class="text-base font-semibold text-ink">Daftar Jobdesk Divisi Saya</h2>
                            <p class="mt-0.5 text-xs text-muted">Tugas aktif Divisi Logistik beserta pelaksana dan status pengerjaan</p>
                        </div>
                        <a href="jobdesk.php" class="text-xs font-semibold text-primary hover:underline">Lihat semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[760px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-100 bg-cream/60 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                    <th class="px-5 py-3">Judul Jobdesk</th>
                                    <th class="px-3 py-3">Prioritas</th>
                                    <th class="px-3 py-3">Pelaksana</th>
                                    <th class="px-3 py-3">Deadline</th>
                                    <th class="px-3 py-3">Status</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($ketuaJobdesk as $row): ?>
                                    <tr class="transition hover:bg-cream/50">
                                        <td class="px-5 py-4 font-semibold text-ink"><?= e($row['title']) ?></td>
                                        <td class="px-3 py-4"><?= priorityChip($row['priority']) ?></td>
                                        <td class="px-3 py-4">
                                            <div class="flex items-center gap-1.5">
                                                <?php if (empty($row['team'])): ?>
                                                    <?= chip('Belum ada pelaksana', 'muted') ?>
                                                <?php else: ?>
                                                    <?php foreach ($row['team'] as $initials): ?>
                                                        <?= avatar($initials, 'h-7 w-7 text-[10px]') ?>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-xs text-muted"><?= e($row['deadline']) ?></td>
                                        <td class="px-3 py-4"><?= statusChip($row['status']) ?></td>
                                        <td class="px-5 py-4 text-right">
                                            <button type="button" class="rounded-[10px] border border-accent bg-accent/40 px-3 py-1.5 text-xs font-semibold text-primary transition hover:bg-accent">Edit / Tugaskan</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Dua kartu bawah -->
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                    <div class="rounded-2xl bg-white p-5 shadow-card">
                        <div class="mb-4 flex items-center justify-between gap-2">
                            <h2 class="text-base font-semibold text-ink">Pengajuan Barang Divisi Terbaru</h2>
                            <a href="permintaanBR.php" class="text-xs font-semibold text-primary hover:underline">Kelola pengajuan</a>
                        </div>
                        <div class="space-y-3">
                            <?php foreach ($ketuaPengajuan as $item): ?>
                                <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-ink"><?= e($item['title']) ?></p>
                                        <p class="mt-0.5 text-xs text-muted"><?= e($item['by']) ?></p>
                                    </div>
                                    <div class="shrink-0"><?= chip($item['status'], $item['tone'] ?? 'secondary') ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white p-5 shadow-card">
                        <div class="mb-4 flex items-center justify-between gap-2">
                            <h2 class="text-base font-semibold text-ink">Pantauan Jobdesk Lintas Divisi (Read-Only)</h2>
                            <?= chip('Read-Only', 'muted') ?>
                        </div>
                        <div class="space-y-3">
                            <?php foreach ($ketuaPantauan as $item): ?>
                                <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-ink"><?= e($item['divisi']) ?></p>
                                        <p class="mt-0.5 text-xs text-muted"><?= e($item['koordinator']) ?></p>
                                    </div>
                                    <div class="shrink-0"><?= chip($item['progress'], $item['tone'] ?? 'secondary') ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </section>

        <?php else: ?>
            <!-- ============================================================
                ANGGOTA — Dashboard Panitia (Anggota)
                ============================================================ -->
            <section class="px-6 pb-10">

                <!-- Action header -->
                <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-white p-5 shadow-card">
                    <div class="max-w-2xl">
                        <h2 class="text-lg font-semibold text-ink"><?= e($anggotaSummary['title']) ?></h2>
                        <p class="mt-1 text-sm leading-relaxed text-muted"><?= e($anggotaSummary['desc']) ?></p>
                    </div>
                    <button type="button" class="inline-flex h-10 items-center gap-2 rounded-[10px] bg-accent px-4 text-sm font-bold text-primary transition hover:bg-[#F5BE58]">
                        <?= icon('plus', 'h-4 w-4') ?> Ajukan Permintaan Barang
                    </button>
                </div>

                <!-- KPI anggota -->
                <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach ($anggotaKpis as $kpi): ?>
                        <div class="rounded-2xl bg-white p-5 shadow-card <?= !empty($kpi['highlight']) ? 'border-2 border-accent' : 'border-2 border-secondary' ?>">
                            <div class="flex items-start justify-between gap-3">
                                <p class="text-sm font-medium text-muted"><?= e($kpi['label']) ?></p>
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] bg-primary text-white">
                                    <?= icon($kpi['icon'] ?? 'check', 'h-5 w-5') ?>
                                </span>
                            </div>
                            <div class="mt-4 flex items-end justify-between gap-2">
                                <p class="text-3xl font-bold text-ink"><?= e($kpi['value']) ?></p>
                                <?= chip($kpi['note'], $kpi['tone'] ?? 'secondary') ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Penugasan jobdesk saya -->
                <div class="mb-6">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-lg font-semibold text-ink">Penugasan Jobdesk Saya</h2>
                        <p class="text-xs text-muted">Ubah status progres secara langsung</p>
                    </div>
                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <?php foreach ($anggotaTasks as $task): ?>
                            <article class="rounded-2xl bg-white p-5 shadow-card">
                                <div class="mb-3 flex flex-wrap items-center gap-2">
                                    <?= chip($task['divisi'], 'secondary') ?>
                                    <?= chip($task['peran'], 'primary') ?>
                                    <?= chip('Prioritas ' . $task['priority'], $task['priority'] === 'Tinggi' ? 'danger' : ($task['priority'] === 'Sedang' ? 'accent' : 'secondary')) ?>
                                </div>
                                <h3 class="text-base font-semibold text-ink"><?= e($task['title']) ?></h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-muted"><?= e($task['desc']) ?></p>
                                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                    <span class="flex items-center gap-1.5 text-xs text-muted"><?= icon('clock', 'h-3.5 w-3.5') ?> Deadline: <?= e($task['deadline']) ?></span>
                                    <?= select([$task['status'], 'Belum dimulai', 'Sedang dikerjakan', 'Tertunda', 'Selesai'], 'h-9 rounded-[10px] border border-secondary bg-white px-2.5 text-xs font-medium text-ink') ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Seluruh jobdesk (mode lihat) -->
                <div class="overflow-hidden rounded-2xl bg-white p-5 shadow-card">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-lg font-semibold text-ink">Seluruh Jobdesk Kepanitiaan (Mode Lihat)</h2>
                        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter divisi">
                            <?php foreach (['Semua', 'Acara', 'Logistik', 'Humas'] as $i => $filter): ?>
                                <button type="button" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" class="js-tab h-8 rounded-full border px-3 text-xs font-semibold transition <?= $i === 0 ? 'border-primary bg-primary text-white' : 'border-secondary bg-white text-muted hover:bg-secondary/20' ?>"><?= e($filter) ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[720px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-100 bg-cream/60 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                    <th class="px-3 py-3">Judul Jobdesk</th>
                                    <th class="px-3 py-3">Divisi</th>
                                    <th class="px-3 py-3">Tim Pelaksana</th>
                                    <th class="px-3 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($anggotaAllRows as $row): ?>
                                    <tr class="transition hover:bg-cream/50">
                                        <td class="px-3 py-4 font-medium text-ink"><?= e($row['title']) ?></td>
                                        <td class="px-3 py-4"><?= chip($row['divisi'], 'secondary') ?></td>
                                        <td class="px-3 py-4">
                                            <div class="flex items-center gap-1.5">
                                                <?php foreach ($row['team'] as $initials): ?>
                                                    <?= avatar($initials, 'h-7 w-7 text-[10px]') ?>
                                                <?php endforeach; ?>
                                            </div>
                                        </td>
                                        <td class="px-3 py-4"><?= statusChip($row['status']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </section>
</main>

<script>
    // Mobile sidebar toggle (smooth 200ms slide — FigCraft interaction)
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const button = document.getElementById('sidebarToggle');
        const isOpen = !sidebar.classList.contains('-translate-x-full');

        sidebar.classList.toggle('-translate-x-full', isOpen);
        backdrop.classList.toggle('hidden', isOpen);
        button.setAttribute('aria-expanded', String(!isOpen));
    }

    // Close sidebar when backdrop clicked
    document.getElementById('sidebarBackdrop').addEventListener('click', () => {
        if (!document.getElementById('sidebar').classList.contains('-translate-x-full')) {
            toggleSidebar();
        }
    });

    // Close sidebar when a nav link is tapped on mobile
    document.querySelectorAll('#sidebar nav a').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 1024 && !document.getElementById('sidebar').classList.contains('-translate-x-full')) {
                toggleSidebar();
            }
        });
    });

    // Filter tab (mode lihat anggota)
    document.querySelectorAll('.js-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            tab.parentElement.querySelectorAll('.js-tab').forEach(function (other) {
                other.className = other.className
                    .replace('border-primary bg-primary text-white', 'border-secondary bg-white text-muted hover:bg-secondary/20');
                other.setAttribute('aria-selected', 'false');
            });
            tab.className = tab.className
                .replace('border-secondary bg-white text-muted hover:bg-secondary/20', 'border-primary bg-primary text-white');
            tab.setAttribute('aria-selected', 'true');
        });
    });
</script>
</body>
