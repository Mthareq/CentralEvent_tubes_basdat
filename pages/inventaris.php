<?php
/**
 * Halaman Inventaris — tiga tampilan berdasarkan role (FRONTEND SAJA).
 *
 * Layer FigCraft:
 *  admin   -> Manajemen Inventaris (Admin)
 *  ketua   -> Katalog Inventaris (Ketua Divisi)
 *  anggota -> Daftar Inventaris (Anggota)
 *
 * Data masih kosong; nanti diisi function/func_inventaris.php.
 */

$pageTitle = 'Inventaris';

/* ---------------------------------------------------------------------------
 * Role & data (kosong — akan disediakan oleh function/func_inventaris.php)
 * ------------------------------------------------------------------------- */
$role = 'ketua';

$adminMetrics = []; // ['label', 'value', 'tone', 'icon']
$adminItems   = []; // ['kode', 'nama', 'stok', 'satuan', 'kondisi', 'terpakai']

$ketuaItems   = []; // ['kode', 'nama', 'kategori', 'stok', 'satuan', 'kondisi', 'aksi']
$anggotaItems = []; // ['kode', 'nama', 'kategori', 'stok', 'satuan', 'kondisi', 'aksi']

// Fallback agar metrik admin tetap tampil dengan nilai 0 saat data belum ada.
if (empty($adminMetrics)) {
    $adminMetrics = [
        ['label' => 'Total Jenis Barang',        'value' => 0, 'tone' => 'primary',   'icon' => 'box'],
        ['label' => 'Kondisi Baik',              'value' => 0, 'tone' => 'secondary', 'icon' => 'check'],
        ['label' => 'Kondisi Rusak / Perlu Cek', 'value' => 0, 'tone' => 'accent',    'icon' => 'info'],
    ];
}

function conditionChip(string $kondisi): string
{
    return chip($kondisi, $kondisi === 'Baik' ? 'success' : 'danger');
}


