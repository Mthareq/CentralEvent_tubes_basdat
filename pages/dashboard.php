<?php
$pageTitle = 'Dashboard Admin';
require_once __DIR__ . '/../includes/header.php';
?>
<!-- ==================== MAIN ==================== -->
<main class="relative min-h-screen bg-cream font-sans text-ink antialiased lg:pl-[280px]">

    <!-- Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <!-- ================= CONTENT ================= -->
    <section class="overflow-y-auto pt-6">

        <!-- ================= HEADER ================= -->
        <header class="mb-6 flex items-center justify-between px-6">
            <div class="flex items-center gap-3">
                <!-- Mobile hamburger (FigCraft: menu icon) -->
                <button id="sidebarToggle" type="button"
                        class="flex h-10 w-10 items-center justify-center rounded-[10px] text-ink transition hover:bg-cream lg:hidden"
                        aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar"
                        onclick="toggleSidebar()">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 12h18M3 6h18M3 18h18"/>
                    </svg>
                </button>
                <svg class="h-6 w-6 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>
                </svg>
                <h2 class="text-2xl font-bold tracking-tight text-ink">Dashboard</h2>
            </div>

            <div class="flex items-center gap-3">
                <button class="relative rounded-full hover:bg-cream transition" aria-label="Notifikasi">
                    <svg class="h-5 w-5 text-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7 9 13 9 13s-9-6-9-13A6 6 0 0 0 18 8z"/>
                        <path d="M13.71 2l1.42 1.42M1 12a11 11 0 1 1 21.99 22"/>
                    </svg>
                    <span class="absolute -top-1 -right-1 h-2 w-2 rounded-full bg-primary"></span>
                </button>
                <button class="relative rounded-full hover:bg-cream transition" aria-label="Setelan">
                    <svg class="h-5 w-5 text-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="3"/><path d="M19 14c1.49-1.46 1.49-3.79 0-5.25a1.5 1.5 0 0 0-1.5-1.5H5a1.5 1.5 0 0 0-1.5 1.5c0 1.46 1.49 3.79 0 5.25"/>
                    </svg>
                </button>
            </div>
        </header>

        <!-- ================= STATS ROW ================= -->
        <section class="mb-8 px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Stat Card 1: Jobdesk Aktif -->
                <div class="rounded-2xl bg-white p-4 shadow-card hover:shadow-lg transition">
                    <p class="text-muted text-sm">Jobdesk Aktif</p>
                    <p class="text-3xl font-bold text-primary">12</p>
                    <p class="text-sm text-muted mt-1">dari 18 total</p>
                </div>

                <!-- Stat Card 2: Permintaan Barang -->
                <div class="rounded-2xl bg-white p-4 shadow-card hover:shadow-lg transition">
                    <p class="text-muted text-sm">Permintaan Barang</p>
                    <p class="text-3xl font-bold text-accent">5</p>
                    <p class="text-sm text-muted mt-1">menunggu proses</p>
                </div>

                <!-- Stat Card 3: Inventaris -->
                <div class="rounded-2xl bg-white p-4 shadow-card hover:shadow-lg transition">
                    <p class="text-muted text-sm">Inventaris</p>
                    <p class="text-3xl font-bold text-secondary">24</p>
                    <p class="text-sm text-muted mt-1">barang terdaftar</p>
                </div>

                <!-- Stat Card 4: Anggota Aktif -->
                <div class="rounded-2xl bg-white p-4 shadow-card hover:shadow-lg transition">
                    <p class="text-muted text-sm">Anggota Aktif</p>
                    <p class="text-3xl font-bold text-primary">8</p>
                    <p class="text-sm text-muted mt-1">terdaftar sistem</p>
                </div>
            </div>
        </section>

        <!-- ================= CONTENT ROW ================= -->
        <section class="px-6 py-8 grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- Chart Area (left larger) -->
            <div>
                <h3 class="text-lg font-semibold text-ink mb-4">Progres Jobdesk</h3>
                <div class="rounded-2xl bg-white p-6 shadow-card" style="height: 300px;">
                    <div class="h-full flex items-center justify-center text-muted" style="font-size: 14px;">
                        <svg class="h-12 w-12 text-secondary/50 mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                        </svg>
                        <p class="text-lg" style="color: #8ECDDD;">Data sedang dimuat</p>
                    </div>
                </div>
            </div>

            <!-- Content Area (right) -->
            <div>
                <h3 class="text-lg font-semibold text-ink mb-4">Ringkasan Kegiatan</h3>
                <p class="text-base text-muted mb-4">
                    Selamat datang di dashboard admin. Gunakan navigasi kiri untuk mengelola
                    user, divisi, jobdesk, permintaan barang, dan inventaris.
                </p>

                <!-- Recent Activity -->
                <div class="rounded-2xl bg-white p-6 shadow-card">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-semibold text-ink">Aktivitas Terbaru</h4>
                        <a href="../pages/riwayat.php" class="text-sm text-primary hover:underline">Lihat semua</a>
                    </div>

                    <div class="space-y-3" id="recentActivities">
                        <div class="flex items-center gap-3 p-3 rounded-lg bg-cream">
                            <div class="h-8 w-8 rounded bg-primary flex items-center justify-center">
                                <svg class="h-4 w-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M13 2L3 14h4l10 10L13 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium text-ink">Jobdesk baru ditambahkan</p>
                                <p class="text-xs text-muted">1 menit lalu</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 rounded-lg bg-cream">
                            <div class="h-8 w-8 rounded bg-accent flex items-center justify-center">
                                <svg class="h-4 w-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="10"/><path d="M8 14l2-2l4.5 4.5"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium text-ink">Permintaan barang diterima</p>
                                <p class="text-xs text-muted">5 menit lalu</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 rounded-lg bg-cream">
                            <div class="h-8 w-8 rounded bg-secondary flex items-center justify-center">
                                <svg class="h-4 w-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium text-ink">User login berhasil</p>
                                <p class="text-xs text-muted">12 menit lalu</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </section>
</main>

<script>
    // Mobile sidebar toggle (FigCraft interaction: smooth 200ms slide)
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const button = document.getElementById('sidebarToggle');
        const isOpen = !sidebar.classList.contains('-translate-x-full');

        sidebar.classList.toggle('-translate-x-full', isOpen);
        backdrop.classList.toggle('hidden', isOpen);
        button.setAttribute('aria-expanded', String(!isOpen));
    }

    // Close sidebar when backdrop clicked
    document.getElementById('sidebarBackdrop').addEventListener('click', () => {
        if (!document.getElementById('sidebar').classList.contains('-translate-x-full')) {
            toggleSidebar();
        }
    });

    // Close sidebar when a nav link is tapped on mobile
    document.querySelectorAll('#sidebar nav a').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 1024 && !document.getElementById('sidebar').classList.contains('-translate-x-full')) {
                toggleSidebar();
            }
        });
    });
</script>