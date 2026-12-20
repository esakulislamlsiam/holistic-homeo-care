<?php
declare(strict_types=1);

/**
 * Shared Site Header & Navigation
 * Expected variables before include:
 *   $activePage      (string): home|about|services|gallery|appointment|track|contact|admin
 *   $pageTitle       (string): Optional custom title
 *   $pageDescription (string): Optional custom SEO description
 *   $extraJsonLd     (array):  Optional extra JSON-LD graph nodes (e.g. FAQPage)
 */
$activePage = $activePage ?? 'home';
$pageTitle = $pageTitle ?? (t('brandName') . ' | ' . t('doctorFullName'));
$chamberStatus = get_chamber_status();
$isStatic = STATIC_EXPORT;
$siteHost = preg_replace('#^https?://#i', '', trim((string) clinic_cfg('website', 'holistichomeobd.com')));
$siteOrigin = 'https://' . rtrim($siteHost !== '' ? $siteHost : 'holistichomeobd.com', '/');
$canonicalPath = ($activePage === 'home' ? '/' : '/' . $activePage . ($isStatic ? '.html' : '.php'));
$bnUrl = $siteOrigin . $canonicalPath;
$enUrl = $siteOrigin . '/en' . $canonicalPath;
$canonicalUrl = is_bn() ? $bnUrl : $enUrl;
$pageDesc = $pageDescription ?? (t('doctorFullName') . ' — ' . t('heroSubtitle') . ' ' . t('trustChamberText'));
$fees = clinic_cfg('fees', CLINIC_CONFIG['fees']);
$ogImage = $siteOrigin . '/' . ltrim(get_doctor_portrait(), '/');
$robotsContent = ($activePage === 'admin') ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1';

$fontHref = is_bn()
    ? 'https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap'
    : 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap';

$schemaGraph = [
    [
        '@type' => 'MedicalClinic',
        '@id'   => $siteOrigin . '/#clinic',
        'name'  => t('brandName'),
        'alternateName' => 'Holistic Homeo Care',
        'url'   => $siteOrigin . '/',
        'logo'  => $siteOrigin . '/assets/images/logo.png',
        'image' => $ogImage,
        'description' => t('heroSubtitle'),
        'telephone' => ['+88' . clinic_cfg('phone_primary'), '+88' . clinic_cfg('phone_sec')],
        'email' => clinic_cfg('email'),
        'priceRange' => ($fees['followup'] ?? 200) . '-' . ($fees['online'] ?? 300) . ' BDT',
        'medicalSpecialty' => 'Homeopathic',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Gayeshpur Bazar',
            'addressLocality' => 'Pabna',
            'addressRegion' => 'Rajshahi',
            'addressCountry' => 'BD',
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Saturday', 'Monday', 'Wednesday'],
                'opens' => '09:00',
                'closes' => '13:00',
            ],
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
                'opens' => '15:00',
                'closes' => '20:00',
            ],
        ],
        'founder' => ['@id' => $siteOrigin . '/#physician'],
    ],
    [
        '@type' => 'Physician',
        '@id'   => $siteOrigin . '/#physician',
        'name'  => t('doctorFullName'),
        'alternateName' => 'Dr. Md. Shamim Khan',
        'jobTitle' => t('aboutDesignation'),
        'description' => t('trustDegreeText') . '. ' . t('trustTrainingText'),
        'image' => $ogImage,
        'url' => $siteOrigin . '/about' . ($isStatic ? '.html' : '.php'),
        'medicalSpecialty' => 'Homeopathic Medicine',
        'worksFor' => ['@id' => $siteOrigin . '/#clinic'],
    ],
    [
        '@type' => 'WebSite',
        '@id'   => $siteOrigin . '/#website',
        'url'   => $siteOrigin . '/',
        'name'  => t('brandName'),
        'inLanguage' => is_bn() ? 'bn-BD' : 'en-US',
    ],
];
if ($activePage !== 'home' && $activePage !== 'admin') {
    $schemaGraph[] = [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => t('navHome'), 'item' => $siteOrigin . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $pageTitle, 'item' => $canonicalUrl],
        ],
    ];
}
if (!empty($extraJsonLd) && is_array($extraJsonLd)) {
    foreach ($extraJsonLd as $node) {
        $schemaGraph[] = $node;
    }
}
?>
<!DOCTYPE html>
<html lang="<?= e(APP_LANG) ?>" class="scroll-smooth overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <meta name="robots" content="<?= e($robotsContent) ?>">
    <meta name="theme-color" content="#2B8A4E">
    <link rel="icon" type="image/png" href="<?= e(asset_url('assets/images/logo.png')) ?>">
    <link rel="apple-touch-icon" href="<?= e(asset_url('assets/images/logo.png')) ?>">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