require_once __DIR__ . '/../includes/header.php';
?>
<!-- ==================== SIDEBAR ==================== -->
<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<!-- ==================== MAIN ==================== -->
<main class="relative min-h-screen bg-cream lg:pl-[280px]">
    <section class="overflow-y-auto pt-6">

        <?php if ($role === 'admin'): ?>
            <!-- ============================================================
                 ADMIN — Manajemen Inventaris (Admin)
                 ============================================================ -->
            <section class="px-6 pb-10">

                <!-- Metrik -->
                <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach ($adminMetrics as $metric): ?>
                        <div class="rounded-2xl border border-secondary/50 bg-white p-5 shadow-card">
                            <div class="flex items-start justify-between gap-3">
                                <p class="text-sm font-medium text-muted"><?= e($metric['label']) ?></p>
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-[10px] <?= $metric['tone'] === 'accent' ? 'bg-accent text-primary' : 'bg-primary text-white' ?>">
                                    <?= icon($metric['icon'] ?? 'box', 'h-5 w-5') ?>
                                </span>
                            </div>
                            <p class="mt-4 text-4xl font-bold text-primary"><?= e($metric['value']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Filter -->
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter kondisi">
                        <?php foreach (['Semua Kondisi', 'Baik', 'Rusak', 'Stok Menipis'] as $i => $filter): ?>
                            <button type="button" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" class="js-tab h-8 rounded-full border px-3 text-xs font-semibold transition <?= $i === 0 ? 'border-primary bg-primary text-white' : 'border-secondary bg-white text-muted hover:bg-secondary/20' ?>"><?= e($filter) ?></button>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-accent px-3 text-xs font-bold text-primary transition hover:bg-[#F5BE58]">
                        <?= icon('plus', 'h-3.5 w-3.5') ?> Tambah Barang Inventaris
                    </button>
                </div>

                <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
                    <!-- Tabel inventaris -->
                    <div class="overflow-hidden rounded-2xl bg-white shadow-card">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[720px] text-left text-sm">
                                <thead>
                                    <tr class="border-b border-slate-100 bg-cream/60 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                        <th class="px-4 py-3">Kode &amp; Nama Barang</th>
                                        <th class="px-3 py-3">Stok Tersedia</th>
                                        <th class="px-3 py-3">Satuan</th>
                                        <th class="px-3 py-3">Kondisi</th>
                                        <th class="px-3 py-3">Terpakai</th>
                                        <th class="px-4 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php foreach ($adminItems as $item): ?>
                                        <tr class="transition hover:bg-cream/50">
                                            <td class="px-4 py-4">
                                                <p class="font-semibold text-ink"><?= e($item['nama']) ?></p>
                                                <p class="mt-0.5 text-[11px] text-muted"><?= e($item['kode']) ?></p>
                                            </td>
                                            <td class="px-3 py-4">
                                                <div class="inline-flex items-center gap-2 rounded-[10px] border border-secondary px-2 py-1">
                                                    <button type="button" class="text-xs font-bold text-primary" aria-label="Kurangi stok">−</button>
                                                    <span class="min-w-[24px] text-center text-sm font-semibold text-ink"><?= e($item['stok']) ?></span>
                                                    <button type="button" class="text-xs font-bold text-primary" aria-label="Tambah stok">+</button>
                                                </div>
                                            </td>
                                            <td class="px-3 py-4 text-muted"><?= e($item['satuan']) ?></td>
                                            <td class="px-3 py-4"><?= conditionChip($item['kondisi']) ?></td>
                                            <td class="px-3 py-4 text-xs text-muted"><?= e($item['terpakai']) ?></td>
                                            <td class="px-4 py-4">
                                                <div class="flex items-center justify-end gap-1.5">
                                                    <button type="button" class="rounded-[10px] border border-secondary px-2.5 py-1.5 text-[11px] font-semibold text-primary transition hover:bg-secondary/25">Edit</button>
                                                    <button type="button" class="rounded-[10px] px-2 py-1.5 text-[11px] font-semibold text-red-500 transition hover:bg-red-50">Hapus</button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($adminItems)): ?>
                                        <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-muted">Belum ada barang inventaris.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Form tambah/edit -->
                    <aside class="h-fit rounded-2xl bg-white shadow-card">
                        <div class="border-b border-slate-100 px-5 py-4">
                            <h2 class="text-base font-semibold text-ink">Tambah / Edit Barang</h2>
                        </div>
                        <div class="space-y-4 px-5 py-5">
                            <label class="block">
                                <span class="mb-1.5 block text-xs font-semibold text-ink">Nama Barang</span>
                                <input type="text" class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink" placeholder="Nama barang">
                            </label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="block">
                                    <span class="mb-1.5 block text-xs font-semibold text-ink">Jumlah Stok</span>
                                    <input type="number" class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink" placeholder="0">
                                </label>
                                <label class="block">
                                    <span class="mb-1.5 block text-xs font-semibold text-ink">Satuan</span>
                                    <?= select(['Pcs', 'Unit', 'Box', 'Meter', 'Pack'], 'h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink') ?>
                                </label>
                            </div>
                            <fieldset>
                                <legend class="mb-1.5 text-xs font-semibold text-ink">Kondisi Barang</legend>
                                <div class="flex gap-4">
                                    <label class="flex items-center gap-2 text-sm text-muted"><input type="radio" name="kondisi" checked class="accent-primary"> Baik</label>
                                    <label class="flex items-center gap-2 text-sm text-muted"><input type="radio" name="kondisi" class="accent-primary"> Rusak</label>
                                </div>
                            </fieldset>
                            <button type="button" class="h-10 w-full rounded-[10px] bg-primary text-sm font-semibold text-white transition hover:bg-[#1A5170]">Simpan Barang</button>
                        </div>
                    </aside>
                </div>
            </section>

        <?php elseif ($role === 'ketua'): ?>
            <!-- ============================================================
                 KETUA DIVISI — Katalog Inventaris (Ketua Divisi)
                 ============================================================ -->
            <section class="px-6 pb-10">

                <div class="mb-5 flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-white p-5 shadow-card">
                    <div class="max-w-2xl">
                        <h2 class="text-base font-semibold text-ink">Ketersediaan Stok Logistik Real-Time</h2>
                        <p class="mt-1 text-sm leading-relaxed text-muted">Pantau jumlah stok dan kondisi perlengkapan kepanitiaan secara langsung sebelum menyusun kebutuhan Divisi Acara.</p>
                    </div>
                    <button type="button" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-accent px-3 text-xs font-bold text-primary transition hover:bg-[#F5BE58]">
                        <?= icon('plus', 'h-3.5 w-3.5') ?> Ajukan Permintaan Barang
                    </button>
                </div>

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <label class="relative block">
                            <span class="sr-only">Filter nama barang</span>
                            <input type="search" placeholder="Filter nama barang..."
                                   class="h-9 w-52 rounded-[10px] border border-secondary bg-white pl-9 pr-3 text-xs text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-[3px] focus:ring-secondary/35">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><?= icon('search', 'h-3.5 w-3.5') ?></span>
                        </label>
                        <?php foreach (['Semua (32)', 'Tersedia & Baik (29)', 'Rusak (3)'] as $i => $filter): ?>
                            <button type="button" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" class="js-tab h-8 rounded-full border px-3 text-xs font-semibold transition <?= $i === 0 ? 'border-primary bg-primary text-white' : 'border-secondary bg-white text-muted hover:bg-secondary/20' ?>"><?= e($filter) ?></button>
                        <?php endforeach; ?>
                    </div>
                    <?= select(['Urutkan: Stok Terbanyak', 'Nama Barang', 'Kondisi'], 'h-9 rounded-[10px] border border-secondary bg-white px-3 text-xs font-medium text-ink') ?>
                </div>

                <div class="overflow-hidden rounded-2xl bg-white shadow-card">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[780px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-100 bg-cream/60 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                    <th class="px-4 py-3">No</th>
                                    <th class="px-3 py-3">Nama Barang</th>
                                    <th class="px-3 py-3">Jumlah Stok Tersedia</th>
                                    <th class="px-3 py-3">Satuan</th>
                                    <th class="px-3 py-3">Kondisi</th>
                                    <th class="px-4 py-3 text-right">Aksi Cepat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($ketuaItems as $i => $item): ?>
                                    <tr class="transition hover:bg-cream/50">
                                        <td class="px-4 py-4 text-xs text-muted"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></td>
                                        <td class="px-3 py-4">
                                            <p class="font-semibold text-ink"><?= e($item['nama']) ?></p>
                                            <p class="mt-0.5 text-[11px] text-muted"><?= e($item['kode']) ?> • <?= e($item['kategori']) ?></p>
                                        </td>
                                        <td class="px-3 py-4 font-semibold text-ink"><?= e($item['stok']) ?></td>
                                        <td class="px-3 py-4 text-muted"><?= e($item['satuan']) ?></td>
                                        <td class="px-3 py-4"><?= conditionChip($item['kondisi']) ?></td>
                                        <td class="px-4 py-4 text-right">
                                            <?= chip($item['aksi'], $item['aksi'] === 'Pilih untuk Permintaan' ? 'primary' : ($item['aksi'] === 'Stok Habis' ? 'muted' : 'danger')) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($ketuaItems)): ?>
                                    <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-muted">Belum ada barang di katalog.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

        <?php else: ?>
            <!-- ============================================================
                 ANGGOTA — Daftar Inventaris (Anggota)
                 ============================================================ -->
            <section class="px-6 pb-10">

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-5 shadow-card">
                    <div>
                        <h2 class="text-base font-semibold text-ink">Mode Lihat Katalog • 29 Barang Kondisi Baik</h2>
                        <p class="mt-1 text-xs text-muted">Anda dapat melihat stok dan mengajukan barang untuk keperluan divisi.</p>
                    </div>
                    <button type="button" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-accent px-3 text-xs font-bold text-primary transition hover:bg-[#F5BE58]">
                        <?= icon('plus', 'h-3.5 w-3.5') ?> Ajukan Permintaan Barang
                    </button>
                </div>

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <label class="relative block">
                        <span class="sr-only">Cari barang</span>
                        <input type="search" placeholder="Cari nama barang atau satuan..."
                               class="h-9 w-64 rounded-[10px] border border-secondary bg-white pl-9 pr-3 text-xs text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-[3px] focus:ring-secondary/35">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><?= icon('search', 'h-3.5 w-3.5') ?></span>
                    </label>
                    <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter kondisi">
                        <?php foreach (['Semua', 'Kondisi Baik', 'Kondisi Rusak'] as $i => $filter): ?>
                            <button type="button" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" class="js-tab h-8 rounded-full border px-3 text-xs font-semibold transition <?= $i === 0 ? 'border-primary bg-primary text-white' : 'border-secondary bg-white text-muted hover:bg-secondary/20' ?>"><?= e($filter) ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl bg-white shadow-card">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[760px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-100 bg-cream/60 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                    <th class="px-4 py-3">Nama Barang</th>
                                    <th class="px-3 py-3">Stok Tersedia</th>
                                    <th class="px-3 py-3">Satuan</th>
                                    <th class="px-3 py-3">Kondisi</th>
                                    <th class="px-4 py-3 text-right">Aksi Cepat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($anggotaItems as $item): ?>
                                    <tr class="transition hover:bg-cream/50">
                                        <td class="px-4 py-4">
                                            <p class="font-semibold text-ink"><?= e($item['nama']) ?></p>
                                            <p class="mt-0.5 text-[11px] text-muted"><?= e($item['kode']) ?> • <?= e($item['kategori']) ?></p>
                                        </td>
                                        <td class="px-3 py-4 font-semibold text-ink"><?= e($item['stok']) ?></td>
                                        <td class="px-3 py-4 text-muted"><?= e($item['satuan']) ?></td>
                                        <td class="px-3 py-4"><?= conditionChip($item['kondisi']) ?></td>
                                        <td class="px-4 py-4 text-right">
                                            <?= chip($item['aksi'], $item['aksi'] === 'Stok Kosong' ? 'muted' : 'primary') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($anggotaItems)): ?>
                                    <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-muted">Belum ada barang yang tersedia.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-accent bg-white p-5 shadow-card">
                    <div class="max-w-2xl">
                        <h3 class="text-sm font-semibold text-ink">Barang yang dibutuhkan belum ada di katalog?</h3>
                        <p class="mt-1 text-xs leading-relaxed text-muted">Jika perlengkapan belum terdaftar di inventaris kepanitiaan, Anda tetap dapat mengajukannya sebagai Barang Non-Inventaris.</p>
                    </div>
                    <a href="permintaanBR.php" class="inline-flex h-9 items-center rounded-[10px] border border-primary px-4 text-xs font-semibold text-primary transition hover:bg-secondary/25">Buka Permintaan Barang</a>
                </div>
            </section>
        <?php endif; ?>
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
