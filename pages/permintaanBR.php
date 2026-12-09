<?php

include __DIR__ . '/../function/func_permintaanBR.php';

global $conn;

($_POST['aksi'] ?? '') === 'tambah_permintaan' && tambahPermintaan($conn, $_POST) && (header('Location: permintaanBR.php') OR die);
($_POST['aksi'] ?? '') === 'ubah_status' && ubahStatusPermintaan($conn, $_POST);
($_POST['aksi'] ?? '') === 'hapus_permintaan' && hapusPermintaanBarang($conn, $_POST['id'] ?? 0);

$pageTitle = 'Permintaan Barang';
$notifikasi = ambilPesanPermintaanBR();

$divisiOptions = showDivisi();
$inventarisOptions = showInventaris();

$filterDivisi = (int) ($_GET['divisi'] ?? 0);

$semuaPermintaan = showData($filterDivisi);

/* KPI admin */
$warnaStatus = [
    'Menunggu' => ['accent', 'clock'],
    'Diproses' => ['primary', 'box'],
    'Terpenuhi' => ['secondary', 'check'],
    'Ditolak' => ['danger', 'x'],
];

/* Data untuk tampilan */
$adminRequests = [];
$anggotaRequests = [];

foreach ($semuaPermintaan as $row) {
    $id = (int) $row['id_permintaan'];
    $kode = kodePermintaan($id, $row['tanggal_permintaan']);
    $tanggal = date('d/m/Y H:i', strtotime($row['tanggal_permintaan']));

    $adminRequests[] = [
        'id' => $id,
        'kode' => $kode,
        'tanggal' => $tanggal,
        'divisi' => $row['nama_divisi'],
        'pembuat' => $row['pembuat'],
        'ringkasan' => $row['ringkasan'],
        'catatan' => $row['catatan'],
        'status' => $row['status'],
    ];

    $anggotaRequests[] = [
        'kode' => $kode,
        'divisi' => $row['nama_divisi'],
        'status' => $row['status'],
        'ringkasan' => $row['ringkasan'],
        'catatan' => $row['catatan'],
    ];
}

/* Panel rincian admin */
$idDetail = (int) ($_GET['detail'] ?? 0);
$detailPermintaan = $idDetail > 0 ? getPermintaan($idDetail) : null;
$detailItems = $idDetail > 0 ? showDetail($idDetail) : [];

function requestStatusChip(string $status): string{
    $tone = match ($status) {
        'Menunggu'  => 'accent',
        'Diproses'  => 'primary',
        'Terpenuhi' => 'success',
        'Ditolak'   => 'danger',
        default     => 'secondary',
    };

    return chip($status, $tone);
}

/* Role tampilan: session login, fallback ke 'ketua' */
$roleTampilan = $_SESSION['role'] ?? 'ketua';
if (!in_array($roleTampilan, ['admin', 'ketua', 'anggota'], true)) {
    $roleTampilan = 'ketua';
}
$role = $roleTampilan;

include __DIR__ . '/../includes/header.php';
?>
<!-- ==================== SIDEBAR ==================== -->
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<?php
/* sidebar.php menetapkan $role = 'admin' secara hardcode — kembalikan ke role tampilan */
$role = $roleTampilan;
?>