<?php if ($activePage !== 'admin'): ?>
    <link rel="alternate" hreflang="bn" href="<?= e($bnUrl) ?>">
    <link rel="alternate" hreflang="en" href="<?= e($enUrl) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= e($bnUrl) ?>">
<?php endif; ?>

    <!-- Open Graph & Twitter Card -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="<?= is_bn() ? 'bn_BD' : 'en_US' ?>">
    <meta property="og:site_name" content="<?= e(t('brandName')) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDesc) ?>">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:image:alt" content="<?= e(t('doctorFullName') . ' — ' . t('brandName')) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDesc) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">

    <!-- Resource Hints & LCP Preload -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
<?php if ($activePage === 'home' || $activePage === 'about'): ?>
    <link rel="preload" as="image" href="<?= e(optimized_asset_url(get_doctor_portrait())) ?>" fetchpriority="high">
<?php endif; ?>

    <!-- Compiled Minified Tailwind CSS Bundle (Zero Runtime JS Overhead) -->
    <link rel="stylesheet" href="<?= e(versioned_asset_url('assets/css/styles.min.css')) ?>">

    <!-- Non-Blocking Fonts & Icons -->
    <link rel="preload" as="style" href="<?= e($fontHref) ?>" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="<?= e($fontHref) ?>"></noscript>

    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"></noscript>

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $schemaGraph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body class="lang-<?= e(APP_LANG) ?> bg-white text-charcoal antialiased pb-24 md:pb-0 flex flex-col min-h-screen overflow-x-hidden"
      data-static-mode="<?= $isStatic ? '1' : '0' ?>"
      data-lang="<?= e(APP_LANG) ?>"
      data-wa-number="<?= e(clinic_cfg('whatsapp_intl')) ?>">

    <!-- ==================== TOP LIVE STATUS & QUICK CONTACT BAR ==================== -->
    <div class="h-1 w-full bg-gradient-to-r from-roseRing via-brandBlue to-forest no-print"></div>
    <div class="bg-forest-dark text-white text-xs py-1.5 sm:py-2 border-b border-white/10 no-print">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2 min-w-0 max-w-full">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-[11px] font-medium max-w-full <?= e($chamberStatus['badge_cls']) ?>">
                    <span class="w-2 h-2 rounded-full shrink-0 <?= e($chamberStatus['dot_cls']) ?>"></span>
                    <span class="truncate"><?= e(is_bn() ? $chamberStatus['label_bn'] : $chamberStatus['label_en']) ?></span>
                </span>
            </div>
            <div class="hidden sm:flex items-center gap-4 text-mint/90 shrink-0">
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
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-sm border-b border-stone-200 no-print">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-2 min-h-[4.25rem] sm:min-h-[5rem] py-2">
                <!-- Brand Logo -->
                <a href="<?= e(page_url('home')) ?>" class="flex items-center gap-2 sm:gap-3 group text-left min-w-0 flex-1 pr-1">
                    <img src="<?= e(asset_url('assets/images/logo.png')) ?>" alt="<?= e(t('brandName')) ?>"
                         width="48" height="48" decoding="async"
                         class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-contain shadow-sm group-hover:scale-105 transition-transform shrink-0 bg-white ring-1 ring-stone-200">
                    <div class="leading-snug min-w-0">
                        <span class="block font-heading font-bold text-[15px] sm:text-xl text-brandBlue-dark truncate"><?= e(t('brandName')) ?></span>
                        <span class="block text-[11px] sm:text-xs text-forest font-medium truncate">
                            <?= e(t('doctorShortName')) ?>
                            <span class="hidden sm:inline text-stone-300 mx-0.5">•</span>
                            <span class="hidden sm:inline text-terracotta"><?= e(t('badgeRegShort')) ?></span>
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center space-x-5 xl:space-x-6 font-heading font-medium text-sm xl:text-[15px] text-gray-700 shrink-0">
                    <a href="<?= e(page_url('home')) ?>" class="nav-link <?= $activePage === 'home' ? 'active' : '' ?> hover:text-forest"><?= e(t('navHome')) ?></a>
                    <a href="<?= e(page_url('about')) ?>" class="nav-link <?= $activePage === 'about' ? 'active' : '' ?> hover:text-forest"><?= e(t('navAbout')) ?></a>
                    <a href="<?= e(page_url('services')) ?>" class="nav-link <?= $activePage === 'services' ? 'active' : '' ?> hover:text-forest"><?= e(t('navServices')) ?></a>
                    <a href="<?= e(page_url('gallery')) ?>" class="nav-link <?= $activePage === 'gallery' ? 'active' : '' ?> hover:text-forest"><?= e(t('navGallery')) ?></a>
                    <a href="<?= e(page_url('appointment')) ?>" class="nav-link <?= $activePage === 'appointment' ? 'active' : '' ?> hover:text-forest"><?= e(t('navAppointment')) ?></a>
                    <a href="<?= e(page_url('track')) ?>" class="nav-link <?= $activePage === 'track' ? 'active' : '' ?> hover:text-forest"><?= e(t('navTrack')) ?></a>
                    <a href="<?= e(page_url('contact')) ?>" class="nav-link <?= $activePage === 'contact' ? 'active' : '' ?> hover:text-forest"><?= e(t('navContact')) ?></a>
                </nav>

                <!-- Right Actions -->
                <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                    <?php if ($isStatic):
                        $staticFile = ($activePage === 'home' ? 'index' : $activePage) . '.html';
                    ?>
                        <a href="<?= e(is_bn() ? 'en/' . $staticFile : '../' . $staticFile) ?>"
                           class="inline-flex items-center gap-1 sm:gap-1.5 bg-brandBlue-soft hover:bg-brandBlue hover:text-white text-brandBlue border border-brandBlue/25 font-heading font-semibold text-xs sm:text-sm px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-full transition-all shadow-sm">
                            <i class="fa-solid fa-globe text-xs sm:text-sm"></i>
                            <span><?= is_bn() ? 'EN' : 'বাংলা' ?></span>
                        </a>
                    <?php else: ?>
                        <a href="<?= e(lang_switch_url(is_bn() ? 'en' : 'bn')) ?>"
                           aria-label="Switch Language"
                           class="inline-flex items-center gap-1 sm:gap-1.5 bg-brandBlue-soft hover:bg-brandBlue hover:text-white text-brandBlue border border-brandBlue/25 font-heading font-semibold text-xs sm:text-sm px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-full transition-all shadow-sm">
                            <i class="fa-solid fa-globe text-xs sm:text-sm"></i>
                            <span><?= is_bn() ? 'EN' : 'বাংলা' ?></span>
                        </a>
                    <?php endif; ?>

                    <a href="<?= e(page_url('appointment')) ?>"
                       class="hidden md:inline-flex items-center gap-2 bg-terracotta hover:bg-terracotta-dark text-white font-heading font-semibold text-sm px-5 py-2.5 rounded-full shadow-sm hover:shadow transition-all">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span><?= e(t('navCta')) ?></span>
                    </a>

                    <button id="mobile-menu-btn" type="button" aria-label="Toggle Menu"
                            class="lg:hidden p-1.5 sm:p-2 rounded-lg text-forest hover:bg-mint transition-colors">
                        <i id="menu-icon" class="fa-solid fa-bars text-xl sm:text-2xl"></i>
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
