<?php

include __DIR__ . '/../function/func_divisi.php';
global $conn;

($_POST['aksi'] ?? '') === 'tambah_divisi' && tambahDivisi($conn, $_POST['nama_divisi'] ?? '', $_POST['deskripsi'] ?? '');
($_POST['aksi'] ?? '') === 'edit_divisi' && editDivisi($conn, $_POST['id'] ?? 0, $_POST['nama_divisi'] ?? '', $_POST['deskripsi'] ?? '');
($_POST['aksi'] ?? '') === 'hapus_divisi' && hapusDivisi($conn, $_POST['id'] ?? 0);

$pageTitle = 'Manajemen Divisi';

$dataDivisi = showData();
$totalDivisi = count($dataDivisi);
$notifikasi = ambilPesanDivisi();

include __DIR__ . '/../includes/header.php';
?>
<!-- ==================== SIDEBAR ==================== -->
<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<!-- ==================== MAIN ==================== -->
<main class="relative min-h-screen bg-cream lg:pl-[280px]">
    <section class="overflow-y-auto pt-6">

        <section class="px-6 pb-10">

            <!-- Notifikasi hasil aksi -->
            <?php if ($notifikasi): ?>
                <div class="mb-5 rounded-[10px] border px-4 py-3 text-sm font-medium <?= $notifikasi['ok'] ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-red-200 bg-red-50 text-red-600' ?>"
                    role="status">
                    <?= e($notifikasi['pesan']) ?>
                </div>
            <?php endif; ?>

            <!-- Form tambah divisi -->
            <div class="mb-5 rounded-2xl border border-secondary/40 bg-white p-5 shadow-card">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-semibold text-primary">Tambah Divisi Baru</h2>
                    <p class="text-xs text-muted"><?= e($totalDivisi) ?> divisi aktif terdaftar</p>
                </div>
                <form method="post" class="grid grid-cols-1 gap-4 md:grid-cols-[1fr_1fr_auto] md:items-end">
                    <input type="hidden" name="aksi" value="tambah_divisi">
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold text-ink">Nama Divisi *</span>
                        <input type="text" name="nama_divisi" required maxlength="100"
                            class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink placeholder:text-muted" placeholder="Contoh: Acara, Logistik, Humas">
                    </label>
                    <label class="block">
                        <span class="mb-1.5 block text-xs font-semibold text-ink">Deskripsi Tugas Pokok</span>
                        <input type="text" name="deskripsi" maxlength="255"
                            class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink placeholder:text-muted" placeholder="Ringkasan tanggung jawab divisi">
                    </label>
                    <button type="submit" class="inline-flex h-10 items-center gap-1.5 rounded-[10px] bg-accent px-4 text-sm font-bold text-primary transition hover:bg-[#F5BE58]">
                        <?= icon('plus', 'h-4 w-4') ?> Simpan Divisi
                    </button>
                </form>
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
                                    <td class="px-3 py-4 font-semibold text-primary"><?= e($divisi['nama_divisi']) ?></td>
                                    <td class="px-3 py-4 text-xs leading-relaxed text-muted"><?= e($divisi['deskripsi']) ?></td>
                                    <td class="px-3 py-4"><?= chip($divisi['totalAnggota'] . ' Anggota', 'secondary') ?></td>
                                    <td class="px-3 py-4"><?= chip($divisi['totalJobdesk'] . ' Jobdesk', 'accent') ?></td>
                                    <td class="px-4 py-4">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button type="button"
                                                class="js-edit inline-flex h-8 items-center justify-center rounded-[10px] px-3 text-xs font-semibold text-primary transition hover:bg-secondary/25"
                                                data-id="<?= $divisi['id_divisi'] ?>"
                                                data-nama="<?= e($divisi['nama_divisi']) ?>"
                                                data-deskripsi="<?= e($divisi['deskripsi']) ?>">Edit</button>
                                        
                                        <form method="post" class="m-0 inline-flex items-center" onsubmit="return confirm('Hapus divisi <?= e($divisi['nama_divisi']) ?>?')">
                                            <input type="hidden" name="aksi" value="hapus_divisi">
                                            <input type="hidden" name="id" value="<?= $divisi['id_divisi'] ?>">
                                            <button type="submit" class="inline-flex h-8 items-center justify-center rounded-[10px] px-3 text-xs font-semibold text-red-500 transition hover:bg-red-50">Hapus</button>
                                        </form>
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

<!-- ==================== MODAL EDIT DIVISI ==================== -->
<div id="modalDivisi" class="fixed inset-0 z-[60] hidden items-center justify-center bg-ink/50 p-4 backdrop-blur-sm"
     role="dialog" aria-modal="true" aria-labelledby="modalDivisiJudul">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-card">
        <div class="mb-5 flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
            <h2 id="modalDivisiJudul" class="text-base font-semibold text-primary">Edit Divisi</h2>
            <button type="button" id="modalDivisiTutup" class="rounded-lg p-1.5 text-muted transition hover:bg-cream" aria-label="Tutup"><?= icon('x', 'h-4 w-4') ?></button>
        </div>

        <form method="post" id="formDivisi" class="space-y-4">
            <input type="hidden" name="aksi" value="edit_divisi">
            <input type="hidden" name="id" id="formDivisiId" value="0">
            <label class="block">
                <span class="mb-1.5 block text-xs font-semibold text-ink">Nama Divisi *</span>
                <input type="text" name="nama_divisi" id="formDivisiNama" required maxlength="100"
                       class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink">
            </label>
            <label class="block">
                <span class="mb-1.5 block text-xs font-semibold text-ink">Deskripsi Tugas Pokok</span>
                <input type="text" name="deskripsi" id="formDivisiDeskripsi" maxlength="255"
                       class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink">
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" id="formDivisiBatal" class="h-10 rounded-[10px] border border-secondary px-4 text-sm font-semibold text-muted transition hover:bg-cream">Batal</button>
                <button type="submit" class="h-10 rounded-[10px] bg-primary px-5 text-sm font-semibold text-white transition hover:bg-[#1A5170]">Simpan Perubahan</button>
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

    document.getElementById('sidebarBackdrop').addEventListener('click', () => {
        if (!document.getElementById('sidebar').classList.contains('-translate-x-full')) toggleSidebar();
    });

    document.querySelectorAll('#sidebar nav a').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 1024 && !document.getElementById('sidebar').classList.contains('-translate-x-full')) toggleSidebar();
        });
    });

    /* Modal edit divisi */
    const modalDivisi = document.getElementById('modalDivisi');

    document.querySelectorAll('.js-edit').forEach(function (button) {
        button.addEventListener('click', function () {
            document.getElementById('formDivisiId').value = button.dataset.id;
            document.getElementById('formDivisiNama').value = button.dataset.nama;
            document.getElementById('formDivisiDeskripsi').value = button.dataset.deskripsi;
            modalDivisi.classList.remove('hidden');
            modalDivisi.classList.add('flex');
        });
    });

    function tutupModalDivisi() {
        modalDivisi.classList.add('hidden');
        modalDivisi.classList.remove('flex');
    }

    document.getElementById('modalDivisiTutup').addEventListener('click', tutupModalDivisi);
    document.getElementById('formDivisiBatal').addEventListener('click', tutupModalDivisi);
    modalDivisi.addEventListener('click', function (event) {
        if (event.target === modalDivisi) tutupModalDivisi();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !modalDivisi.classList.contains('hidden')) tutupModalDivisi();
    });
</script>
</body>
</html>
