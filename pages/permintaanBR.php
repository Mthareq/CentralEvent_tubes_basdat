<?php
/**
 * Halaman Permintaan Barang — tiga tampilan berdasarkan role (FRONTEND SAJA).
 *
 * Layer FigCraft:
 *  admin   -> Permintaan Barang (Admin)
 *  ketua   -> Permintaan Barang (Ketua Divisi)
 *  anggota -> Permintaan Barang (Anggota)
 *
 * Data di bawah masih kosong; nanti diisi function/func_permintaanBR.php.
 */

$pageTitle = 'Permintaan Barang';

/* ---------------------------------------------------------------------------
 * Role & data (kosong — akan disediakan oleh function/func_permintaanBR.php)
 * ------------------------------------------------------------------------- */
$role = 'ketua';

$adminStatusKpis = []; // ['label', 'value', 'tone', 'icon']
$adminRequests   = []; // ['kode', 'tanggal', 'divisi', 'pembuat', 'ringkasan', 'catatan', 'status']
$adminDetailItems = []; // ['nama', 'sumber', 'jumlah', 'catatan']

$ketuaRequests = []; // ['kode', 'tanggal', 'oleh' => [], 'items' => [], 'catatan', 'status']
$ketuaFormItems = []; // ['sumber', 'nama', 'jumlah', 'satuan', 'catatan']

$anggotaDraftItems = []; // ['sumber', 'barang', 'jumlah', 'satuan', 'catatan']
$anggotaRequests   = []; // ['kode', 'status', 'meta', 'items' => [], 'catatan']

// Fallback agar metrik admin tetap tampil dengan nilai 0 saat data belum ada.
if (empty($adminStatusKpis)) {
    $adminStatusKpis = [
        ['label' => 'Menunggu Verifikasi', 'value' => 0, 'tone' => 'accent',    'icon' => 'clock'],
        ['label' => 'Sedang Diproses',     'value' => 0, 'tone' => 'primary',   'icon' => 'box'],
        ['label' => 'Terpenuhi',           'value' => 0, 'tone' => 'secondary', 'icon' => 'check'],
        ['label' => 'Ditolak',             'value' => 0, 'tone' => 'danger',    'icon' => 'x'],
    ];
}

