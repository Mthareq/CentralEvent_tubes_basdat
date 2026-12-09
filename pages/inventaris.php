<?php

include __DIR__ . '/../function/func_inventaris.php';

global $conn;

($_POST['aksi'] ?? '') === 'tambah_barang' && tambahBarang($conn, $_POST) && (header('Location: inventaris.php') OR die);
($_POST['aksi'] ?? '') === 'edit_barang' && editBarang($conn, $_POST) && (header('Location: inventaris.php') OR die);
($_POST['aksi'] ?? '') === 'hapus_barang' && hapusBarang($conn, $_POST['id'] ?? 0) && (header('Location: inventaris.php') OR die);

$pageTitle = 'Inventaris';

/* ---------------------------------------------------------------------------
 * Role & data dari database
 * ------------------------------------------------------------------------- */
$role = $_SESSION['role'] ?? 'ketua';
if (!in_array($role, ['admin', 'ketua', 'anggota'], true)) {
    $role = 'ketua';
}

$urutkan = ($_GET['urutkan'] ?? '') === 'id' ? 'id' : 'stok';

$adminItems   = showAdmin();
$ketuaItems   = showData($urutkan);
$anggotaItems = showAnggota($urutkan);

$editId = (int) ($_GET['edit'] ?? 0);
$barangEdit = $editId > 0 ? getBarang($editId) : null;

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

        <?php if ($role === 'admin' || $role === 'ketua'): ?>
            <!-- ============================================================
                 ADMIN & KETUA — Manajemen Inventaris (Admin)
                 ============================================================ -->
            <section class="px-6 pb-10">
                <!-- Form tambah -->
                <div class="mt-5 rounded-2xl bg-white p-5 shadow-card">
                    <div class="mb-4">
                        <h2 class="text-base font-semibold text-ink">Tambah Barang Inventaris</h2>
                    </div>
                    <form method="post" class="space-y-4">
                        <input type="hidden" name="aksi" value="tambah_barang">
                        <label class="block">
                            <span class="mb-1.5 block text-xs font-semibold text-ink">Nama Barang</span>
                            <input type="text" name="nama_barang" required class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink" placeholder="Nama barang">
                        </label>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <label class="block">
                                <span class="mb-1.5 block text-xs font-semibold text-ink">Jumlah Stok</span>
                                <input type="number" name="stok" value="0" min="0" required class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink" placeholder="0">
                            </label>
                            <label class="block">
                                <span class="mb-1.5 block text-xs font-semibold text-ink">Satuan</span>
                                <input type="text" name="satuan" required class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink" placeholder="Contoh: Pcs">
                            </label>
                        </div>
                        <fieldset>
                            <legend class="mb-1.5 text-xs font-semibold text-ink">Kondisi Barang</legend>
                            <div class="flex gap-4">
                                <label class="flex items-center gap-2 text-sm text-muted"><input type="radio" name="kondisi" value="baik" checked class="accent-primary"> Baik</label>
                                <label class="flex items-center gap-2 text-sm text-muted"><input type="radio" name="kondisi" value="rusak" class="accent-primary"> Rusak</label>
                            </div>
                        </fieldset>
                        <div class="flex justify-end pt-2">
                            <button type="submit" class="h-10 rounded-[10px] bg-primary px-5 text-sm font-semibold text-white transition hover:bg-[#1A5170]">Simpan Barang</button>
                        </div>
                    </form>
                </div>

                <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_340px] mt-8">
                    <!-- Tabel inventaris -->
                    <div class="overflow-hidden rounded-2xl bg-white shadow-card">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[720px] text-left text-sm">
                                <thead>
                                    <tr class="border-b border-slate-100 bg-cream/60 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                        <th class="px-4 py-3">Kode</th>
                                        <th class="px-3 py-3">Nama Barang</th>
                                        <th class="px-3 py-3">Stok Tersedia</th>
                                        <th class="px-3 py-3">Satuan</th>
                                        <th class="px-3 py-3">Kondisi</th>
                                        <th class="px-4 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php foreach ($adminItems as $item): ?>
                                        <tr class="transition hover:bg-cream/50">
                                            <td class="px-4 py-4 font-semibold text-ink"><?= e($item['kode']) ?></td>
                                            <td class="px-3 py-4 font-semibold text-ink"><?= e($item['nama']) ?></td>
                                            <td class="px-3 py-4">
                                                <span class="font-semibold text-ink"><?= e($item['stok']) ?></span>
                                            </td>
                                            <td class="px-3 py-4 text-muted"><?= e($item['satuan']) ?></td>
                                            <td class="px-3 py-4"><?= conditionChip($item['kondisi']) ?></td>
                                            <td class="px-4 py-4 text-right">
                                                <a href="inventaris.php?edit=<?= $item['id'] ?>" class="rounded-[10px] border border-secondary px-2.5 py-1.5 text-[11px] font-semibold text-primary transition hover:bg-secondary/25">Edit</a>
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

                    <!-- Panel edit -->
                    <aside class="h-fit rounded-2xl bg-white p-5 shadow-card">
                        <div class="mb-4 flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
                            <div>
                                <h2 class="text-base font-semibold text-primary">Edit Barang</h2>
                                <p class="mt-1 text-xs text-muted"><?= $barangEdit ? e($barangEdit['nama_barang']) : 'Klik "Edit" pada tabel untuk mengubah barang.' ?></p>
                            </div>
                            <?php if ($barangEdit): ?>
                                <a href="inventaris.php" class="rounded-lg p-1.5 text-muted transition hover:bg-cream" aria-label="Tutup panel edit"><?= icon('x', 'h-4 w-4') ?></a>
                            <?php endif; ?>
                        </div>

                        <?php if ($barangEdit): ?>
                            <form method="post" class="space-y-4">
                                <input type="hidden" name="aksi" value="edit_barang">
                                <input type="hidden" name="id" value="<?= $barangEdit['id_inventaris'] ?>">
                                <label class="block">
                                    <span class="mb-1.5 block text-xs font-semibold text-ink">Nama Barang</span>
                                    <input type="text" name="nama_barang" value="<?= e($barangEdit['nama_barang']) ?>" required class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink">
                                </label>
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="block">
                                        <span class="mb-1.5 block text-xs font-semibold text-ink">Stok</span>
                                        <input type="number" name="stok" value="<?= e($barangEdit['stok']) ?>" min="0" required class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink">
                                    </label>
                                    <label class="block">
                                        <span class="mb-1.5 block text-xs font-semibold text-ink">Satuan</span>
                                        <input type="text" name="satuan" value="<?= e($barangEdit['satuan']) ?>" required class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink">
                                    </label>
                                </div>
                                <fieldset>
                                    <legend class="mb-1.5 text-xs font-semibold text-ink">Kondisi</legend>
                                    <div class="flex gap-4">
                                        <label class="flex items-center gap-2 text-sm text-muted"><input type="radio" name="kondisi" value="baik" <?= $barangEdit['kondisi'] === 'baik' ? 'checked' : '' ?> class="accent-primary"> Baik</label>
                                        <label class="flex items-center gap-2 text-sm text-muted"><input type="radio" name="kondisi" value="rusak" <?= $barangEdit['kondisi'] === 'rusak' ? 'checked' : '' ?> class="accent-primary"> Rusak</label>
                                    </div>
                                </fieldset>
                                <button type="submit" class="h-10 w-full rounded-[10px] bg-primary text-sm font-semibold text-white transition hover:bg-[#1A5170]">Simpan Perubahan</button>
                            </form>
                            <form method="post" class="mt-3">
                                <input type="hidden" name="aksi" value="hapus_barang">
                                <input type="hidden" name="id" value="<?= $barangEdit['id_inventaris'] ?>">
                                <button type="submit" onclick="return confirm('Hapus barang ini?')" class="h-10 w-full rounded-[10px] text-sm font-semibold text-red-600 transition hover:bg-red-50">Hapus Barang</button>
                            </form>
                        <?php else: ?>
                            <p class="rounded-xl bg-cream/60 px-3 py-3 text-xs text-muted">Belum ada barang yang dipilih.</p>
                        <?php endif; ?>
                    </aside>
                </div>

                
            </section>

        <?php endif; ?>

        <?php if ($role == 'anggota'): ?>
            <!-- ============================================================
                 ANGGOTA — Daftar Inventaris (Anggota)
                 ============================================================ -->
            <section class="px-6 pb-10">

                <div class="overflow-hidden rounded-2xl bg-white shadow-card">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[760px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-100 bg-cream/60 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                    <th class="px-4 py-3">Nama Barang</th>
                                    <th class="px-3 py-3">Stok Tersedia</th>
                                    <th class="px-3 py-3">Satuan</th>
                                    <th class="px-3 py-3">Kondisi</th>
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
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($anggotaItems)): ?>
                                    <tr><td colspan="4" class="px-4 py-8 text-center text-sm text-muted">Belum ada barang yang tersedia.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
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

</script>
</body>
