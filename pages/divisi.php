<?php
/**
 * Halaman Manajemen Divisi Kepanitiaan (FRONTEND SAJA).
 *
 * Sumber desain: FigCraft "Manajemen Divisi Kepanitiaan" (id 4484).
 * Header dan sidebar diambil apa adanya dari includes/ -- tidak diubah.
 *
 * Data masih kosong; nanti diisi dari folder function/.
 */

$pageTitle   = 'Manajemen Divisi';

/* ---------------------------------------------------------------------------
 * Data (kosong — akan disediakan oleh function/func_divisi.php)
 * ------------------------------------------------------------------------- */
// Setiap entri: ['nama', 'deskripsi', 'totalAnggota', 'totalJobdesk']
$dataDivisi = [];
$totalDivisi = 0;

require_once __DIR__ . '/../includes/header.php';
?>
<!-- ==================== SIDEBAR ==================== -->
<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<!-- ==================== MAIN ==================== -->
<main class="relative min-h-screen bg-cream lg:pl-[280px]">
    <section class="overflow-y-auto pt-6">

        <section class="px-6 pb-10">

            <!-- Form tambah divisi -->
            <div class="mb-5 rounded-2xl border border-secondary/40 bg-white p-5 shadow-card">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-semibold text-primary">Tambah Divisi Baru</h2>
                    <p class="text-xs text-muted"><?= e($totalDivisi) ?> divisi aktif terdaftar</p>
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-[1fr_1fr_auto] md:items-end">
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold text-ink">Nama Divisi *</span>
                        <input type="text" class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink placeholder:text-muted" placeholder="Contoh: Acara, Logistik, Humas">
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold text-ink">Deskripsi Tugas Pokok</span>
                        <input type="text" class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink placeholder:text-muted" placeholder="Ringkasan tanggung jawab divisi">
                    </label>
                    <button type="button" class="inline-flex h-10 items-center gap-1.5 rounded-[10px] bg-accent px-4 text-sm font-bold text-primary transition hover:bg-[#F5BE58]">
                        <?= icon('plus', 'h-4 w-4') ?> Simpan Divisi
                    </button>
                </div>
            </div>

            <!-- Tabel divisi -->
            <div class="overflow-hidden rounded-2xl border border-secondary/40 bg-white shadow-card">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[820px] text-left text-sm">
                        <thead>
                            <tr class="bg-primary text-[11px] font-semibold uppercase tracking-wide text-white">
                                <th class="px-4 py-3">No</th>
                                <th class="px-3 py-3">Nama Divisi</th>
                                <th class="px-3 py-3">Deskripsi Tugas Pokok</th>
                                <th class="px-3 py-3">Total Anggota</th>
                                <th class="px-3 py-3">Total Jobdesk</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($dataDivisi as $i => $divisi): ?>
                                <tr class="transition hover:bg-cream/40">
                                    <td class="px-4 py-4 text-xs text-muted"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></td>
                                    <td class="px-3 py-4 font-semibold text-primary"><?= e($divisi['nama']) ?></td>
                                    <td class="px-3 py-4 text-xs leading-relaxed text-muted"><?= e($divisi['deskripsi']) ?></td>
                                    <td class="px-3 py-4"><?= chip($divisi['totalAnggota'] . ' Anggota', 'secondary') ?></td>
                                    <td class="px-3 py-4"><?= chip($divisi['totalJobdesk'] . ' Jobdesk', 'accent') ?></td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button type="button" class="rounded-[10px] px-2 py-1.5 text-xs font-semibold text-primary transition hover:bg-secondary/25">Edit</button>
                                            <button type="button" class="rounded-[10px] px-2 py-1.5 text-xs font-semibold text-red-500 transition hover:bg-red-50">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($dataDivisi)): ?>
                                <tr>
                                    <td colspan="6" class="px-4 py-12 text-center">
                                        <span class="mb-3 inline-flex h-12 w-12 items-center justify-center rounded-full bg-secondary/30 text-primary">
                                            <?= icon('layers', 'h-6 w-6') ?>
                                        </span>
                                        <p class="text-base font-semibold text-ink">Belum ada divisi</p>
                                        <p class="mt-1 text-sm text-muted">Belum ada divisi yang terdaftar. Tambahkan divisi baru untuk mulai menyusun kepanitiaan.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Catatan integritas data -->
            <div class="mt-5 flex items-start gap-3 rounded-2xl border border-secondary/50 bg-white p-4 shadow-card">
                <span class="mt-0.5 shrink-0 text-primary"><?= icon('info', 'h-5 w-5') ?></span>
                <p class="text-xs leading-relaxed text-muted">Divisi yang masih memiliki anggota aktif atau jobdesk terdaftar tidak dapat dihapus untuk menjaga integritas data kepanitiaan.</p>
            </div>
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
</script>
</body>
