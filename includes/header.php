<?php
declare(strict_types=1);

/**
 * Shared Site Header & Navigation
 * Expected variables before include:
 *   $activePage (string): home|about|services|appointment|track|contact|admin
 *   $pageTitle  (string): Optional custom title
 */
$activePage = $activePage ?? 'home';
$pageTitle = $pageTitle ?? (t('brandName') . ' | ' . t('doctorShortName'));
$chamberStatus = get_chamber_status();
$isStatic = STATIC_EXPORT;
$siteHost = preg_replace('#^https?://#i', '', trim((string) clinic_cfg('website', 'holistichomeobd.com')));
$siteOrigin = 'https://' . rtrim($siteHost !== '' ? $siteHost : 'holistichomeobd.com', '/');
$canonicalPath = ($activePage === 'home' ? '/' : '/' . $activePage . ($isStatic ? '.html' : '.php'));
$canonicalUrl = $siteOrigin . (is_bn() ? '' : '/en') . $canonicalPath;
$pageDesc = t('doctorFullName') . ' — ' . t('heroSubtitle') . ' ' . t('trustChamberText');
?>
<!DOCTYPE html>
<html lang="<?= e(APP_LANG) ?>" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" type="image/png" href="<?= e(asset_url('assets/images/logo.png')) ?>">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <meta name="description" content="<?= e($pageDesc) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e(t('brandName')) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDesc) ?>">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta property="og:image" content="<?= e($siteOrigin . '/assets/images/logo.png') ?>">

    <!-- Google Fonts: Hind Siliguri, Noto Sans Bengali, Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: {
                            DEFAULT: '#2B8A4E', // Official logo swan green
                            light: '#3A9F60',
                            dark: '#18522E',
                        },
                        mint: {
                            DEFAULT: '#EAF5EE',
                            soft: '#F5FAF7',
                            deep: '#C3E4CE',
                        },
                        terracotta: {
                            DEFAULT: '#C85232', // Official logo center mortar
                            light: '#F49D80',   // High-contrast tint for dark surfaces
                            dark: '#A33E22',
                            soft: '#FDF1ED',
                        },
                        brandBlue: {
                            DEFAULT: '#267BC0', // Official logo arched text & arcs
                            light: '#74BDF7',   // High-contrast tint for dark surfaces
                            dark: '#1B5A8E',
                            soft: '#EDF6FC',
                        },
                        roseRing: {
                            DEFAULT: '#B9434E', // Official logo outer ring
                            soft: '#FBEFF1',
                        },
                        amberGold: '#F49D80',
                        crimsonAlert: '#B9434E',
                        charcoal: '#1B2420',
                    }
                }
            }
        }
    </script>

    <style>
        body.lang-bn { font-family: 'Noto Sans Bengali', 'Hind Siliguri', sans-serif; }
        body.lang-bn h1, body.lang-bn h2, body.lang-bn h3, body.lang-bn h4, body.lang-bn .font-heading { font-family: 'Hind Siliguri', sans-serif; }
        body.lang-en { font-family: 'Inter', sans-serif; }
        body.lang-en h1, body.lang-en h2, body.lang-en h3, body.lang-en h4, body.lang-en .font-heading { font-family: 'Plus Jakarta Sans', sans-serif; }

        .doctor-portrait {
            filter: brightness(1.02) contrast(1.04) saturate(1.03);
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .doctor-portrait:hover { transform: scale(1.025); }

        .nav-link { position: relative; transition: color 0.2s ease; }
        .nav-link.active { color: #2B8A4E; font-weight: 700; }
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -7px;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #2B8A4E, #267BC0, #C85232);
            border-radius: 999px;
        }

        .hero-pattern {
            background-color: #F5FAF7;
            background-image:
                radial-gradient(rgba(43, 138, 78, 0.12) 1px, transparent 1px),
                radial-gradient(rgba(38, 123, 192, 0.08) 1px, transparent 1px);
            background-size: 26px 26px;
            background-position: 0 0, 13px 13px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
        }

        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; padding: 0 !important; }
            .print-only-card { box-shadow: none !important; border: 2px solid #2B8A4E !important; }
        }
    </style>
