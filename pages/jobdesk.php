<?php
/**
 * Halaman Jobdesk — tiga tampilan berdasarkan role.
 *
 * CATATAN: FRONTEND SAJA. Tidak ada session, $_GET, query database, proses form,
 * maupun penyimpanan data. Semua data di bawah statis (dummy) sesuai desain FigCraft.
 *
 * $role di bawah hanya untuk pratinjau. Nanti backend di folder function/
 * yang akan menentukan nilai $role sebelum halaman ini dirender.
 */

$pageTitle = 'Jobdesk';

/* ---------------------------------------------------------------------------
 * Role & data: akan disediakan oleh function/func_jobdesk.php.
 * Ubah $role sementara ke 'ketua' / 'anggota' untuk pratinjau.
 * ------------------------------------------------------------------------- */
$role = 'admin';

$adminRows    = [];
$ketuaRows    = [];
$anggotaTasks = [];
$assignees    = [];
$previews     = [];


require_once __DIR__ . '/../includes/header.php';
?>

<!-- ==================== SIDEBAR ==================== -->
<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<!-- ==================== MAIN ==================== -->
<main class="relative min-h-screen bg-cream lg:pl-[280px]">

    <section class="overflow-y-auto pt-2">

        <?php if ($role === 'admin'): ?>
            <!-- ============================================================
                 ADMIN — Manajemen Jobdesk (Admin)
                 ============================================================ -->
            <section class="px-6 pb-10">
                <!-- Filter dan aksi -->
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <?= select(['Semua Divisi', 'Logistik', 'Acara', 'Humas', 'PDD'], 'h-10 rounded-[10px] border border-secondary bg-white px-3 text-sm font-medium text-ink focus:border-primary focus:outline-none focus:ring-[3px] focus:ring-secondary/35') ?>
                        <?= select(['Semua Status', 'Belum dimulai', 'Sedang dikerjakan', 'Selesai'], 'h-10 rounded-[10px] border border-secondary bg-white px-3 text-sm font-medium text-ink focus:border-primary focus:outline-none focus:ring-[3px] focus:ring-secondary/35') ?>
                        <?= select(['Semua Prioritas', 'Tinggi', 'Sedang', 'Rendah'], 'h-10 rounded-[10px] border border-secondary bg-white px-3 text-sm font-medium text-ink focus:border-primary focus:outline-none focus:ring-[3px] focus:ring-secondary/35') ?>
                    </div>
                    <button type="button" class="inline-flex h-10 items-center gap-2 rounded-[10px] bg-accent px-4 text-sm font-bold text-primary shadow-sm transition hover:bg-[#F5BE58]">
                        <?= icon('plus', 'h-4 w-4') ?> Buat Jobdesk Baru
                    </button>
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
                                        <th class="px-3 py-3">Pelaksana</th>
                                        <th class="px-3 py-3">Deadline</th>
                                        <th class="px-3 py-3">Status</th>
                                        <th class="px-5 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php foreach ($adminRows as $i => $row): ?>
                                        <tr class="<?= $i === 0 ? 'bg-secondary/10' : 'transition hover:bg-cream/50' ?>">
                                            <td class="px-5 py-4">
                                                <p class="font-semibold text-ink"><?= e($row['title']) ?></p>
                                                <p class="mt-0.5 text-xs text-muted"><?= e($row['desc']) ?></p>
                                            </td>
                                            <td class="px-3 py-4"><?= chip($row['divisi'], 'secondary') ?></td>
                                            <td class="px-3 py-4"><?= priorityChip($row['priority']) ?></td>
                                            <td class="px-3 py-4">
                                                <div class="flex items-center gap-1.5">
                                                    <?php foreach ($row['team'] as $initials): ?>
                                                        <?= avatar($initials, 'h-7 w-7 text-[10px]') ?>
                                                    <?php endforeach; ?>
                                                    <button type="button" aria-label="Tugaskan anggota" title="Tugaskan anggota"
                                                            class="ml-1 rounded-full border border-dashed border-primary/40 p-1 text-primary transition hover:bg-secondary/30">
                                                        <?= icon('user-plus', 'h-3.5 w-3.5') ?>
                                                    </button>
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-xs text-muted"><?= e($row['deadline']) ?></td>
                                            <td class="px-3 py-4"><?= statusChip($row['status']) ?></td>
                                            <td class="px-5 py-4">
                                                <div class="flex items-center justify-end gap-1">
                                                    <button type="button" aria-label="Edit jobdesk" title="Edit jobdesk" class="rounded-lg p-2 text-primary transition hover:bg-secondary/30"><?= icon('edit', 'h-4 w-4') ?></button>
                                                    <button type="button" aria-label="Riwayat jobdesk" title="Riwayat jobdesk" class="rounded-lg p-2 text-muted transition hover:bg-secondary/30"><?= icon('history', 'h-4 w-4') ?></button>
                                                    <button type="button" aria-label="Hapus jobdesk" title="Hapus jobdesk" class="rounded-lg p-2 text-red-500 transition hover:bg-red-50"><?= icon('trash', 'h-4 w-4') ?></button>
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
                        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                            <h2 class="text-base font-semibold text-ink">Detail &amp; Penugasan Jobdesk</h2>
                            <button type="button" aria-label="Tutup panel detail" class="rounded-lg p-1.5 text-muted transition hover:bg-cream">
                                <?= icon('x', 'h-4 w-4') ?>
                            </button>
                        </div>
                        <div class="space-y-5 px-5 py-5">
                            <div class="rounded-xl p-4">
                                <div class="mb-2 flex flex-wrap items-center gap-2">
                                    <?= chip('Logistik', 'secondary') ?> <?= chip('Prioritas Tinggi', 'danger') ?>
                                </div>
                                <h3 class="text-base font-semibold text-ink">Loading Sound System &amp; Stage</h3>
                                <p class="mt-1 flex items-center gap-1.5 text-xs text-muted"><?= icon('clock', 'h-3.5 w-3.5') ?> Deadline: 02 Des 2026, 14:00 WIB</p>
                            </div>

                            <div>
                                <div class="mb-3 flex items-center justify-between">
                                    <h4 class="text-sm font-semibold text-ink">Anggota Ditugaskan</h4>
                                    <button type="button" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline">
                                        <?= icon('plus', 'h-3.5 w-3.5') ?> Tambah Anggota
                                    </button>
                                </div>
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between rounded-xl border border-slate-100 px-3 py-2.5">
                                        <div class="flex items-center gap-2.5"><?= avatar('BP', 'h-8 w-8') ?><span class="text-sm font-medium text-ink">Bagas Pratama</span></div>
                                        <?= select(['Koordinator', 'Pelaksana'], 'rounded-lg border border-secondary bg-white px-2 py-1 text-xs text-ink') ?>
                                    </div>
                                    <div class="flex items-center justify-between rounded-xl border border-slate-100 px-3 py-2.5">
                                        <div class="flex items-center gap-2.5"><?= avatar('RF', 'h-8 w-8') ?><span class="text-sm font-medium text-ink">Rafi Fauzan</span></div>
                                        <?= select(['Pelaksana', 'Koordinator'], 'rounded-lg border border-secondary bg-white px-2 py-1 text-xs text-ink') ?>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <h4 class="mb-3 text-sm font-semibold text-ink">Audit Trail Jobdesk</h4>
                                <ol class="space-y-3 border-l-2 border-secondary/60 pl-4">
                                    <li>
                                        <p class="text-xs font-medium text-ink">Admin Panitia menugaskan Rafi Fauzan</p>
                                        <p class="mt-0.5 text-[11px] text-muted">Hari ini, 09:40 WIB</p>
                                    </li>
                                    <li>
                                        <p class="text-xs font-medium text-ink">Bagas Pratama mengubah status → Sedang dikerjakan</p>
                                        <p class="mt-0.5 text-[11px] text-muted">Kemarin, 16:15 WIB</p>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </aside>
                </div>
            </section>

        <?php elseif ($role === 'ketua'): ?>
            <!-- ============================================================
                 KETUA DIVISI — Jobdesk Ketua Divisi
                 ============================================================ -->
            <section class="px-6 pb-10">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-2" role="tablist" aria-label="Tampilan jobdesk">
                        <button type="button" role="tab" aria-selected="true" class="js-tab h-10 rounded-[10px] bg-primary px-4 text-sm font-semibold text-white">Jobdesk Divisi Logistik (18)</button>
                        <button type="button" role="tab" aria-selected="false" class="js-tab h-10 rounded-[10px] border border-secondary bg-white px-4 text-sm font-medium text-muted transition hover:bg-secondary/20">Semua Divisi — Mode Lihat (86)</button>
                    </div>
                    <button type="button" class="inline-flex h-10 items-center gap-2 rounded-[10px] bg-accent px-4 text-sm font-bold text-primary shadow-sm transition hover:bg-[#F5BE58]">
                        <?= icon('plus', 'h-4 w-4') ?> Tambah Jobdesk Divisi
                    </button>
                </div>

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-2">
                        <?php foreach (['Semua', 'Belum dimulai', 'Sedang dikerjakan', 'Tertunda', 'Selesai'] as $i => $filter): ?>
                            <button type="button" class="js-chip h-8 rounded-full border px-3 text-xs font-semibold transition <?= $i === 0 ? 'border-primary bg-primary text-white' : 'border-secondary bg-white text-muted hover:bg-secondary/20' ?>"><?= e($filter) ?></button>
                        <?php endforeach; ?>
                    </div>
                    <?= select(['Prioritas: Semua', 'Tinggi', 'Sedang', 'Rendah'], 'h-9 rounded-[10px] border border-secondary bg-white px-3 text-xs font-medium text-ink') ?>
                </div>

                <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
                    <div class="overflow-hidden rounded-2xl bg-white shadow-card">
                        <div class="border-b border-slate-100 px-5 py-4">
                            <h2 class="text-base font-semibold text-ink">Jobdesk Divisi Logistik</h2>
                            <p class="mt-0.5 text-xs text-muted">Kelola dan tugaskan anggota divisi</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[780px] text-left text-sm">
                                <thead>
                                    <tr class="border-b border-slate-100 bg-cream/60 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                        <th class="px-5 py-3">Judul Jobdesk</th>
                                        <th class="px-3 py-3">Prioritas</th>
                                        <th class="px-3 py-3">Tim Pelaksana</th>
                                        <th class="px-3 py-3">Deadline</th>
                                        <th class="px-3 py-3">Status</th>
                                        <th class="px-5 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php foreach ($ketuaRows as $row): ?>
                                        <tr class="transition hover:bg-cream/50">
                                            <td class="max-w-[260px] px-5 py-4 font-semibold text-ink"><?= e($row['title']) ?></td>
                                            <td class="px-3 py-4"><?= priorityChip($row['priority']) ?></td>
                                            <td class="px-3 py-4">
                                                <div class="flex items-center gap-1.5">
                                                    <?php foreach ($row['team'] as $initials): ?>
                                                        <?= avatar($initials, 'h-7 w-7 text-[10px]') ?>
                                                    <?php endforeach; ?>
                                                    <button type="button" class="ml-1 inline-flex items-center gap-1 rounded-lg border border-secondary px-2 py-1 text-[11px] font-semibold text-primary transition hover:bg-secondary/25">
                                                        <?= icon('user-plus', 'h-3 w-3') ?> Tugaskan Anggota
                                                    </button>
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-xs text-muted"><?= e($row['deadline']) ?></td>
                                            <td class="px-3 py-4"><?= statusChip($row['status']) ?></td>
                                            <td class="px-5 py-4">
                                                <div class="flex items-center justify-end gap-2">
                                                    <button type="button" class="rounded-lg border border-secondary px-2.5 py-1.5 text-xs font-semibold text-primary transition hover:bg-secondary/25">Edit</button>
                                                    <button type="button" class="rounded-lg px-2 py-1.5 text-xs font-semibold text-muted transition hover:bg-cream">Log Riwayat</button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Modal penugasan multi-anggota (pratinjau) -->
                    <aside id="assignModal" class="h-fit rounded-2xl bg-white shadow-card">
                        <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
                            <div>
                                <h2 class="text-base font-semibold text-ink">Tugaskan Anggota Divisi</h2>
                                <p class="mt-0.5 text-xs text-muted">Distribusi 6 Unit HT &amp; Charger Divisi Acara</p>
                            </div>
                            <button type="button" class="js-close rounded-lg p-1.5 text-muted transition hover:bg-cream" aria-label="Tutup modal"><?= icon('x', 'h-4 w-4') ?></button>
                        </div>
                        <div class="space-y-2 px-5 py-4">
                            <?php
                            foreach ($assignees as [$name, $peran, $checked]): ?>
                                <label class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 px-3 py-2.5 transition hover:bg-cream/50">
                                    <span class="flex items-center gap-2.5">
                                        <input type="checkbox" <?= $checked ? 'checked' : '' ?> class="h-4 w-4 rounded border-secondary accent-primary">
                                        <span class="text-sm font-medium text-ink"><?= e($name) ?></span>
                                    </span>
                                    <?= select([$peran, 'Pelaksana', 'Koordinator'], 'rounded-lg border border-secondary bg-white px-2 py-1 text-xs text-ink') ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <div class="flex justify-end gap-2 border-t border-slate-100 px-5 py-4">
                            <button type="button" class="js-close h-9 rounded-[10px] border border-secondary px-4 text-sm font-semibold text-muted transition hover:bg-cream">Batal</button>
                            <button type="button" class="h-9 rounded-[10px] bg-primary px-4 text-sm font-semibold text-white transition hover:bg-[#1A5170]">Simpan Penugasan</button>
                        </div>
                    </aside>
                </div>
            </section>

        <?php else: ?>
            <!-- ============================================================
                 ANGGOTA — Daftar Jobdesk (Anggota)
                 ============================================================ -->
            <section class="px-6 pb-10">
                <div class="mb-5 flex flex-wrap gap-2" role="tablist" aria-label="Tampilan daftar jobdesk">
                    <button type="button" role="tab" aria-selected="true" class="js-tab h-10 rounded-[10px] bg-primary px-4 text-sm font-semibold text-white">Tugas Saya (4)</button>
                    <button type="button" role="tab" aria-selected="false" class="js-tab h-10 rounded-[10px] border border-secondary bg-white px-4 text-sm font-medium text-muted transition hover:bg-secondary/20">Semua Jobdesk Kepanitiaan — Mode Lihat (86)</button>
                </div>

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <label class="relative block">
                        <span class="sr-only">Cari tugas</span>
                        <input type="search" placeholder="Cari tugas..."
                               class="h-10 w-56 rounded-[10px] border border-secondary bg-white pl-9 pr-3 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-[3px] focus:ring-secondary/35 md:w-72">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><?= icon('search', 'h-4 w-4') ?></span>
                    </label>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach (['Semua', 'Belum dimulai', 'Sedang dikerjakan', 'Tertunda', 'Selesai'] as $i => $filter): ?>
                            <button type="button" class="js-chip h-8 rounded-full border px-3 text-xs font-semibold transition <?= $i === 0 ? 'border-primary bg-primary text-white' : 'border-secondary bg-white text-muted hover:bg-secondary/20' ?>"><?= e($filter) ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <?php foreach ($anggotaTasks as $task): ?>
                        <article class="rounded-2xl bg-white p-5 shadow-card">
                            <div class="mb-3 flex flex-wrap items-center gap-2">
                                <?= chip($task['divisi'], 'secondary') ?>
                                <?= chip($task['role'], 'primary') ?>
                                <?= priorityChip($task['priority']) ?>
                                <span class="ml-auto flex items-center gap-1 text-[11px] text-muted"><?= icon('clock', 'h-3.5 w-3.5') ?> <?= e($task['deadline']) ?></span>
                            </div>
                            <h2 class="text-lg font-semibold text-ink"><?= e($task['title']) ?></h2>
                            <p class="mt-1.5 text-sm leading-relaxed text-muted"><?= e($task['desc']) ?></p>
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                <div class="flex items-center gap-2">
                                    <?= select([$task['status'], 'Belum dimulai', 'Sedang dikerjakan', 'Tertunda', 'Selesai'], 'h-9 rounded-[10px] border border-secondary bg-white px-2.5 text-xs font-medium text-ink') ?>
                                    <button type="button" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-accent px-3 text-xs font-bold text-primary transition hover:bg-[#F5BE58]">
                                        <?= icon('save', 'h-3.5 w-3.5') ?> Simpan Progres
                                    </button>
                                </div>
                                <a href="riwayat.php" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline">
                                    <?= icon('history', 'h-3.5 w-3.5') ?> Lihat Riwayat
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Banner baca-saja -->
                <div class="mt-6 rounded-2xl bg-white p-5 shadow-card">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
                        <p class="flex items-center gap-2 text-sm font-medium text-ink">
                            <?= icon('info', 'h-4 w-4 text-primary') ?> Mode Baca-Saja: Anda dapat memantau progres seluruh divisi
                        </p>
                        <a href="jobdesk.php" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline">
                            <?= icon('eye', 'h-3.5 w-3.5') ?> Buka daftar lengkap (86)
                        </a>
                    </div>
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                        <?php
                        foreach ($previews as [$title, $divisi, $status, $tone]): ?>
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

<script>
    // Sidebar mobile (smooth 200ms slide — FigCraft interaction)
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const button = document.getElementById('sidebarToggle');
        const isOpen = !sidebar.classList.contains('-translate-x-full');

        sidebar.classList.toggle('-translate-x-full', isOpen);
        backdrop.classList.toggle('hidden', isOpen);
        button.setAttribute('aria-expanded', String(!isOpen));
    }

    // Filter chip: aktif satu per grup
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
        });
    });

    // Tab: aktif satu per grup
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
        });
    });

    // Tutup panel/modal
    document.querySelectorAll('.js-close').forEach(function (button) {
        button.addEventListener('click', function () {
            const card = button.closest('aside');
            if (card) card.classList.add('hidden');
        });
    });
</script>
</body>
