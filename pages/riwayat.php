<?php
/**
 * Halaman Riwayat Aktivitas & Audit Trail (FRONTEND SAJA).
 *
 * Sumber desain: FigCraft "Riwayat Aktivitas & Audit Trail Admin" (id 4018).
 * Header dan sidebar diambil apa adanya dari includes/header.php dan
 * includes/sidebar.php -- file tersebut tidak diubah.
 *
 * Data di bawah kosong; nanti diisi dari folder function/.
 */

$pageTitle = 'Riwayat Aktivitas';
$role      = 'admin'; // sesuai desain yang dipakai; header menentukan tampilannya

/* ---------------------------------------------------------------------------
 * Data (kosong — akan disediakan oleh function/func_riwayat.php)
 * ------------------------------------------------------------------------- */
$ringkasan = [
    'semua'     => 0,
    'jobdesk'   => 0,
    'permintaan'=> 0,
];

// Setiap entri: ['waktu', 'inisial', 'nama', 'divisi', 'aktivitas',
//                'referensi', 'referensiTone', 'dari', 'ke']
$dataAktivitas = [];

// ['dari', 'sampai', 'total', 'halamanAktif', 'totalHalaman']
$paginasi = [];

require_once __DIR__ . '/../includes/header.php';
?>
<!-- ==================== SIDEBAR ==================== -->
<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<!-- ==================== MAIN ==================== -->
<main class="relative min-h-screen bg-cream lg:pl-[280px]">
    <section class="overflow-y-auto pt-6">

        <section class="px-6 pb-10">

            <!-- Tab, pencarian, dan filter -->
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-4 shadow-card">
                <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter jenis aktivitas">
                    <?php foreach ([
                        ['Semua Aktivitas', $ringkasan['semua'], true],
                        ['Perubahan Jobdesk', $ringkasan['jobdesk'], false],
                        ['Permintaan Barang', $ringkasan['permintaan'], false],
                    ] as $tab): ?>
                        <button type="button" role="tab" aria-selected="<?= $tab[2] ? 'true' : 'false' ?>"
                                class="js-tab border-b-2 pb-2 text-xs font-semibold transition <?= $tab[2] ? 'border-primary text-primary' : 'border-transparent text-muted hover:text-primary' ?>">
                            <?= e($tab[0]) ?> (<?= e($tab[1]) ?>)
                        </button>
                    <?php endforeach; ?>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <?= select(['Semua Divisi', 'Acara', 'Logistik', 'Humas', 'PDD'], 'h-9 rounded-[10px] border border-secondary bg-white px-3 text-xs font-medium text-ink') ?>
                    <?= select(['7 Hari Terakhir', '30 Hari Terakhir', 'Semua Waktu'], 'h-9 rounded-[10px] border border-secondary bg-white px-3 text-xs font-medium text-ink') ?>
                    <label class="relative block">
                        <span class="sr-only">Cari aktivitas atau nama panitia</span>
                        <input type="search" placeholder="Cari aktivitas atau nama panitia..."
                                class="h-9 w-56 rounded-[10px] border border-secondary bg-white pl-9 pr-3 text-xs text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-[3px] focus:ring-secondary/35">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><?= icon('search', 'h-3.5 w-3.5') ?></span>
                    </label>
                </div>
            </div>

            <!-- Daftar aktivitas -->
            <div class="overflow-hidden rounded-2xl border border-secondary/40 bg-white shadow-card">
                <?php if (empty($dataAktivitas)): ?>
                    <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                        <span class="mb-3 inline-flex h-12 w-12 items-center justify-center rounded-full bg-secondary/30 text-primary">
                            <?= icon('history', 'h-6 w-6') ?>
                        </span>
                        <p class="text-base font-semibold text-ink">Belum ada riwayat</p>
                        <p class="mt-1 text-sm text-muted">Belum ada aktivitas yang tercatat untuk saat ini.</p>
                    </div>
                <?php else: ?>
                    <ul class="divide-y divide-slate-100">
                        <?php foreach ($dataAktivitas as $item): ?>
                            <li class="flex flex-wrap items-start justify-between gap-3 px-5 py-4 transition hover:bg-cream/40">
                                <div class="flex min-w-0 flex-1 items-start gap-3">
                                    <div class="w-24 shrink-0 pt-0.5 text-[11px] text-muted"><?= e($item['waktu']) ?></div>
                                    <?= avatar($item['inisial'], 'h-8 w-8') ?>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-sm font-semibold text-ink"><?= e($item['nama']) ?></span>
                                            <?= chip($item['divisi'], 'secondary') ?>
                                        </div>
                                        <p class="mt-1 text-sm text-muted"><?= e($item['aktivitas']) ?></p>
                                        <div class="mt-2"><?= chip($item['referensi'], $item['referensiTone'] ?? 'primary') ?></div>
                                    </div>
                                </div>
                                <div class="flex shrink-0 flex-wrap items-center gap-1.5 pt-0.5">
                                    <?= chip($item['dari'], 'muted') ?>
                                    <span class="text-xs text-muted">→</span>
                                    <?= chip($item['ke'], 'success') ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if (!empty($dataAktivitas)): ?>
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-xs text-muted">
                    <p>
                        Menampilkan <?= e($paginasi['dari'] ?? 1) ?>–<?= e($paginasi['sampai'] ?? count($dataAktivitas)) ?>
                        dari <?= e($paginasi['total'] ?? count($dataAktivitas)) ?> catatan aktivitas
                    </p>
                    <nav class="flex items-center gap-1" aria-label="Pagination">
                        <button type="button" class="rounded-[10px] border border-secondary bg-white px-2.5 py-1.5 font-semibold text-muted transition hover:bg-secondary/25">Sebelumnya</button>
                        <?php for ($i = 1; $i <= (int) ($paginasi['totalHalaman'] ?? 1); $i++): ?>
                            <button type="button" aria-current="<?= $i === (int) ($paginasi['halamanAktif'] ?? 1) ? 'page' : 'false' ?>"
                                    class="rounded-[10px] px-2.5 py-1.5 font-semibold transition <?= $i === (int) ($paginasi['halamanAktif'] ?? 1) ? 'bg-primary text-white' : 'border border-secondary bg-white text-muted hover:bg-secondary/25' ?>"><?= $i ?></button>
                        <?php endfor; ?>
                        <button type="button" class="rounded-[10px] border border-secondary bg-white px-2.5 py-1.5 font-semibold text-muted transition hover:bg-secondary/25">Berikutnya</button>
                    </nav>
                </div>
            <?php endif; ?>
        </section>
    </section>
</main>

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

    document.getElementById('sidebarBackdrop').addEventListener('click', () => {
        if (!document.getElementById('sidebar').classList.contains('-translate-x-full')) toggleSidebar();
    });

    document.querySelectorAll('#sidebar nav a').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 1024 && !document.getElementById('sidebar').classList.contains('-translate-x-full')) toggleSidebar();
        });
    });

    // Tab aktif (underline)
    document.querySelectorAll('.js-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            tab.parentElement.querySelectorAll('.js-tab').forEach(function (other) {
                other.className = other.className
                    .replace('border-primary text-primary', 'border-transparent text-muted hover:text-primary');
                other.setAttribute('aria-selected', 'false');
            });
            tab.className = tab.className
                .replace('border-transparent text-muted hover:text-primary', 'border-primary text-primary');
            tab.setAttribute('aria-selected', 'true');
        });
    });
</script>
</body>
