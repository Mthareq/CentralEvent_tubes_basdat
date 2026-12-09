<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($activeMenu)) {
    $currentFile = basename(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: ($_SERVER['PHP_SELF'] ?? ''));

    // Beberapa halaman punya variasi nama per role — semua dipetakan ke satu menu.
    $menuFiles = [
        'dashboard'  => ['dashboard.php'],
        'jobdesk'    => ['jobdesk.php'],
        'permintaan' => ['permintaanBR.php'],
        'inventaris' => ['inventaris.php'],
        'riwayat'    => ['riwayat.php'],
        'user'       => ['manajemen_user.php'],
        'divisi'     => ['divisi.php'],
    ];

    $activeMenu = '';
    foreach ($menuFiles as $key => $files) {
        if (in_array($currentFile, $files, true)) {
            $activeMenu = $key;
            break;
        }
    }
}
$sidebarRole = $_SESSION['role'] ?? ($role ?? 'admin');
$sidebarName = $_SESSION['nama'] ?? 'Administrator';
?>
<!-- ==================== SIDEBAR (280px, padding 24, itemSpacing 4) ==================== -->
<aside id="sidebar"
        class="fixed inset-y-0 left-0 z-50 flex w-[280px] -translate-x-full flex-col border-r border-white/10 bg-[#22668D] shadow-card transition-transform duration-200 lg:translate-x-0">

    <!-- Brand -->
    <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
        <!-- Logo: #FFCC70 -->
        <div class="flex h-10 w-10 items-center justify-center rounded-[10px] border border-[#FFCC70]/40 bg-white/10">
            <svg class="h-5 w-5 text-[#FFCC70]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>
            </svg>
        </div>
        <div class="min-w-0">
            <!-- centralEvent. : #FFCC70 -->
            <p class="truncate text-[17px] font-bold leading-tight tracking-tight text-[#FFCC70]">
                CentralEvent<span class="text-[#FFCC70]">.</span>
            </p>
            <p class="text-[11px] font-medium tracking-wide text-white/60">EVENT MANAGEMENT</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 space-y-1 overflow-y-auto px-6 pb-4" aria-label="Navigasi utama">

        <!-- Section: MENU UTAMA -->
        <p class="px-3 pb-2 pt-4 text-[11px] font-semibold uppercase tracking-[1px] text-white/60">
            Menu Utama
        </p>

        <!-- Dashboard -->
        <?php $active = $activeMenu === 'dashboard'; ?>
        <a href="../pages/dashboard.php" <?= $active ? 'aria-current="page"' : '' ?>
            class="flex min-h-[48px] items-center gap-3 rounded-[10px] px-3 py-2 text-sm transition
                    <?= $active
                        ? 'bg-[#FFCC70] font-semibold text-[#22668D] shadow-sm hover:bg-[#F5BE58]'
                        : 'font-medium text-white/80 hover:bg-white/10 hover:text-[#FFCC70]' ?>">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            <span class="min-w-0 flex-1 truncate">Dashboard</span>
        </a>

        <!-- Jobdesk -->
        <?php $active = $activeMenu === 'jobdesk'; ?>
        <a href="../pages/jobdesk.php" <?= $active ? 'aria-current="page"' : '' ?>
            class="flex min-h-[48px] items-center gap-3 rounded-[10px] px-3 py-2 text-sm transition
                    <?= $active
                        ? 'bg-[#FFCC70] font-semibold text-[#22668D] shadow-sm hover:bg-[#F5BE58]'
                        : 'font-medium text-white/80 hover:bg-white/10 hover:text-[#FFCC70]' ?>">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            <span class="min-w-0 flex-1 truncate">Jobdesk</span>
        </a>

        <!-- Permintaan Barang -->
        <?php $active = $activeMenu === 'permintaan'; ?>
        <a href="../pages/permintaanBR.php" <?= $active ? 'aria-current="page"' : '' ?>
            class="flex min-h-[48px] items-center gap-3 rounded-[10px] px-3 py-2 text-sm transition
                    <?= $active
                        ? 'bg-[#FFCC70] font-semibold text-[#22668D] shadow-sm hover:bg-[#F5BE58]'
                        : 'font-medium text-white/80 hover:bg-white/10 hover:text-[#FFCC70]' ?>">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18M16 10a4 4 0 0 1-8 0"/></svg>
            <span class="min-w-0 flex-1 truncate">Permintaan Barang</span>
            <!-- <span class="inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-[#FFCC70] px-1.5 text-[11px] font-bold text-[#22668D]">5</span> -->
        </a>

        <!-- Inventaris -->
        <?php $active = $activeMenu === 'inventaris'; ?>
        <a href="../pages/inventaris.php" <?= $active ? 'aria-current="page"' : '' ?>
            class="flex min-h-[48px] items-center gap-3 rounded-[10px] px-3 py-2 text-sm transition
                    <?= $active
                        ? 'bg-[#FFCC70] font-semibold text-[#22668D] shadow-sm hover:bg-[#F5BE58]'
                        : 'font-medium text-white/80 hover:bg-white/10 hover:text-[#FFCC70]' ?>">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.27 6.96L12 12.01l8.73-5.05M12 22.08V12"/></svg>
            <span class="min-w-0 flex-1 truncate">Inventaris</span>
        </a>

        <!-- Riwayat -->
        <?php $active = $activeMenu === 'riwayat'; ?>
        <a href="../pages/riwayat.php" <?= $active ? 'aria-current="page"' : '' ?>
            class="flex min-h-[48px] items-center gap-3 rounded-[10px] px-3 py-2 text-sm transition
                    <?= $active
                        ? 'bg-[#FFCC70] font-semibold text-[#22668D] shadow-sm hover:bg-[#F5BE58]'
                        : 'font-medium text-white/80 hover:bg-white/10 hover:text-[#FFCC70]' ?>">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5M12 7v5l4 2"/></svg>
            <span class="min-w-0 flex-1 truncate">Riwayat</span>
        </a>
        <?php if ($sidebarRole === 'admin'): ?>
        <!-- Section: PROSES KEGIATAN -->
        <p class="px-3 pb-2 pt-6 text-[11px] font-semibold uppercase tracking-[1px] text-white/60">
            Proses Kegiatan
        </p>

        <!-- Manajemen User -->
        <?php $active = $activeMenu === 'user'; ?>
        <a href="../pages/manajemen_user.php" <?= $active ? 'aria-current="page"' : '' ?>
            class="flex min-h-[48px] items-center gap-3 rounded-[10px] px-3 py-2 text-sm transition
                    <?= $active
                        ? 'bg-[#FFCC70] font-semibold text-[#22668D] shadow-sm hover:bg-[#F5BE58]'
                        : 'font-medium text-white/80 hover:bg-white/10 hover:text-[#FFCC70]' ?>">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span class="min-w-0 flex-1 truncate">Manajemen User</span>
        </a>

        <!-- Divisi -->
        <?php $active = $activeMenu === 'divisi'; ?>
        <a href="../pages/divisi.php" <?= $active ? 'aria-current="page"' : '' ?>
            class="flex min-h-[48px] items-center gap-3 rounded-[10px] px-3 py-2 text-sm transition
                    <?= $active
                        ? 'bg-[#FFCC70] font-semibold text-[#22668D] shadow-sm hover:bg-[#F5BE58]'
                        : 'font-medium text-white/80 hover:bg-white/10 hover:text-[#FFCC70]' ?>">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
            <span class="min-w-0 flex-1 truncate">Divisi</span>
        </a>
        <?php endif; ?>

    </nav>

    <!-- Bottom: user card + logout -->
    <div class="border-t border-white/10 px-6 py-4">
        <div class="mb-3 flex items-center gap-3 rounded-[10px] bg-white/10 px-3 py-2.5">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#FFCC70] text-sm font-bold text-[#22668D]">
                <?= strtoupper(substr($sidebarName, 0, 1)) ?>
            </div>
            <div class="min-w-0 flex-1">
                <p class="truncate text-[13px] font-semibold text-white"><?= e($sidebarName) ?></p>
                <p class="truncate text-[11px] text-white/60"><?= e(ucfirst($sidebarRole)) ?></p>
            </div>
        </div>

        <a href="../function/func_keluar.php"
            onclick="return confirm('Apakah Anda yakin ingin keluar?')"
            class="flex min-h-[48px] items-center gap-3 rounded-[10px] px-3 py-2 text-sm font-medium text-white/80 transition hover:bg-white/10 hover:text-[#FFCC70]">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
            <span class="truncate">Keluar</span>
        </a>
    </div>
</aside>

<!-- Mobile backdrop -->
<div id="sidebarBackdrop"
        class="fixed inset-0 z-40 hidden bg-ink/40 backdrop-blur-sm lg:hidden"
        onclick="toggleSidebar()"
        aria-hidden="true"></div>