</head>
<body class="lang-<?= e(APP_LANG) ?> bg-white text-charcoal antialiased pb-20 md:pb-0 flex flex-col min-h-screen"
      data-static-mode="<?= $isStatic ? '1' : '0' ?>"
      data-lang="<?= e(APP_LANG) ?>"
      data-wa-number="<?= e(clinic_cfg('whatsapp_intl')) ?>">

    <!-- ==================== TOP LIVE STATUS & QUICK CONTACT BAR ==================== -->
    <div class="h-1 w-full bg-gradient-to-r from-roseRing via-brandBlue to-forest no-print"></div>
    <div class="bg-gradient-to-r from-forest-dark via-forest-dark to-brandBlue-dark text-white text-xs py-2 border-b border-white/10 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-[11px] font-medium <?= e($chamberStatus['badge_cls']) ?>">
                    <span class="w-2 h-2 rounded-full <?= e($chamberStatus['dot_cls']) ?>"></span>
                    <span><?= e(is_bn() ? $chamberStatus['label_bn'] : $chamberStatus['label_en']) ?></span>
                </span>
            </div>
            <div class="hidden sm:flex items-center gap-4 text-mint/90">
                <a href="tel:<?= e(clinic_cfg('phone_primary')) ?>" class="hover:text-terracotta-light transition-colors flex items-center gap-1.5 font-medium">
                    <i class="fa-solid fa-phone text-terracotta-light"></i>
                    <span><?= e(is_bn() ? clinic_cfg('phone_primary_bn') : clinic_cfg('phone_primary_fmt')) ?></span>
                </a>
                <span class="text-white/30">|</span>
                <span class="flex items-center gap-1.5">
                    <i class="fa-solid fa-location-dot text-brandBlue-light"></i>
                    <span><?= e(t('trustChamberText')) ?></span>
                </span>
            </div>
        </div>
    </div>

    <!-- ==================== STICKY HEADER NAVBAR ==================== -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-sm border-b-2 border-brandBlue/15 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand Logo -->
                <a href="<?= e(page_url('home')) ?>" class="flex items-center gap-3 group text-left">
                    <img src="<?= e(asset_url('assets/images/logo.png')) ?>" alt="<?= e(t('brandName')) ?>"
                         class="w-12 h-12 rounded-full object-contain shadow-sm group-hover:scale-105 transition-transform shrink-0 bg-white ring-1 ring-roseRing/20">
                    <div class="leading-tight">
                        <span class="block font-heading font-bold text-lg sm:text-xl text-brandBlue-dark"><?= e(t('brandName')) ?></span>
                        <span class="block text-xs text-forest font-medium"><?= e(t('doctorShortName')) ?> • <span class="text-terracotta"><?= e(t('badgeRegShort')) ?></span></span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center space-x-5 xl:space-x-6 font-heading font-medium text-sm xl:text-[15px] text-gray-700">
                    <a href="<?= e(page_url('home')) ?>" class="nav-link <?= $activePage === 'home' ? 'active' : '' ?> hover:text-forest"><?= e(t('navHome')) ?></a>
                    <a href="<?= e(page_url('about')) ?>" class="nav-link <?= $activePage === 'about' ? 'active' : '' ?> hover:text-forest"><?= e(t('navAbout')) ?></a>
                    <a href="<?= e(page_url('services')) ?>" class="nav-link <?= $activePage === 'services' ? 'active' : '' ?> hover:text-forest"><?= e(t('navServices')) ?></a>
                    <a href="<?= e(page_url('gallery')) ?>" class="nav-link <?= $activePage === 'gallery' ? 'active' : '' ?> hover:text-forest"><?= e(t('navGallery')) ?></a>
                    <a href="<?= e(page_url('appointment')) ?>" class="nav-link <?= $activePage === 'appointment' ? 'active' : '' ?> hover:text-forest"><?= e(t('navAppointment')) ?></a>
                    <a href="<?= e(page_url('track')) ?>" class="nav-link <?= $activePage === 'track' ? 'active' : '' ?> hover:text-forest"><?= e(t('navTrack')) ?></a>
                    <a href="<?= e(page_url('contact')) ?>" class="nav-link <?= $activePage === 'contact' ? 'active' : '' ?> hover:text-forest"><?= e(t('navContact')) ?></a>
                </nav>

                <!-- Right Actions -->
                <div class="flex items-center gap-2.5">
                    <?php if ($isStatic):
                        $staticFile = ($activePage === 'home' ? 'index' : $activePage) . '.html';
                    ?>
                        <a href="<?= e(is_bn() ? 'en/' . $staticFile : '../' . $staticFile) ?>"
                           class="inline-flex items-center gap-1.5 bg-brandBlue-soft hover:bg-brandBlue hover:text-white text-brandBlue border border-brandBlue/25 font-heading font-semibold text-xs sm:text-sm px-3.5 py-2 rounded-full transition-all shadow-sm">
                            <i class="fa-solid fa-globe text-sm"></i>
                            <span><?= is_bn() ? 'EN' : 'বাংলা' ?></span>
                        </a>
                    <?php else: ?>
                        <a href="<?= e(lang_switch_url(is_bn() ? 'en' : 'bn')) ?>"
                           aria-label="Switch Language"
                           class="inline-flex items-center gap-1.5 bg-brandBlue-soft hover:bg-brandBlue hover:text-white text-brandBlue border border-brandBlue/25 font-heading font-semibold text-xs sm:text-sm px-3.5 py-2 rounded-full transition-all shadow-sm">
                            <i class="fa-solid fa-globe text-sm"></i>
                            <span><?= is_bn() ? 'EN' : 'বাংলা' ?></span>
                        </a>
                    <?php endif; ?>

                    <a href="<?= e(page_url('appointment')) ?>"
                       class="hidden md:inline-flex items-center gap-2 bg-terracotta hover:bg-terracotta-dark text-white font-heading font-semibold text-sm px-5 py-2.5 rounded-full shadow-md hover:shadow-lg transition-all">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span><?= e(t('navCta')) ?></span>
                    </a>

                    <button id="mobile-menu-btn" type="button" aria-label="Toggle Menu"
                            class="lg:hidden p-2 rounded-xl text-forest hover:bg-mint transition-colors">
                        <i id="menu-icon" class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown Navigation -->
        <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-mint shadow-xl">
            <div class="px-4 py-4 space-y-1.5 font-heading font-medium">
                <a href="<?= e(page_url('home')) ?>" class="px-4 py-3 rounded-xl <?= $activePage === 'home' ? 'bg-mint text-forest font-bold' : 'hover:bg-mint text-charcoal' ?> flex items-center gap-3">
                    <i class="fa-solid fa-house text-forest w-5"></i><span><?= e(t('navHome')) ?></span>
                </a>
                <a href="<?= e(page_url('about')) ?>" class="px-4 py-3 rounded-xl <?= $activePage === 'about' ? 'bg-mint text-forest font-bold' : 'hover:bg-mint text-charcoal' ?> flex items-center gap-3">
                    <i class="fa-solid fa-user-doctor text-forest w-5"></i><span><?= e(t('navAbout')) ?></span>
                </a>
                <a href="<?= e(page_url('services')) ?>" class="px-4 py-3 rounded-xl <?= $activePage === 'services' ? 'bg-mint text-forest font-bold' : 'hover:bg-mint text-charcoal' ?> flex items-center gap-3">
                    <i class="fa-solid fa-notes-medical text-forest w-5"></i><span><?= e(t('navServices')) ?></span>
                </a>
                <a href="<?= e(page_url('gallery')) ?>" class="px-4 py-3 rounded-xl <?= $activePage === 'gallery' ? 'bg-mint text-forest font-bold' : 'hover:bg-mint text-charcoal' ?> flex items-center gap-3">
                    <i class="fa-solid fa-photo-film text-forest w-5"></i><span><?= e(t('navGallery')) ?></span>
                </a>
                <a href="<?= e(page_url('appointment')) ?>" class="px-4 py-3 rounded-xl <?= $activePage === 'appointment' ? 'bg-mint text-forest font-bold' : 'hover:bg-mint text-charcoal' ?> flex items-center gap-3">
                    <i class="fa-regular fa-calendar-check text-forest w-5"></i><span><?= e(t('navAppointment')) ?></span>
                </a>
                <a href="<?= e(page_url('track')) ?>" class="px-4 py-3 rounded-xl <?= $activePage === 'track' ? 'bg-mint text-forest font-bold' : 'hover:bg-mint text-charcoal' ?> flex items-center gap-3">
                    <i class="fa-solid fa-magnifying-glass text-forest w-5"></i><span><?= e(t('navTrack')) ?></span>
                </a>
                <a href="<?= e(page_url('contact')) ?>" class="px-4 py-3 rounded-xl <?= $activePage === 'contact' ? 'bg-mint text-forest font-bold' : 'hover:bg-mint text-charcoal' ?> flex items-center gap-3">
                    <i class="fa-solid fa-location-dot text-forest w-5"></i><span><?= e(t('navContact')) ?></span>
                </a>
                <?php if (!$isStatic): ?>
                <a href="admin.php" class="px-4 py-3 rounded-xl hover:bg-mint text-gray-500 text-sm flex items-center gap-3 border-t border-gray-100 mt-2 pt-3">
                    <i class="fa-solid fa-lock text-forest w-5"></i><span><?= is_bn() ? 'ডাক্তার প্যানেল (Admin)' : 'Doctor Panel (Admin)' ?></span>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="flex-grow">
