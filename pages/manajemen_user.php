<?php
/**
 * Halaman Manajemen User & Keanggotaan Divisi.
 * Sumber desain: FigCraft "Manajemen User & Keanggotaan Divisi" (id 4690).
 * Semua data berasal dari database melalui function/func_manajamen_user.php.
 */

include __DIR__ . '/../function/func_manajamen_user.php';


$pageTitle = 'Manajemen User';


global $conn;

($_POST['aksi'] ?? '') === 'tambah_user' && insertUser($conn, $_POST['nama'] ?? '', $_POST['email'] ?? '', $_POST['password'] ?? '', $_POST['role_global'] ?? 'anggota', $_POST['status_akun'] ?? 'aktif');
($_POST['aksi'] ?? '') === 'edit_user' && updateUser($conn, $_POST['id'] ?? 0, $_POST['nama'] ?? '', $_POST['email'] ?? '', $_POST['password'] ?? '', $_POST['role_global'] ?? 'anggota', $_POST['status_akun'] ?? 'aktif');
($_POST['aksi'] ?? '') === 'tambah_keanggotaan' && insertKeanggotaan($conn, $_POST['user_id'] ?? 0, $_POST['id_divisi'] ?? 0, $_POST['jabatan'] ?? 'anggota', $_POST['tanggal_bergabung'] ?? '');
($_POST['aksi'] ?? '') === 'hapus_keanggotaan' && hapusKeanggotaan($conn, $_POST['id'] ?? 0);
($_POST['aksi'] ?? '') === 'hapus_user' && hapusSemuaKeanggotaan($conn, $_POST['id'] ?? 0) && hapusUser($conn, $_POST['id'] ?? 0);

$dataUser = showData();
$divisiOptions = showDivisi();

$idTerpilih = (int) ($_GET['user'] ?? 0);
$userTerpilih = $idTerpilih > 0 ? getUser($idTerpilih) : null;
$panelKeanggotaan = $idTerpilih > 0 ? showKeanggotaan($idTerpilih) : [];

