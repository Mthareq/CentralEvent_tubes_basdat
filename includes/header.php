<?php

/* Helper tampilan (dipindah dari includes/ui.php) */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function icon(string $name, string $class = 'h-5 w-5'): string
{
    static $paths = [
        'grid'        => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'check'       => '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
        'box'         => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.27 6.96L12 12.01l8.73-5.05M12 22.08V12"/>',
        'clipboard'   => '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>',
        'history'     => '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5M12 7v5l4 2"/>',
        'users'       => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'layers'      => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>',
        'search'      => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4-4"/>',
        'plus'        => '<path d="M12 5v14M5 12h14"/>',
        'bell'        => '<path d="M18 8A6 6 0 0 0 6 8c0 7 9 13 9 13s-9-6 9-13A6 6 0 0 0 18 8z"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
        'settings'    => '<circle cx="12" cy="12" r="3"/><path d="M19 14c1.49-1.46 1.49-3.79 0-5.25a1.5 1.5 0 0 0-1.5-1.5H5a1.5 1.5 0 0 0-1.5 1.5c0 1.46 1.49 3.79 0 5.25"/>',
        'x'           => '<path d="M18 6L6 18M6 6l12 12"/>',
        'edit'        => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>',
        'trash'       => '<path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>',
        'clock'       => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'chevron'     => '<path d="M6 9l6 6 6-6"/>',
        'logout'      => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'menu'        => '<path d="M3 12h18M3 6h18M3 18h18"/>',
        'user-plus'   => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/>',
        'eye'         => '<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/>',
        'info'        => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
        'save'        => '<path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/>',
    ];

    return '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
        . 'stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($paths[$name] ?? '') . '</svg>';
}

function chip(string $label, string $tone = 'secondary'): string
{
    $tones = [
        'secondary' => 'border-secondary/60 bg-secondary/25 text-[#1F6577]',
        'accent'    => 'border-accent/70 bg-accent/25 text-[#8A5A00]',
        'danger'    => 'border-red-200 bg-red-50 text-red-600',
        'success'   => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'muted'     => 'border-slate-200 bg-slate-100 text-muted',
        'primary'   => 'border-primary/20 bg-primary/10 text-primary',
    ];

    return '<span class="inline-flex items-center whitespace-nowrap rounded-full border px-2.5 py-1 '
        . 'text-[11px] font-semibold leading-none ' . ($tones[$tone] ?? $tones['secondary']) . '">'
        . e($label) . '</span>';
}

function statusChip(string $status): string
{
    $tone = match ($status) {
        'Selesai'           => 'success',
        'Sedang dikerjakan' => 'primary',
        'Belum dimulai'     => 'muted',
        'Tertunda'          => 'danger',
        default             => 'secondary',
    };

    return chip($status, $tone);
}

function priorityChip(string $priority): string
{
    $tone = match ($priority) {
        'Tinggi' => 'danger',
        'Sedang' => 'accent',
        'Rendah' => 'secondary',
        default  => 'muted',
    };

    return chip($priority, $tone);
}

function avatar(string $initials, string $class = 'h-8 w-8 text-[11px]'): string
{
    return '<span class="inline-flex shrink-0 items-center justify-center rounded-full bg-secondary/40 '
        . 'font-bold text-primary ' . $class . '">' . e($initials) . '</span>';
}

function select(array $options, string $class = ''): string
{
    $html = '<select class="' . $class . '">';
    foreach ($options as $option) {
        $html .= '<option>' . e($option) . '</option>';
    }
    return $html . '</select>';
}

$role = $role ?? 'admin';

$headerProfiles = [
    'admin'   => ['initials' => 'AP', 'name' => 'Admin Panitia', 'badge' => 'Admin',        'badgeTone' => 'accent'],
    'ketua'   => ['initials' => 'BP', 'name' => 'Bagas Pratama', 'badge' => 'Ketua Divisi', 'badgeTone' => 'primary'],
    'anggota' => ['initials' => 'AK', 'name' => 'Alya Kartika',  'badge' => '',             'badgeTone' => 'primary'],
];

$pageTitle      = $pageTitle ?? 'centralEvent';
$pageHeading    = $pageHeading ?? ($headerHeadings[$role] ?? 'Dashboard');
$headerSearch   = $headerSearch ?? ($role === 'admin' ? 'Cari divisi, jobdesk, atau panitia...' : null);
$headerDivision = $headerDivision ?? ($role === 'ketua' ? 'Divisi Logistik' : null);
$headerBadge    = $headerBadge ?? ($role === 'anggota' ? 'Divisi Acara • Anggota' : null);
$headerProfile  = $headerProfile ?? ($headerProfiles[$role] ?? $headerProfiles['admin']);
$headerSettings = $headerSettings ?? false;
$headerRole     = $headerRole ?? $role;
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary:   '#22668D',
                        accent:    '#FFCC70',
                        secondary: '#8ECDDD',
                        cream:     '#FFFADD',
                        ink:       '#0F172A',
                        muted:     '#475569',
                    },
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    boxShadow: { card: '0 24px 60px -20px rgba(15, 23, 42, 0.18)' },
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased" data-role="<?= e($headerRole) ?>">

<?php if (basename($_SERVER['PHP_SELF']) !== 'login.php'): ?>
<!-- ================= HEADER ================= -->
<header class=" flex flex-wrap items-center justify-between gap-4 px-6">
    <div class="flex items-center gap-3 mt-10">
        <!-- Mobile hamburger -->
        <button id="sidebarToggle" type="button"
                class="flex h-10 w-10 items-center justify-center rounded-[10px] text-ink transition hover:bg-secondary/30 lg:hidden"
                aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar"
                onclick="toggleSidebar()">
            <?= icon('menu', 'h-6 w-6') ?>
        </button>
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-primary"><?= e($pageHeading) ?></h1>
            <?php if ($headerBadge !== null): ?>
                <div class="mt-1"><?= chip($headerBadge, 'primary') ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <?php if ($headerDivision !== null): ?>
            <?= select([$headerDivision, 'Semua Divisi'], 'h-10 rounded-[10px] border border-secondary bg-white px-3 text-sm font-medium text-primary') ?>
        <?php endif; ?>

        <?php if ($headerSearch !== null): ?>
            <label class="relative block">
                <span class="sr-only">Cari</span>
                <input type="search" placeholder="<?= e($headerSearch) ?>"
                        class="h-10 w-56 rounded-[10px] border border-secondary bg-white pl-9 pr-3 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-[3px] focus:ring-secondary/35 md:w-64">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted">
                    <?= icon('search', 'h-4 w-4') ?>
                </span>
            </label>
        <?php endif; ?>

        <?php if ($headerSettings): ?>
            <button class="rounded-full p-2 transition hover:bg-secondary/30" aria-label="Setelan">
                <?= icon('settings', 'h-5 w-5 text-ink') ?>
            </button>
        <?php endif; ?>

        <div class="flex items-center gap-2 rounded-full border border-secondary/60 bg-white py-1 pl-1 pr-3 shadow-sm">
            <?= avatar($headerProfile['initials'] ?? '', 'h-8 w-8') ?>
            <span class="hidden text-sm font-semibold text-ink sm:block"><?= e($headerProfile['name'] ?? '') ?></span>
            <?php if (!empty($headerProfile['badge'])): ?>
                <?= chip($headerProfile['badge'], $headerProfile['badgeTone'] ?? 'primary') ?>
            <?php endif; ?>
        </div>
    </div>
</header>
<?php endif; ?>