function requestStatusChip(string $status): string
{
    $tone = match ($status) {
        'Menunggu'  => 'accent',
        'Diproses'  => 'primary',
        'Terpenuhi' => 'success',
        'Ditolak'   => 'danger',
        default     => 'secondary',
    };

    return chip($status, $tone);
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
                ADMIN — Permintaan Barang (Admin)
                ============================================================ -->
            <section class="px-6 pb-10">

                <!-- Ringkasan status -->
                <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <?php foreach ($adminStatusKpis as $kpi): ?>
                        <div class="rounded-2xl border border-secondary/50 bg-white p-5 shadow-card">
                            <div class="flex items-start justify-between gap-3">
                                <p class="text-sm font-medium text-muted"><?= e($kpi['label']) ?></p>
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-[10px] <?= $kpi['tone'] === 'accent' ? 'bg-accent text-primary' : ($kpi['tone'] === 'danger' ? 'bg-red-50 text-red-500' : 'bg-primary text-white') ?>">
                                    <?= icon($kpi['icon'] ?? 'box', 'h-5 w-5') ?>
                                </span>
                            </div>
                            <p class="mt-4 text-4xl font-bold text-primary"><?= e($kpi['value']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Filter -->
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter status">
                        <?php foreach (['Semua', 'Menunggu', 'Diproses', 'Terpenuhi', 'Ditolak'] as $i => $filter): ?>
                            <button type="button" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" class="js-tab h-8 rounded-full border px-3 text-xs font-semibold transition <?= $i === 0 ? 'border-primary bg-primary text-white' : 'border-secondary bg-white text-muted hover:bg-secondary/20' ?>"><?= e($filter) ?></button>
                        <?php endforeach; ?>
                        <?= select(['Semua Divisi', 'Acara', 'Logistik', 'Humas', 'PDD'], 'h-8 rounded-full border border-primary bg-primary px-3 text-xs font-semibold text-white') ?>
                    </div>
                    <button type="button" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-accent px-3 text-xs font-bold text-primary transition hover:bg-[#F5BE58]">
                        <?= icon('plus', 'h-3.5 w-3.5') ?> Buat Permintaan Baru
                    </button>
                </div>

                <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
                    <!-- Tabel master -->
                    <div class="overflow-hidden rounded-2xl bg-white shadow-card">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[900px] text-left text-sm">
                                <thead>
                                    <tr class="border-b border-slate-100 bg-cream/60 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                        <th class="px-4 py-3">ID &amp; Tanggal</th>
                                        <th class="px-3 py-3">Divisi Pemohon</th>
                                        <th class="px-3 py-3">Pembuat Pengajuan</th>
                                        <th class="px-3 py-3">Ringkasan Item</th>
                                        <th class="px-3 py-3">Catatan Tambahan</th>
                                        <th class="px-3 py-3">Status Pemrosesan</th>
                                        <th class="px-4 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php foreach ($adminRequests as $row): ?>
                                        <tr class="transition hover:bg-cream/50">
                                            <td class="whitespace-nowrap px-4 py-4">
                                                <p class="font-semibold text-ink"><?= e($row['kode']) ?></p>
                                                <p class="mt-0.5 text-[11px] text-muted"><?= e($row['tanggal']) ?></p>
                                            </td>
                                            <td class="px-3 py-4"><?= chip($row['divisi'], 'secondary') ?></td>
                                            <td class="px-3 py-4 text-muted"><?= e($row['pembuat']) ?></td>
                                            <td class="px-3 py-4 text-xs text-muted"><?= e($row['ringkasan']) ?></td>
                                            <td class="px-3 py-4 text-xs text-muted"><?= e($row['catatan']) ?></td>
                                            <td class="px-3 py-4"><?= requestStatusChip($row['status']) ?></td>
                                            <td class="px-4 py-4">
                                                <div class="flex items-center justify-end gap-1.5">
                                                    <button type="button" class="js-detail rounded-[10px] border border-secondary px-2.5 py-1.5 text-[11px] font-semibold text-primary transition hover:bg-secondary/25">Detail Rincian</button>
                                                    <a href="riwayat.php" class="rounded-[10px] px-2 py-1.5 text-[11px] font-semibold text-muted transition hover:bg-cream">Riwayat</a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($adminRequests)): ?>
                                        <tr><td colspan="7" class="px-4 py-8 text-center text-sm text-muted">Belum ada permintaan barang.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Panel rincian -->
                    <aside id="detailPanel" class="h-fit rounded-2xl bg-white shadow-card">
                        <div class="border-b border-slate-100 px-5 py-4">
                            <h2 class="text-base font-semibold text-ink">Rincian Barang Diminta</h2>
                            <p class="mt-0.5 text-xs text-muted">REQ-2026-041 • Acara</p>
                        </div>
                        <div class="px-5 py-4">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="border-b border-slate-100 text-[10px] font-semibold uppercase tracking-wide text-muted">
                                        <th class="py-2">Nama Barang</th>
                                        <th class="py-2">Sumber</th>
                                        <th class="py-2">Jumlah</th>
                                        <th class="py-2">Catatan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php foreach ($adminDetailItems as $item): ?>
                                        <tr>
                                            <td class="py-2.5 font-medium text-ink"><?= e($item['nama']) ?></td>
                                            <td class="py-2.5 text-muted"><?= e($item['sumber']) ?></td>
                                            <td class="whitespace-nowrap py-2.5 text-muted"><?= e($item['jumlah']) ?></td>
                                            <td class="py-2.5 text-muted"><?= e($item['catatan']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="flex justify-end gap-2 border-t border-slate-100 px-5 py-4">
                            <button type="button" class="h-9 rounded-[10px] border border-red-200 px-4 text-xs font-semibold text-red-600 transition hover:bg-red-50">Tolak</button>
                            <button type="button" class="h-9 rounded-[10px] bg-accent px-4 text-xs font-bold text-primary transition hover:bg-[#F5BE58]">Setujui &amp; Penuhi</button>
                        </div>
                    </aside>
                </div>
            </section>

        <?php elseif ($role === 'ketua'): ?>
            <!-- ============================================================
                 KETUA DIVISI — Permintaan Barang (Ketua Divisi)
                 ============================================================ -->
            <section class="px-6 pb-10">

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-2" role="tablist" aria-label="Tampilan pengajuan">
                        <button type="button" role="tab" aria-selected="true" class="js-tab h-9 rounded-[10px] bg-primary px-4 text-xs font-semibold text-white">Pengajuan Divisi Acara (7)</button>
                        <button type="button" role="tab" aria-selected="false" class="js-tab h-9 rounded-[10px] border border-secondary bg-white px-4 text-xs font-medium text-muted transition hover:bg-secondary/20">Semua Pengajuan Kepanitiaan — Mode Lihat (23)</button>
                    </div>
                    <button type="button" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-accent px-3 text-xs font-bold text-primary transition hover:bg-[#F5BE58]">
                        <?= icon('plus', 'h-3.5 w-3.5') ?> Ajukan Permintaan Barang
                    </button>
                </div>

                <div class="overflow-hidden rounded-2xl bg-white shadow-card">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[880px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-100 bg-cream/60 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                    <th class="px-4 py-3">Kode &amp; Tanggal</th>
                                    <th class="px-3 py-3">Diajukan Oleh</th>
                                    <th class="px-3 py-3">Daftar Rincian Item</th>
                                    <th class="px-3 py-3">Catatan Kebutuhan</th>
                                    <th class="px-3 py-3">Status</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($ketuaRequests as $row): ?>
                                    <tr class="transition hover:bg-cream/50">
                                        <td class="whitespace-nowrap px-4 py-4">
                                            <p class="font-semibold text-ink"><?= e($row['kode']) ?></p>
                                            <p class="mt-0.5 text-[11px] text-muted"><?= e($row['tanggal']) ?></p>
                                        </td>
                                        <td class="px-3 py-4">
                                            <?php foreach ($row['oleh'] as $person): ?>
                                                <p class="text-xs text-muted"><?= e($person) ?></p>
                                            <?php endforeach; ?>
                                        </td>
                                        <td class="px-3 py-4">
                                            <?php foreach ($row['items'] as $item): ?>
                                                <?= chip($item, 'secondary') ?>
                                            <?php endforeach; ?>
                                        </td>
                                        <td class="px-3 py-4 text-xs text-muted"><?= e($row['catatan']) ?></td>
                                        <td class="px-3 py-4"><?= requestStatusChip($row['status']) ?></td>
                                        <td class="px-4 py-4 text-right">
                                            <button type="button" class="rounded-[10px] border border-secondary px-2.5 py-1.5 text-[11px] font-semibold text-primary transition hover:bg-secondary/25">Lihat Detail / Log</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($ketuaRequests)): ?>
                                    <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-muted">Belum ada pengajuan divisi.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Form pengajuan -->
                <form class="mt-5 rounded-2xl bg-white p-5 shadow-card">
                    <div class="mb-4 flex flex-wrap items-center gap-2">
                        <h2 class="text-base font-semibold text-ink">Form Pengajuan Kebutuhan Logistik</h2>
                        <?= chip('Preview Modal Multi-Item', 'muted') ?>
                    </div>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-semibold text-ink">Divisi Pemohon</span>
                            <?= select(['Divisi Acara'], 'h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink') ?>
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-semibold text-ink">Catatan Umum Pengajuan</span>
                            <textarea rows="2" class="w-full rounded-[10px] border border-secondary bg-white px-3 py-2 text-sm text-ink" placeholder="Kebutuhan perlengkapan panggung dan komunikasi tim Acara..."></textarea>
                        </label>
                    </div>

                    <div class="mt-5 mb-3 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-ink">Daftar Barang yang Diajukan</h3>
                        <button type="button" class="text-xs font-semibold text-primary hover:underline">+ Tambah Baris Barang</button>
                    </div>
                    <div class="space-y-3">
                        <?php foreach ($ketuaFormItems as $item): ?>
                            <div class="grid grid-cols-1 gap-3 rounded-xl border border-slate-100 p-3 md:grid-cols-5">
                                <label class="block">
                                    <span class="mb-1 block text-[11px] font-semibold text-muted">Sumber Barang</span>
                                    <?= select([$item['sumber']], 'h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink') ?>
                                </label>
                                <label class="block md:col-span-2">
                                    <span class="mb-1 block text-[11px] font-semibold text-muted">Nama / Barang Inventaris</span>
                                    <input type="text" value="<?= e($item['nama']) ?>" class="h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                                </label>
                                <label class="block">
                                    <span class="mb-1 block text-[11px] font-semibold text-muted">Jumlah &amp; Satuan</span>
                                    <div class="flex gap-2">
                                        <input type="number" value="<?= e($item['jumlah']) ?>" class="h-9 w-16 rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                                        <input type="text" value="<?= e($item['satuan']) ?>" class="h-9 w-20 rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                                    </div>
                                </label>
                                <label class="block">
                                    <span class="mb-1 block text-[11px] font-semibold text-muted">Catatan Item</span>
                                    <input type="text" value="<?= e($item['catatan']) ?>" class="h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" class="h-9 rounded-[10px] border border-secondary px-4 text-xs font-semibold text-muted transition hover:bg-cream">Batal</button>
                        <button type="button" class="h-9 rounded-[10px] bg-accent px-4 text-xs font-bold text-primary transition hover:bg-[#F5BE58]">Kirim Pengajuan</button>
                    </div>
                </form>
            </section>

        <?php else: ?>
            <!-- ============================================================
                 ANGGOTA — Permintaan Barang (Anggota)
                 ============================================================ -->
            <section class="px-6 pb-10">

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-2" role="tablist" aria-label="Tampilan pengajuan barang">
                        <button type="button" role="tab" aria-selected="true" class="js-tab h-9 rounded-[10px] bg-primary px-4 text-xs font-semibold text-white">Pengajuan Saya &amp; Divisi (7)</button>
                        <button type="button" role="tab" aria-selected="false" class="js-tab h-9 rounded-[10px] border border-secondary bg-white px-4 text-xs font-medium text-muted transition hover:bg-secondary/20">Semua Pengajuan — Mode Lihat (23)</button>
                    </div>
                    <button type="button" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-accent px-3 text-xs font-bold text-primary transition hover:bg-[#F5BE58]">
                        <?= icon('plus', 'h-3.5 w-3.5') ?> Ajukan Permintaan Barang
                    </button>
                </div>

                <!-- Builder multi-item -->
                <div class="mb-5 rounded-2xl bg-white p-5 shadow-card">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base font-semibold text-ink">Buat Pengajuan Barang Baru (Multi-Item)</h2>
                            <?= chip('Divisi Acara', 'secondary') ?>
                        </div>
                        <p class="text-xs text-muted"><?= count($anggotaDraftItems) ?> item dalam draf</p>
                    </div>

                    <div class="space-y-3">
                        <?php foreach ($anggotaDraftItems as $item): ?>
                            <div class="grid grid-cols-1 gap-3 rounded-xl border border-slate-100 p-3 md:grid-cols-5">
                                <label class="block">
                                    <span class="mb-1 block text-[11px] font-semibold text-muted">Sumber Barang</span>
                                    <?= select([$item['sumber']], 'h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink') ?>
                                </label>
                                <label class="block md:col-span-2">
                                    <span class="mb-1 block text-[11px] font-semibold text-muted">Pilih / Nama Barang</span>
                                    <input type="text" value="<?= e($item['barang']) ?>" class="h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                                </label>
                                <label class="block">
                                    <span class="mb-1 block text-[11px] font-semibold text-muted">Jumlah &amp; Satuan</span>
                                    <div class="flex gap-2">
                                        <input type="number" value="<?= e($item['jumlah']) ?>" class="h-9 w-16 rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                                        <input type="text" value="<?= e($item['satuan']) ?>" class="h-9 w-20 rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                                    </div>
                                </label>
                                <label class="block">
                                    <span class="mb-1 block text-[11px] font-semibold text-muted">Catatan Item</span>
                                    <input type="text" value="<?= e($item['catatan']) ?>" class="h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-4 flex flex-wrap items-end justify-between gap-3">
                        <button type="button" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] border border-secondary px-3 text-xs font-semibold text-primary transition hover:bg-secondary/25">
                            <?= icon('plus', 'h-3.5 w-3.5') ?> Tambah Item Lain
                        </button>
                        <label class="block w-full max-w-xl">
                            <span class="mb-1.5 block text-xs font-semibold text-ink">Catatan Umum Kebutuhan</span>
                            <textarea rows="2" class="w-full rounded-[10px] border border-secondary bg-white px-3 py-2 text-sm text-ink" placeholder="Dibutuhkan sebelum gladi resik..."></textarea>
                        </label>
                        <button type="button" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-primary px-4 text-xs font-semibold text-white transition hover:bg-[#1A5170]">
                            <?= icon('box', 'h-3.5 w-3.5') ?> Ajukan Permintaan
                        </button>
                    </div>
                </div>

                <!-- Riwayat -->
                <div class="rounded-2xl bg-white p-5 shadow-card">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-base font-semibold text-ink">Riwayat Pengajuan Saya &amp; Divisi</h2>
                        <p class="text-xs text-muted">Menampilkan <?= count($anggotaRequests) ?> pengajuan terbaru</p>
                    </div>
                    <div class="space-y-3">
                        <?php foreach ($anggotaRequests as $row): ?>
                            <article class="rounded-xl border border-slate-100 p-4">
                                <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-semibold text-ink"><?= e($row['kode']) ?></span>
                                        <?= requestStatusChip($row['status']) ?>
                                    </div>
                                    <p class="text-[11px] text-muted"><?= e($row['meta']) ?></p>
                                </div>
                                <div class="mb-2 flex flex-wrap gap-1.5">
                                    <?php foreach ($row['items'] as $item): ?>
                                        <?= chip($item, 'secondary') ?>
                                    <?php endforeach; ?>
                                </div>
                                <p class="text-xs leading-relaxed text-muted"><?= e($row['catatan']) ?></p>
                                <div class="mt-3 text-right">
                                    <button type="button" class="text-xs font-semibold text-primary hover:underline">Detail &amp; Riwayat Status</button>
                                </div>
                            </article>
                        <?php endforeach; ?>
                        <?php if (empty($anggotaRequests)): ?>
                            <p class="py-6 text-center text-sm text-muted">Belum ada pengajuan.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </section>
</main>

<script>
    // Sidebar mobile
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

    // Tab / filter aktif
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
</script>
</body>