$notifikasi = ambilPesan();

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

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <button type="button" id="btnTambah"
                        class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-accent px-4 text-xs font-bold text-primary transition hover:bg-[#F5BE58]">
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
                                    <?php
                                    $keanggotaanUser = showKeanggotaan($user['id_user']);
                                    $labelRole = ucfirst($user['role_global']);
                                    $labelStatus = $user['status_akun'] === 'aktif' ? 'Aktif' : 'Nonaktif';
                                    ?>
                                    <tr class="transition hover:bg-cream/40">
                                        <td class="px-4 py-4">
                                            <div class="flex items-center gap-2.5">
                                                <?= avatar(inisial($user['nama']), 'h-8 w-8') ?>
                                                <div class="min-w-0">
                                                    <p class="font-semibold text-ink"><?= e($user['nama']) ?></p>
                                                    <p class="mt-0.5 text-[11px] text-muted"><?= e($user['email']) ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-3 py-4">
                                            <?= chip($labelRole, $labelRole === 'Admin' ? 'accent' : ($labelRole === 'Ketua' ? 'primary' : 'secondary')) ?>
                                        </td>
                                        <td class="px-3 py-4">
                                            <div class="flex flex-wrap gap-1.5">
                                                <?php if (empty($keanggotaanUser)): ?>
                                                    <span class="text-xs text-muted">Belum ada divisi</span>
                                                <?php else: ?>
                                                    <?php foreach ($keanggotaanUser as $member): ?>
                                                        <?= chip($member['nama_divisi'] . ' • ' . ucfirst($member['jabatan']), 'muted') ?>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="px-3 py-4">
                                            <?= chip($labelStatus, $labelStatus === 'Aktif' ? 'success' : 'danger') ?>
                                        </td>
                                        <td class="px-4 py-4">
                                            <div class="flex flex-col items-end gap-1">
                                                <a href="manajemen_user.php?user=<?= $user['id_user'] ?>"
                                                   class="text-xs font-semibold text-primary hover:underline">Atur Divisi</a>
                                                <button type="button"
                                                        class="js-edit text-xs font-semibold text-muted hover:text-primary"
                                                        data-id="<?= $user['id_user'] ?>"
                                                        data-nama="<?= e($user['nama']) ?>"
                                                        data-email="<?= e($user['email']) ?>"
                                                        data-role="<?= e($user['role_global']) ?>"
                                                        data-status="<?= e($user['status_akun']) ?>">Edit Akun</button>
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
                                            <p class="mt-1 text-sm text-muted">
                                                Belum ada akun panitia yang terdaftar. Tambahkan akun baru untuk mulai mengatur keanggotaan divisi.
                                            </p>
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
                                            <p class="text-xs font-semibold text-primary"><?= e($member['nama_divisi']) ?> • <?= e(ucfirst($member['jabatan'])) ?></p>
                                            <p class="mt-0.5 text-[11px] text-muted">Bergabung: <?= e($member['tanggal_bergabung']) ?></p>
                                        </div>
                                        <form method="post">
                                            <input type="hidden" name="aksi" value="hapus_keanggotaan">
                                            <input type="hidden" name="id" value="<?= $member['id_anggota_divisi'] ?>">
                                            <input type="hidden" name="user_id" value="<?= $idTerpilih ?>">
                                            <button type="submit" class="text-red-500 hover:text-red-700" aria-label="Hapus keanggotaan"><?= icon('x', 'h-4 w-4') ?></button>
                                        </form>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($idTerpilih === 0): ?>
                        <p class="rounded-xl bg-cream/60 px-3 py-3 text-xs text-muted">Klik "Atur Divisi" pada salah satu user untuk mengelola keanggotaannya.</p>
                    <?php else: ?>
                        <form method="post" class="space-y-3">
                            <input type="hidden" name="aksi" value="tambah_keanggotaan">
                            <input type="hidden" name="user_id" value="<?= $idTerpilih ?>">
                            <label class="block">
                                <span class="mb-1.5 block text-xs text-muted">Pilih Divisi</span>
                                <select name="id_divisi" required class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink">
                                    <option value="">Pilih Divisi...</option>
                                    <?php foreach ($divisiOptions as $divisi): ?>
                                        <option value="<?= $divisi['id_divisi'] ?>"><?= e($divisi['nama_divisi']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label class="block">
                                <span class="mb-1.5 block text-xs text-muted">Jabatan di Divisi</span>
                                <select name="jabatan" class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink">
                                    <option value="anggota">Anggota</option>
                                    <option value="koordinator">Koordinator</option>
                                </select>
                            </label>
                            <label class="block">
                                <span class="mb-1.5 block text-xs text-muted">Tanggal Bergabung</span>
                                <input type="date" name="tanggal_bergabung" value="<?= date('Y-m-d') ?>" required
                                       class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink">
                            </label>
                            <button type="submit" class="inline-flex h-10 w-full items-center justify-center gap-1.5 rounded-[10px] bg-primary text-sm font-semibold text-white transition hover:bg-[#1A5170]">
                                <?= icon('plus', 'h-4 w-4') ?> Tambahkan ke Divisi
                            </button>
                        </form>
                    <?php endif; ?>
                </aside>
            </div>
        </section>
    </section>
</main>

<!-- ==================== MODAL TAMBAH / EDIT USER ==================== -->
<div id="modalUser" class="fixed inset-0 z-[60] hidden items-center justify-center bg-ink/50 p-4 backdrop-blur-sm"
     role="dialog" aria-modal="true" aria-labelledby="modalUserJudul">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-card">
        <div class="mb-5 flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h2 id="modalUserJudul" class="text-base font-semibold text-primary">Tambah Akun Panitia</h2>
                <p id="modalUserSub" class="mt-1 text-xs text-muted">Buat akun baru untuk anggota kepanitiaan.</p>
            </div>
            <button type="button" id="modalUserTutup" class="rounded-lg p-1.5 text-muted transition hover:bg-cream" aria-label="Tutup"><?= icon('x', 'h-4 w-4') ?></button>
        </div>

        <form method="post" id="formUser" class="space-y-4">
            <input type="hidden" name="aksi" id="formAksi" value="tambah_user">
            <input type="hidden" name="id" id="formId" value="0">
            <?php if ($idTerpilih > 0): ?>
                <input type="hidden" name="user_id" value="<?= $idTerpilih ?>">
            <?php endif; ?>

            <label class="block">
                <span class="mb-1.5 block text-xs font-medium text-muted">Nama</span>
                <input type="text" name="nama" id="formNama" required maxlength="100"
                       class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink" placeholder="Nama lengkap">
            </label>
            <label class="block">
                <span class="mb-1.5 block text-xs font-medium text-muted">Email</span>
                <input type="email" name="email" id="formEmail" required maxlength="100"
                       class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink" placeholder="nama@email.com">
            </label>
            <label class="block">
                <span class="mb-1.5 block text-xs font-medium text-muted">Password <span id="formPasswordCatatan" class="font-normal text-muted">(minimal 6 karakter)</span></span>
                <input type="password" name="password" id="formPassword"
                       class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink" autocomplete="new-password">
            </label>
            <div class="grid grid-cols-2 gap-3">
                <label class="block">
                    <span class="mb-1.5 block text-xs font-medium text-muted">Role</span>
                    <select name="role_global" id="formRole" class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink">
                        <option value="anggota">Anggota</option>
                        <option value="ketua">Ketua</option>
                        <option value="admin">Admin</option>
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-medium text-muted">Status Akun</span>
                    <select name="status_akun" id="formStatus" class="h-10 w-full rounded-[10px] border border-secondary bg-white px-3 text-sm text-ink">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </label>
            </div>

            <div class="flex justify-between gap-2 pt-2">
                <button type="button" id="btnHapusUser"
                        class="hidden h-10 rounded-[10px] border border-red-200 px-4 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                    Hapus Akun
                </button>
                <div class="ml-auto flex gap-2">
                    <button type="button" id="formBatal" class="h-10 rounded-[10px] border border-secondary px-4 text-sm font-semibold text-muted transition hover:bg-cream">Batal</button>
                    <button type="submit" class="h-10 rounded-[10px] bg-primary px-5 text-sm font-semibold text-white transition hover:bg-[#1A5170]">Simpan</button>
                </div>
            </div>
        </form>

        <form method="post" id="formHapusUser" class="hidden">
            <input type="hidden" name="aksi" value="hapus_user">
            <input type="hidden" name="id" id="formHapusUserId">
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

    document.querySelectorAll('.js-close').forEach(function (button) {
        button.addEventListener('click', function () {
            const card = button.closest('aside');
            if (card) card.classList.add('hidden');
        });
    });

    /* Modal tambah / edit akun */
    const modalUser = document.getElementById('modalUser');
    const formUser = document.getElementById('formUser');
    const inputPassword = document.getElementById('formPassword');
    const btnHapusUser = document.getElementById('btnHapusUser');

    function bukaModalUser(mode, data) {
        formUser.reset();
        document.getElementById('formAksi').value = mode === 'edit' ? 'edit_user' : 'tambah_user';
        document.getElementById('formId').value = data && data.id ? data.id : '0';
        document.getElementById('modalUserJudul').textContent = mode === 'edit' ? 'Edit Akun Panitia' : 'Tambah Akun Panitia';
        document.getElementById('modalUserSub').textContent = mode === 'edit'
            ? 'Perbarui data akun. Kosongkan password jika tidak ingin diubah.'
            : 'Buat akun baru untuk anggota kepanitiaan.';
        document.getElementById('formPasswordCatatan').textContent = mode === 'edit'
            ? '(kosongkan jika tidak diubah)'
            : '(minimal 6 karakter)';
        inputPassword.required = mode !== 'edit';
        btnHapusUser.classList.toggle('hidden', mode !== 'edit');

        if (mode === 'edit' && data) {
            document.getElementById('formNama').value = data.nama || '';
            document.getElementById('formEmail').value = data.email || '';
            document.getElementById('formRole').value = data.role || 'anggota';
            document.getElementById('formStatus').value = data.status || 'aktif';
            document.getElementById('formHapusUserId').value = data.id;
        }

        modalUser.classList.remove('hidden');
        modalUser.classList.add('flex');
        document.getElementById('formNama').focus();
    }

    function tutupModalUser() {
        modalUser.classList.add('hidden');
        modalUser.classList.remove('flex');
    }

    document.getElementById('btnTambah').addEventListener('click', () => bukaModalUser('tambah'));
    document.querySelectorAll('.js-edit').forEach(function (button) {
        button.addEventListener('click', () => bukaModalUser('edit', button.dataset));
    });
    document.getElementById('modalUserTutup').addEventListener('click', tutupModalUser);
    document.getElementById('formBatal').addEventListener('click', tutupModalUser);
    btnHapusUser.addEventListener('click', function () {
        const nama = document.getElementById('formNama').value;
        if (confirm('Hapus akun ' + nama + '? Keanggotaan divisinya juga akan dihapus.')) {
            document.getElementById('formHapusUser').submit();
        }
    });
    modalUser.addEventListener('click', function (event) {
        if (event.target === modalUser) tutupModalUser();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !modalUser.classList.contains('hidden')) tutupModalUser();
    });
</script>
</body>
</html>