<!-- ==================== MAIN ==================== -->
<main class="relative min-h-screen bg-cream lg:pl-[280px]">
    <section class="overflow-y-auto pt-6">

        <?php if ($notifikasi): ?>
            <div class="mx-6 mb-5 rounded-[10px] border px-4 py-3 text-sm font-medium <?= $notifikasi['ok'] ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-red-200 bg-red-50 text-red-600' ?>"
                role="status">
                <?= e($notifikasi['pesan']) ?>
            </div>
        <?php endif; ?>

        <?php if ($role === 'admin' || $role === 'ketua'): ?>
            <!-- ============================================================
                ADMIN — Permintaan Barang (Admin)
                ============================================================ -->
            <section class="px-6 pb-10">

                <div class="mb-5 flex flex-wrap items-center gap-3">
                    <form method="get" class="inline-flex items-center gap-4">
                        <select name="divisi" onchange="this.form.submit()" class="h-8 rounded-[10px]
                        border border-primary bg-primary px-3 text-xs font-semibold text-white">
                            <option value="0">Semua Divisi</option>
                            <?php foreach ($divisiOptions as $divisi): ?>
                                <option value="<?= $divisi['id_divisi'] ?>" <?= $filterDivisi === (int) $divisi['id_divisi'] ? 'selected' : '' ?>><?= e($divisi['nama_divisi']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <a href="#formPengajuanAdmin" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-accent px-2 text-xs font-bold text-primary transition hover:bg-[#F5BE58]">
                            <?= icon('plus', 'h-3.5 w-3.5') ?> Ajukan Permintaan Barang
                        </a>
                    </form>
                </div>

                <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
                    <!-- Tabel master -->
                    <div class="overflow-hidden rounded-2xl bg-white shadow-card">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead>
                                    <tr class="border-b border-slate-100 bg-cream/60 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                        <th class="px-2 py-3">ID &amp; Tanggal</th>
                                        <th class="px-2 py-3">Divisi Pemohon</th>
                                        <th class="px-2 py-3">Pembuat Pengajuan</th>
                                        <th class="px-2 py-3">Ringkasan Item</th>
                                        <th class="px-2 py-3">Catatan Tambahan</th>
                                        <th class="px-2 py-3">Status Pemrosesan</th>
                                        <th class="sticky right-0 bg-cream/60 px-2 py-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php foreach ($adminRequests as $row): ?>
                                        <tr class="transition hover:bg-cream/50">
                                            <td class="whitespace-nowrap px-2 py-3">
                                                <p class="font-semibold text-ink"><?= e($row['kode']) ?></p>
                                                <p class="mt-0.5 text-[11px] text-muted"><?= e($row['tanggal']) ?></p>
                                            </td>
                                            <td class="px-2 py-3"><?= chip($row['divisi'], 'secondary') ?></td>
                                            <td class="px-2 py-3 text-muted"><?= e($row['pembuat']) ?></td>
                                            <td class="px-2 py-3 text-xs text-muted"><?= e($row['ringkasan']) ?></td>
                                            <td class="px-2 py-3 text-xs text-muted"><?= e($row['catatan']) ?></td>
                                            <td class="px-2 py-3"><?= requestStatusChip($row['status']) ?></td>
                                            <td class="sticky right-0 bg-white px-2 py-3"><a href="permintaanBR.php?detail=<?= $row['id'] ?>" class="rounded-[10px] border border-secondary px-2.5 py-1.5 text-[11px] font-semibold text-primary transition hover:bg-secondary/25">Detail</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($adminRequests)): ?>
                                        <tr><td colspan="7" class="px-2 py-8 text-center text-sm text-muted">Belum ada permintaan barang.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Panel rincian -->
                    <aside id="detailPanel" class="h-fit rounded-2xl bg-white shadow-card">
                        <div class="border-b border-slate-100 px-5 py-4">
                            <h2 class="text-base font-semibold text-ink">Rincian Barang Diminta</h2>
                            <p class="mt-0.5 text-xs text-muted">
                                <?= $detailPermintaan ? e(kodePermintaan($idDetail, $detailPermintaan['tanggal_permintaan']) . ' • ' . $detailPermintaan['nama_divisi']) : 'Pilih "Detail Rincian" pada tabel' ?>
                            </p>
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
                                    <?php foreach ($detailItems as $item): ?>
                                        <tr>
                                            <td class="py-2.5 font-medium text-ink"><?= e($item['nama_barang']) ?></td>
                                            <td class="py-2.5 text-muted"><?= e($item['nama_inventaris'] ?? 'Barang baru') ?></td>
                                            <td class="whitespace-nowrap py-2.5 text-muted"><?= e($item['jumlah'] . ' ' . $item['satuan']) ?></td>
                                            <td class="py-2.5 text-muted"><?= e($item['catatan']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($detailItems)): ?>
                                        <tr><td colspan="4" class="py-4 text-center text-muted">Belum ada rincian dipilih.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if ($detailPermintaan): ?>
                            <div class="flex justify-end gap-2 border-t border-slate-100 pr-5 py-4">
                                <form method="post" class="mr-24">
                                    <input type="hidden" name="aksi" value="hapus_permintaan">
                                    <input type="hidden" name="id" value="<?= $idDetail ?>">
                                    <button type="submit" onclick="return confirm('Hapus permintaan barang ini?')" class="p-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V4h6v3m2 0v13a2 2 0 01-2 2H8a2 2 0 01-2-2V7h12z" />
                                        </svg>
                                    </button>
                                </form>
                                <form method="post">
                                    <input type="hidden" name="aksi" value="ubah_status">
                                    <input type="hidden" name="id" value="<?= $idDetail ?>">
                                    <input type="hidden" name="status" value="Ditolak">
                                    <button type="submit" class="h-9 rounded-[10px] border border-red-200 px-4 text-xs font-semibold text-red-600 transition hover:bg-red-50">Tolak</button>
                                </form>
                                <form method="post">
                                    <input type="hidden" name="aksi" value="ubah_status">
                                    <input type="hidden" name="id" value="<?= $idDetail ?>">
                                    <input type="hidden" name="status" value="Terpenuhi">
                                    <button type="submit" class="h-9 rounded-[10px] bg-accent px-4 text-xs font-bold text-primary transition hover:bg-[#F5BE58]">Setujui</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </aside>
                </div>

                <form id="formPengajuanAdmin" method="post" class="mt-5 rounded-2xl bg-white p-5 shadow-card">
                    <input type="hidden" name="aksi" value="tambah_permintaan">
                    <div class="mb-4 flex flex-wrap items-center gap-3">
                        <h2 class="text-base font-semibold text-ink">Ajukan Permintaan Barang</h2>
                        <label class="flex items-center gap-2 text-xs font-semibold text-ink">
                            Divisi Pemohon
                            <select name="id_divisi" required class="h-9 rounded-[10px] border border-secondary bg-white px-3 text-xs text-ink">
                                <?php foreach ($divisiOptions as $divisi): ?>
                                    <option value="<?= $divisi['id_divisi'] ?>" <?= $filterDivisi === (int) $divisi['id_divisi'] ? 'selected' : '' ?>><?= e($divisi['nama_divisi']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>

                    <div class="mb-3">
                        <h3 class="text-sm font-semibold text-ink">Daftar Barang</h3>
                    </div>
                    <div id="adminItems" class="js-item-list space-y-3">
                        <div class="baris-item grid grid-cols-1 gap-3 rounded-xl border border-slate-100 p-3 md:grid-cols-6">
                            <label class="block">
                                <span class="mb-1 block text-[11px] font-semibold text-muted">Sumber Barang</span>
                                <select name="id_inventaris[]" class="h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                                    <option value="0">Barang baru (non-inventaris)</option>
                                    <?php foreach ($inventarisOptions as $barang): ?>
                                        <option value="<?= $barang['id_inventaris'] ?>"><?= e($barang['nama_barang']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label class="block md:col-span-2">
                                <span class="mb-1 block text-[11px] font-semibold text-muted">Nama Barang</span>
                                <input type="text" name="nama_barang[]" required class="h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink" placeholder="Nama barang">
                            </label>
                            <label class="block">
                                <span class="mb-1 block text-[11px] font-semibold text-muted">Jumlah &amp; Satuan</span>
                                <div class="flex gap-2">
                                    <input type="number" name="jumlah[]" value="1" min="1" class="h-9 w-16 rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                                    <input type="text" name="satuan[]" value="pcs" class="h-9 w-20 rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                                </div>
                            </label>
                            <label class="block">
                                <span class="mb-1 block text-[11px] font-semibold text-muted">Catatan Item</span>
                                <input type="text" name="catatan_item[]" class="h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                            </label>
                        </div>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <button type="submit" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-primary px-4 text-xs font-semibold text-white transition hover:bg-[#1A5170]">
                            <?= icon('box', 'h-3.5 w-3.5') ?> Kirim Permintaan
                        </button>
                    </div>
                </form>
            </section>

        <?php else: ?>

            <!--ANGGOTA — Permintaan Barang (Anggota) -->
            
            <section class="px-6 pb-10">

                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-2" role="tablist" aria-label="Tampilan pengajuan barang">
                        <button type="button" role="tab" aria-selected="true" class="js-tab h-9 rounded-[10px] bg-primary px-4 text-xs font-semibold text-white">Pengajuan Saya &amp; Divisi (<?= count($anggotaRequests) ?>)</button>
                    </div>
                </div>

                <!-- Builder multi-item -->
                <form id="formPengajuanAnggota" method="post" class="mb-5 rounded-2xl bg-white p-5 shadow-card">
                    <input type="hidden" name="aksi" value="tambah_permintaan">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base font-semibold text-ink">Buat Pengajuan Barang Baru</h2>
                            <select name="id_divisi" required class="h-9 rounded-[10px] border border-secondary bg-white px-3 text-xs text-ink">
                                <?php foreach ($divisiOptions as $divisi): ?>
                                    <option value="<?= $divisi['id_divisi'] ?>"><?= e($divisi['nama_divisi']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div id="anggotaItems" class="js-item-list space-y-3">
                        <div class="baris-item grid grid-cols-1 gap-3 rounded-xl border border-slate-100 p-3 md:grid-cols-6">
                            <label class="block">
                                <span class="mb-1 block text-[11px] font-semibold text-muted">Sumber Barang</span>
                                <select name="id_inventaris[]" class="h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                                    <option value="0">Barang non-inventaris</option>
                                    <option value="1">Brang inventaris</option>
                                </select>
                            </label>
                            <label class="block md:col-span-2">
                                <span class="mb-1 block text-[11px] font-semibold text-muted">Pilih / Nama Barang</span>
                                <input type="text" name="nama_barang[]" required class="h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink" placeholder="Nama barang">
                            </label>
                            <label class="block">
                                <span class="mb-1 block text-[11px] font-semibold text-muted">Jumlah &amp; Satuan</span>
                                <div class="flex gap-2">
                                    <input type="number" name="jumlah[]" value="1" min="1" class="h-9 w-16 rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                                    <input type="text" name="satuan[]" value="pcs" class="h-9 w-20 rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                                </div>
                            </label>
                            <label class="block">
                                <span class="mb-1 block text-[11px] font-semibold text-muted">Catatan Item</span>
                                <input type="text" name="catatan_item[]" class="h-9 w-full rounded-[10px] border border-secondary bg-white px-2 text-xs text-ink">
                            </label>
                        </div>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <button type="submit" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-primary px-4 text-xs font-semibold text-white transition hover:bg-[#1A5170]">
                            <?= icon('box', 'h-3.5 w-3.5') ?> Ajukan Permintaan
                        </button>
                    </div>
                </form>

                <!-- Riwayat -->
                <div class="rounded-2xl bg-white p-5 shadow-card">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-base font-semibold text-ink">Riwayat Pengajuan Saya &amp; Divisi</h2>
                        <p class="text-xs text-muted">Menampilkan <?= count($anggotaRequests) ?> pengajuan terbaru</p>
                    </div>
                    <div class="overflow-hidden rounded-2xl bg-white shadow-card">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[880px] text-left text-sm">
                                <thead>
                                    <tr class="border-b border-slate-100 bg-cream/60 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                        <th class="px-4 py-3">No</th>
                                        <th class="px-3 py-3">Divisi Pemohon</th>
                                        <th class="px-3 py-3">Daftar Rincian Item</th>
                                        <th class="px-3 py-3">Catatan Kebutuhan</th>
                                        <th class="px-3 py-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php foreach ($anggotaRequests as $row): ?>
                                        <tr class="transition hover:bg-cream/50">
                                            <td class="whitespace-nowrap px-4 py-4 font-semibold text-ink"><?= e($row['kode']) ?></td>
                                            <td class="whitespace-nowrap px-3 py-4 text-xs text-muted"><?= e($row['divisi']) ?></td>
                                            <td class="px-3 py-4 text-xs text-muted"><?= e($row['ringkasan']) ?></td>
                                            <td class="px-3 py-4 text-xs text-muted"><?= e($row['catatan']) ?></td>
                                            <td class="px-3 py-4"><?= requestStatusChip($row['status']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($anggotaRequests)): ?>
                                        <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-muted">Belum ada pengajuan.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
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
</html>
