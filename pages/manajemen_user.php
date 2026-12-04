<?php
/**
 * Halaman Manajemen User & Keanggotaan Divisi (FRONTEND SAJA).
 *
 * Sumber desain: FigCraft "Manajemen User & Keanggotaan Divisi" (id 4690).
 * Header dan sidebar diambil apa adanya dari includes/ -- tidak diubah.
 * Data masih kosong; nanti diisi dari folder function/.
 */

$pageTitle   = 'Manajemen User';

/* ---------------------------------------------------------------------------
 * Data (kosong — akan disediakan oleh function/func_manajamen_user.php)
 * ------------------------------------------------------------------------- */
$ringkasanUser = [
    'semua'  => 0,
    'admin'  => 0,
    'ketua'  => 0,
    'anggota'=> 0,
];

// Setiap entri: ['inisial', 'nama', 'email', 'role',
//                'keanggotaan' => [['divisi', 'jabatan', 'tanggal'], ...], 'status']
$dataUser = [];

// User yang sedang dibuka panelnya: ['nama' => ..., 'email' => ...]
$userTerpilih = [];

// Keanggotaan user terpilih: [['divisi', 'jabatan', 'tanggal'], ...]
$panelKeanggotaan = [];

$divisiOptions = ['Logistik', 'Acara', 'Humas', 'PDD', 'Konsumsi'];

