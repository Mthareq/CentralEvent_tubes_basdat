<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>

<!DOCTYPE html>
<html lang="id">

<?php
$pageTitle = 'Login CentralEvent';
require_once __DIR__ . '/../includes/header.php';
?>

<body class="min-h-screen bg-cream font-sans text-ink antialiased">

    <main class="min-h-screen lg:grid lg:grid-cols-2">

        <!-- ================= LEFT: brand panel ================= -->
        <section class="relative hidden min-h-screen flex-col overflow-hidden bg-primary px-12 py-10 text-white lg:flex xl:px-20">

            <!-- decorative shapes -->
            <div class="pointer-events-none absolute -right-24 -top-40 h-[420px] w-[420px] rounded-full bg-secondary/25"></div>
            <div class="pointer-events-none absolute -right-8 -top-16 h-64 w-64 rounded-full bg-secondary/20"></div>
            <div class="pointer-events-none absolute right-24 top-24 h-12 w-12 -rotate-12 rounded-2xl bg-accent/90"></div>
            <div class="pointer-events-none absolute -bottom-40 -left-32 h-[420px] w-[420px] rounded-full bg-secondary/15"></div>
            <div class="pointer-events-none absolute bottom-24 right-24 h-20 w-20 rounded-full border-[3px] border-accent/70"></div>
            <div class="pointer-events-none absolute bottom-14 right-16 flex items-center gap-1.5">
                <span class="h-2 w-2 rounded-full bg-accent"></span>
                <span class="h-1 w-1 rounded-full bg-white/60"></span>
                <span class="h-1 w-1 rounded-full bg-white/60"></span>
                <span class="h-1 w-1 rounded-full bg-white/60"></span>
            </div>

            <!-- logo -->
            <div class="relative z-10 flex items-center gap-3 mb-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-secondary/40 bg-white/15 backdrop-blur-sm">
                    <svg class="h-5 w-5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>
                    </svg>
                </div>
                <span class="text-xl font-bold tracking-tight">CentralEvent<span class="text-accent">.</span></span>
            </div>

            <!-- illustration + copy -->
            <div class="relative z-10 my-auto max-w-[560px]">
                <div class="mb-8 flex h-[360px] items-center justify-center overflow-hidden rounded-3xl border border-secondary/25 bg-white/[0.06] p-6 backdrop-blur-sm">
                    <img src="../assets/login-illustration.png" alt="Ilustrasi perencanaan acara, kalender, dan tiket" class="max-h-full w-auto rounded-xl object-contain drop-shadow-2xl">
                </div>

                <h1 class="text-[42px] font-bold leading-[1.15] tracking-tight xl:text-[48px]">
                    Every event,<br>effortlessly<br>orchestrated.
                </h1>
                <p class="mt-6 max-w-[440px] text-[15px] leading-relaxed text-white/80">
                    Integrasikan data kepanitiaan, distribusikan jobdesk,
                    dan pantau progres kerja dari satu ruang kerja terpusat.
                </p>
            </div>
        </section>

        <!-- ================= RIGHT: login card ================= -->
        <section class="flex min-h-screen items-center justify-center px-5 py-12 sm:px-10">
            <div class="w-full max-w-[448px] rounded-2xl bg-white p-8 shadow-card ring-1 ring-slate-100 sm:p-10">

                <!-- brand -->
                <div class="mb-8">
                    <div class="mb-5 flex items-center gap-2.5 lg:hidden">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary">
                            <svg class="h-5 w-5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>
                            </svg>
                        </div>
                        <span class="text-lg font-bold text-primary">centralEvent<span class="text-accent">.</span></span>
                    </div>
                    <h2 class="text-[22px] font-bold tracking-tight text-primary">centralEvent<span class="text-accent">.</span></h2>
                    <p class="mt-1.5 text-sm text-muted">Sign in to manage your events</p>
                </div>
                <?php if ($error !== ''): ?>
                    <p role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                <?php endif; ?>
                <form action="../function/func_login.php" method="POST">
                <div class="space-y-5">
                    <!-- email -->
                    <div>
                        <label for="email" class="mb-2 block text-[13px] font-semibold text-slate-700">Email</label>
                        <input id="email" name="email" type="email" autocomplete="email" required
                            placeholder="alex@centralevent.io"
                            class="h-[46px] w-full rounded-lg border border-slate-200 bg-white px-4 text-sm text-ink outline-none transition placeholder:text-slate-400 focus:border-secondary focus:ring-2 focus:ring-secondary/30">
                    </div>

                    <!-- password -->
                    <div>
                        <label for="password" class="mb-2 block text-[13px] font-semibold text-slate-700">Password</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                placeholder="Enter your password"
                                class="h-[46px] w-full rounded-lg border border-slate-200 bg-white px-4 pr-11 text-sm text-ink outline-none transition placeholder:text-slate-400 focus:border-secondary focus:ring-2 focus:ring-secondary/30">
                            <button type="button" id="togglePassword" aria-label="Tampilkan password"
                                    class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-primary">
                                <svg id="eyeIcon" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- remember + forgot -->
                    <div class="flex items-center justify-between gap-3">
                        <label class="flex cursor-pointer items-center gap-2 text-[13px] text-muted">
                            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 accent-primary">
                            Remember me
                        </label>
                        <a href="#" class="text-[13px] font-semibold text-primary hover:underline">Forgot password?</a>
                    </div>

                    <!-- submit -->
                    
                        <button type="submit"
                                class="h-[46px] w-full rounded-lg bg-primary text-sm font-semibold text-white shadow-sm transition hover:bg-[#1b5677] focus:outline-none focus:ring-2 focus:ring-secondary focus:ring-offset-2">
                            Login
                        </button>
                    </div>
                </form>

                <!-- divider -->
                <div class="my-6 flex items-center gap-4">
                    <span class="h-px flex-1 bg-slate-200"></span>
                    <span class="text-xs text-muted">or</span>
                    <span class="h-px flex-1 bg-slate-200"></span>
                </div>

                <!-- google -->
                <button type="button"
                        class="flex h-[46px] w-full items-center justify-center gap-3 rounded-lg border border-secondary bg-white text-sm font-semibold text-ink transition hover:bg-cream/40 focus:outline-none focus:ring-2 focus:ring-secondary/40">
                    <img src="../assets/login-google.svg" alt="Google" class="h-5 w-5">
                    Continue with Google
                </button>

                <p class="mt-8 text-center text-xs text-muted">
                    Belum punya akun? <a href="#" class="font-semibold text-primary hover:underline">Hubungi administrator</a>
                </p>
            </div>
        </section>
    </main>

    <script>
        const btn = document.getElementById('togglePassword');
        const input = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
        btn.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            icon.innerHTML = show
                ? '<path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 4.2A9.8 9.8 0 0 1 12 4c6 0 9.5 6.5 9.5 6.5a17 17 0 0 1-3.2 3.9M6.2 6.3C3.9 7.8 2.5 12 2.5 12S6 18.5 12 18.5c1.3 0 2.5-.3 3.6-.8"/>'
                : '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/>';
        });
    </script>
</body>
</html>