require_once __DIR__ . '/../includes/header.php';
?>
<!-- ==================== SIDEBAR ==================== -->
<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<!-- ==================== MAIN ==================== -->
<main class="relative min-h-screen bg-cream lg:pl-[280px]">
    <section class="overflow-y-auto pt-6">

        <section class="px-6 pb-10">

            <!-- Filter -->
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter role user">
                    <?php foreach ([
                        ['Semua User', $ringkasanUser['semua'], 'primary'],
                        ['Admin', $ringkasanUser['admin'], 'secondary'],
                        ['Ketua', $ringkasanUser['ketua'], 'secondary'],
                        ['Anggota', $ringkasanUser['anggota'], 'secondary'],
                    ] as $i => $tab): ?>
                        <button type="button" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                                class="js-tab inline-flex h-9 items-center rounded-full border px-3 text-xs font-semibold transition <?= $i === 0 ? 'border-primary bg-primary text-white' : 'border-secondary bg-white text-muted hover:bg-secondary/20' ?>">
                            <?= e($tab[0]) ?> (<?= e($tab[1]) ?>)
                        </button>
                    <?php endforeach; ?>
                    <?= select(['Status: Aktif', 'Status: Nonaktif', 'Status: Semua'], 'h-9 rounded-full border border-secondary bg-white px-3 text-xs font-medium text-ink') ?>
                </div>
                <button type="button" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-accent px-4 text-xs font-bold text-primary transition hover:bg-[#F5BE58]">
                    <?= icon('user-plus', 'h-4 w-4') ?> Tambah Akun Panitia
                </button>
            </div>

            <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
                <!-- Tabel user -->
                <div class="h-fit overflow-hidden rounded-2xl border border-secondary/40 bg-white shadow-card">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[740px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-100 bg-cream/60 text-[11px] font-semibold uppercase tracking-wide text-muted">
                                    <th class="px-4 py-3">Nama &amp; Email</th>
                                    <th class="px-3 py-3">Role</th>
                                    <th class="px-3 py-3">Keanggotaan Divisi</th>
                                    <th class="px-3 py-3">Status</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($dataUser as $user): ?>
                                    <tr class="transition hover:bg-cream/40">
                                        <td class="px-4 py-4">
                                            <div class="flex items-center gap-2.5">
                                                <?= avatar($user['inisial'], 'h-8 w-8') ?>
                                                <div class="min-w-0">
                                                    <p class="font-semibold text-ink"><?= e($user['nama']) ?></p>
                                                    <p class="mt-0.5 text-[11px] text-muted"><?= e($user['email']) ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-3 py-4">
                                            <?= chip($user['role'], $user['role'] === 'Admin' ? 'accent' : ($user['role'] === 'Ketua' ? 'primary' : 'secondary')) ?>
                                        </td>
                                        <td class="px-3 py-4">
                                            <div class="flex flex-wrap gap-1.5">
                                                <?php foreach ($user['keanggotaan'] as $member): ?>
                                                    <?= chip($member['divisi'] . ' • ' . $member['jabatan'], 'muted') ?>
                                                <?php endforeach; ?>
                                            </div>
                                        </td>
                                        <td class="px-3 py-4">
                                            <?= chip($user['status'], $user['status'] === 'Aktif' ? 'success' : 'danger') ?>
                                        </td>
                                        <td class="px-4 py-4">
                                            <div class="flex flex-col items-end gap-1">
                                                <button type="button" class="text-xs font-semibold text-primary hover:underline">Atur Divisi</button>
                                                <button type="button" class="text-xs font-semibold text-muted hover:text-primary">Edit Akun</button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($dataUser)): ?>
                                    <tr>
                                        <td colspan="5" class="px-4 py-12 text-center">
                                            <span class="mb-3 inline-flex h-12 w-12 items-center justify-center rounded-full bg-secondary/30 text-primary">
                                                <?= icon('users', 'h-6 w-6') ?>
                                            </span>
                                            <p class="text-base font-semibold text-ink">Belum ada user</p>
                                            <p class="mt-1 text-sm text-muted">Belum ada akun panitia yang terdaftar. Tambahkan akun baru untuk mulai mengatur keanggotaan divisi.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Panel atur keanggotaan -->
                <aside id="panelKeanggotaan" class="h-fit rounded-2xl border border-secondary/40 bg-white p-5 shadow-card">
                    <div class="mb-4 flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h2 class="text-base font-semibold text-primary">Atur Keanggotaan Divisi</h2>
                            <p class="mt-1 text-sm font-medium text-ink"><?= e($userTerpilih['nama'] ?? '-') ?></p>
                            <p class="mt-0.5 text-[11px] text-muted"><?= e($userTerpilih['email'] ?? '') ?></p>
                        </div>
                        <button type="button" class="js-close rounded-lg p-1.5 text-muted transition hover:bg-cream" aria-label="Tutup panel"><?= icon('x', 'h-4 w-4') ?></button>
                    </div>

                    <div class="mb-4">
                        <h3 class="mb-2 text-xs font-semibold text-ink">Keanggotaan Saat Ini (<?= count($panelKeanggotaan) ?>)</h3>
                        <?php if (empty($panelKeanggotaan)): ?>
                            <p class="rounded-xl bg-cream/60 px-3 py-3 text-xs text-muted">Belum ada keanggotaan divisi.</p>
                        <?php else: ?>
                            <div class="space-y-2">
                                <?php foreach ($panelKeanggotaan as $member): ?>
                                    <div class="flex items-center justify-between gap-2 rounded-xl border border-secondary/50 bg-secondary/10 px-3 py-2.5">
                                        <div>
                                            <p class="text-xs font-semibold text-primary"><?= e($member['divisi']) ?> • <?= e($member['jabatan']) ?></p>
                                            <p class="mt-0.5 text-[11px] text-muted">Bergabung: <?= e($member['tanggal']) ?></p>
                                        </div>
                                        <button type="button" class="text-red-500 hover:text-red-700" aria-label="Hapus keanggotaan"><?= icon('x', 'h-4 w-4') ?></button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <h3 class="mb-2 text-xs font-semibold text-ink">Tambah ke Divisi Baru</h3>
                    <div class="space-y-3">
                        <label class="block">
                            <span class="mb-1.5 block text-xs text-muted">Pilih Divisi</span>
                            <?= select(array_merge(['Pilih Divisi...'], $divisiOptions), 'h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink') ?>
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-xs text-muted">Jabatan di Divisi</span>
                            <?= select(['Anggota', 'Koordinator'], 'h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink') ?>
                        </label>
                        <label class="block">
                            <span class="mb-1.5 block text-xs text-muted">Tanggal Bergabung</span>
                            <input type="date" class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink">
                        </label>
                        <button type="button" class="inline-flex h-10 w-full items-center justify-center gap-1.5 rounded-[10px] bg-primary text-sm font-semibold text-white transition hover:bg-[#1A5170]">
                            <?= icon('plus', 'h-4 w-4') ?> Tambahkan ke Divisi
                        </button>
                    </div>
                </aside>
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

    document.querySelectorAll('.js-close').forEach(function (button) {
        button.addEventListener('click', function () {
            const card = button.closest('aside');
            if (card) card.classList.add('hidden');
        });
    });
</script>
</body>
