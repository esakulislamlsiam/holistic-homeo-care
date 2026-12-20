<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'home';
$pageTitle  = t('brandName') . ' | ' . t('doctorFullName');
$pageDescription = is_bn()
    ? 'হলিস্টিক হোমিও কেয়ার, গয়েশপুর বাজার, পাবনা — ডাঃ মোঃ শামীম খান (ডি.এইচ.এম.এস, প্রভাষক)। অ্যালার্জি, চর্মরোগ, একজিমা, বাত-ব্যথা, মাইগ্রেন, স্ত্রী রোগ ও শিশু রোগের ক্লাসিক্যাল হোমিওপ্যাথিক চিকিৎসা ও অনলাইন সিরিয়াল।'
    : 'Holistic Homeo Care, Gayeshpur Bazar, Pabna — Dr. Md. Shamim Khan (DHMS, Lecturer). Classical side-effect-free homeopathy for chronic allergies, skin, eczema, arthritis, gynecology & child care.';
$services   = get_services_catalog();
$reviews    = get_reviews(true);
$faqs       = get_faqs();
$portraitPath = get_doctor_portrait();
$portrait     = optimized_asset_url($portraitPath);
$faqEntities  = [];
foreach ($faqs as $f) {
    $faqEntities[] = [
        '@type' => 'Question',
        'name'  => is_bn() ? $f['q_bn'] : $f['q_en'],
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text'  => is_bn() ? $f['a_bn'] : $f['a_en'],
        ],
    ];
}
$extraJsonLd = [
    [
        '@type' => 'FAQPage',
        'mainEntity' => $faqEntities,
    ],
];

// Handle optional review submission on home page
$reviewSuccess = false;
$reviewError   = '';
if (!STATIC_EXPORT && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'submit_review') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $reviewError = is_bn() ? 'নিরাপত্তা যাচাই ব্যর্থ হয়েছে। আবার চেষ্টা করুন।' : 'Security check failed. Please try again.';
    } else {
        $rName = trim((string) ($_POST['review_name'] ?? ''));
        $rText = trim((string) ($_POST['review_text'] ?? ''));
        if ($rName === '' || $rText === '') {
            $reviewError = is_bn() ? 'নাম এবং আপনার অভিজ্ঞতা লিখুন।' : 'Please enter your name and experience.';
        } else {
            create_review([
                'name'      => $rName,
                'location'  => trim((string) ($_POST['review_location'] ?? '')),
                'condition' => trim((string) ($_POST['review_condition'] ?? '')),
                'rating'    => (int) ($_POST['review_rating'] ?? 5),
                'text'      => $rText,
            ]);
            $reviewSuccess = true;
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<!-- ==================== HERO SECTION ==================== -->
<section class="hero-pattern pt-6 pb-10 sm:py-12 lg:py-16 border-b border-stone-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-7 text-center lg:text-left">
                <p class="inline-flex flex-wrap items-center justify-center lg:justify-start gap-x-2.5 gap-y-1 text-xs sm:text-sm font-heading font-semibold text-forest mb-3">
                    <span class="inline-flex items-center gap-1.5 text-brandBlue-dark">
                        <i class="fa-solid fa-certificate text-terracotta text-xs"></i>
                        <span><?= e(t('regBadge')) ?></span>
                    </span>
                    <span class="text-stone-300 hidden sm:inline">•</span>
                    <span class="text-forest"><?= e(t('badgeLecturer')) ?></span>
                </p>

                <div class="mb-4 flex justify-center lg:justify-start">
                    <span class="inline-flex items-center gap-2 bg-white border border-terracotta/25 border-l-4 border-l-terracotta text-terracotta-dark font-heading font-bold text-xs sm:text-sm px-3.5 py-1.5 rounded-lg shadow-sm">
                        <i class="fa-solid fa-heart-pulse text-roseRing text-xs"></i>
                        <span>“<?= e(t('motto')) ?>”</span>
                    </span>
                </div>

                <h1 class="text-[1.7rem] sm:text-4xl lg:text-[2.9rem] font-heading font-bold text-charcoal leading-[1.25] mb-4">
                    <?= t('heroTitle') ?>
                </h1>

                <p class="text-sm sm:text-lg text-gray-700 leading-relaxed mb-7 max-w-2xl mx-auto lg:mx-0">
                    <strong class="text-brandBlue-dark font-bold"><?= e(t('doctorFullName')) ?></strong> —
                    <span><?= e(t('heroSubtitle')) ?></span>
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3">
                    <a href="#home-booking" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-terracotta hover:bg-terracotta-dark text-white font-heading font-semibold text-sm sm:text-base px-6 py-3.5 rounded-xl shadow-sm hover:shadow transition-all">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span><?= e(t('heroCtaPrimary')) ?></span>
                    </a>
                    <a href="tel:<?= e(clinic_cfg('phone_primary')) ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-roseRing-soft text-roseRing border border-roseRing/40 font-heading font-semibold text-sm sm:text-base px-5 py-3 rounded-xl shadow-sm transition-all">
                        <i class="fa-solid fa-phone-volume"></i>
                        <span><?= e(t('heroCtaCall')) ?></span>
                    </a>
                    <a href="<?= e(page_url('track')) ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 text-brandBlue hover:text-brandBlue-dark font-heading font-semibold text-sm px-4 py-2.5 rounded-xl hover:bg-white transition-all">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span><?= e(t('heroCtaTrack')) ?></span>
                    </a>
                </div>
            </div>

            <!-- Clean Editorial Physician Card -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="w-full max-w-sm bg-white rounded-2xl shadow-lg border border-stone-200 p-2.5 sm:p-3">
                    <div class="rounded-xl overflow-hidden bg-stone-100 aspect-[4/5]">
                        <img src="<?= e($portrait) ?>"
                             alt="<?= e(t('doctorFullName')) ?>"
                             width="760" height="1013"
                             fetchpriority="high" decoding="async"
                             class="doctor-portrait w-full h-full object-cover object-top">
                    </div>
                    <div class="pt-3.5 pb-1.5 px-2 text-center">
                        <h3 class="font-heading font-bold text-lg sm:text-xl text-charcoal"><?= e(t('doctorFullName')) ?></h3>
                        <p class="text-xs text-gray-600 mt-0.5"><?= e(t('doctorDegreesShort')) ?></p>
                        <div class="mt-2.5 pt-2.5 border-t border-stone-100 flex flex-wrap items-center justify-center gap-2 text-[11px] font-medium">
                            <span class="inline-flex items-center gap-1 bg-mint text-forest px-2.5 py-0.5 rounded-md">
                                <i class="fa-solid fa-shield-halved text-[10px]"></i>
                                <span><?= e(t('badgeRegShort')) ?></span>
                            </span>
                            <span class="inline-flex items-center gap-1 bg-brandBlue-soft text-brandBlue-dark px-2.5 py-0.5 rounded-md">
                                <i class="fa-solid fa-award text-[10px]"></i>
                                <span><?= e(t('badgeIndiaTop') . ' ' . t('badgeIndiaSub')) ?></span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== QUICK TRUST BAR ==================== -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-4 sm:p-5 shadow-sm border border-stone-200 flex items-start gap-3.5 hover:border-forest/40 transition-colors">
            <div class="w-11 h-11 rounded-lg bg-mint text-forest flex items-center justify-center shrink-0"><i class="fa-solid fa-graduation-cap text-lg"></i></div>
            <div>
                <h3 class="font-heading font-bold text-charcoal text-sm sm:text-base"><?= e(t('trustDegreeTitle')) ?></h3>
                <p class="text-xs sm:text-sm text-gray-600 mt-1 leading-snug"><?= e(t('trustDegreeText')) ?></p>
            </div>
        </div>
        <div class="bg-white rounded-xl p-4 sm:p-5 shadow-sm border border-stone-200 flex items-start gap-3.5 hover:border-brandBlue/40 transition-colors">
            <div class="w-11 h-11 rounded-lg bg-brandBlue-soft text-brandBlue flex items-center justify-center shrink-0"><i class="fa-solid fa-globe text-lg"></i></div>
            <div>
                <h3 class="font-heading font-bold text-charcoal text-sm sm:text-base"><?= e(t('trustTrainingTitle')) ?></h3>
                <p class="text-xs sm:text-sm text-gray-600 mt-1 leading-snug"><?= e(t('trustTrainingText')) ?></p>
            </div>
        </div>
        <div class="bg-white rounded-xl p-4 sm:p-5 shadow-sm border border-stone-200 flex items-start gap-3.5 hover:border-terracotta/40 transition-colors">
            <div class="w-11 h-11 rounded-lg bg-terracotta-soft text-terracotta flex items-center justify-center shrink-0"><i class="fa-solid fa-shield-halved text-lg"></i></div>
            <div>
                <h3 class="font-heading font-bold text-charcoal text-sm sm:text-base"><?= e(t('trustRegTitle')) ?></h3>
                <p class="text-xs sm:text-sm text-gray-600 mt-1 leading-snug"><?= e(t('regBadge')) ?></p>
            </div>
        </div>
        <div class="bg-white rounded-xl p-4 sm:p-5 shadow-sm border border-stone-200 flex items-start gap-3.5 hover:border-roseRing/40 transition-colors">
            <div class="w-11 h-11 rounded-lg bg-roseRing-soft text-roseRing flex items-center justify-center shrink-0"><i class="fa-solid fa-location-dot text-lg"></i></div>
            <div>
                <h3 class="font-heading font-bold text-charcoal text-sm sm:text-base"><?= e(t('trustChamberTitle')) ?></h3>
                <p class="text-xs sm:text-sm text-gray-600 mt-1 leading-snug"><?= e(t('trustChamberText')) ?></p>
            </div>
        </div>
    </div>
</section>

<!-- ==================== SCHEDULE & CONSULTATION FEES ==================== -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 sm:pb-16">
    <div class="bg-forest-dark text-white rounded-2xl p-5 sm:p-8 lg:p-10 shadow-md grid grid-cols-1 lg:grid-cols-12 gap-7 items-center border-b-4 border-terracotta">
        <div class="lg:col-span-6 space-y-4">
            <p class="text-xs font-heading font-semibold uppercase tracking-wider text-terracotta-light flex items-center gap-2">
                <i class="fa-regular fa-clock"></i>
                <span><?= e(t('hoursTag')) ?></span>
            </p>
            <h2 class="font-heading font-bold text-2xl sm:text-3xl"><?= e(t('hoursTitle')) ?></h2>
            <div class="space-y-3 text-mint/95 text-sm sm:text-base">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 border-b border-white/15 pb-2.5">
                    <span class="font-semibold"><?= e(t('hoursSatMonWedLabel')) ?></span>
                    <span class="font-heading font-bold text-terracotta-light"><?= e(t('hoursSatMonWedVal')) ?></span>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 border-b border-white/15 pb-2.5">
                    <span class="font-semibold"><?= e(t('hoursSunTueThuLabel')) ?></span>
                    <span class="font-heading font-bold text-terracotta-light"><?= e(t('hoursSunTueThuVal')) ?></span>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-1 border-b border-white/15 pb-2.5">
                    <span><?= e(t('hoursFriLabel')) ?></span>
                    <span class="font-heading font-semibold text-white"><?= e(t('hoursFriVal')) ?></span>
                </div>
                <div class="flex items-center justify-between text-xs sm:text-sm text-mint/90 pt-1">
                    <span><i class="fa-solid fa-video text-brandBlue-light mr-1.5"></i><?= is_bn() ? 'ভিডিও কল (ইমো / WhatsApp): প্রতিদিন অনলাইন পরামর্শ' : 'Video Consult (WhatsApp): Online Consultation Available' ?></span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-6 bg-white/10 rounded-xl p-5 sm:p-6 border border-white/15">
            <h3 class="font-heading font-bold text-lg sm:text-xl mb-4 flex items-center gap-2">
                <i class="fa-solid fa-hand-holding-medical text-terracotta-light"></i>
                <span><?= e(t('feesTitle')) ?></span>
            </h3>
            <?php $fees = clinic_cfg('fees', CLINIC_CONFIG['fees']); ?>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-center">
                <div class="bg-white text-charcoal rounded-xl p-3.5 shadow-sm">
                    <span class="block text-xs text-gray-500 font-medium"><?= e(t('feeNewLabel')) ?></span>
                    <span class="block font-heading font-bold text-xl text-forest mt-1"><?= e(bn_digits($fees['new'])) ?> <?= is_bn() ? 'টাকা' : 'BDT' ?></span>
                </div>
                <div class="bg-white text-charcoal rounded-xl p-3.5 shadow-sm">
                    <span class="block text-xs text-gray-500 font-medium"><?= e(t('feeFollowLabel')) ?></span>
                    <span class="block font-heading font-bold text-xl text-brandBlue mt-1"><?= e(bn_digits($fees['followup'])) ?> <?= is_bn() ? 'টাকা' : 'BDT' ?></span>
                </div>
                <div class="bg-white text-charcoal rounded-xl p-3.5 shadow-sm">
                    <span class="block text-xs text-gray-500 font-medium"><?= e(t('feeOnlineLabel')) ?></span>
                    <span class="block font-heading font-bold text-xl text-terracotta mt-1"><?= e(bn_digits($fees['online'])) ?> <?= is_bn() ? 'টাকা' : 'BDT' ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== INTERACTIVE SYMPTOM & TREATMENT FINDER ==================== -->
<section class="py-12 sm:py-14 bg-[#F7FAF8] border-y border-stone-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-8">
            <p class="text-xs font-heading font-bold uppercase tracking-wider text-brandBlue mb-2">
                <?= e(t('servicesTag')) ?>
            </p>
            <h2 class="text-2xl sm:text-4xl font-heading font-bold text-charcoal">
                <?= t('servicesHeading') ?>
            </h2>
            <p class="text-gray-600 text-sm sm:text-base mt-2"><?= e(t('servicesSub')) ?></p>
        </div>

        <!-- Search & Quick Symptom Pills -->
        <div class="max-w-2xl mx-auto mb-8 space-y-3">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-brandBlue/60"></i>
                <input id="symptom-search-input" type="search"
                       placeholder="<?= is_bn() ? 'রোগ বা লক্ষণ লিখে খুঁজুন (যেমন: অ্যালার্জি, মাইগ্রেন, টনসিল, পিসিওএস)...' : 'Search condition or symptom (e.g. allergy, migraine, tonsils, PCOS)...' ?>"
                       class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-white border border-brandBlue/25 shadow-sm focus:border-brandBlue focus:ring-2 focus:ring-brandBlue/20 outline-none text-sm">
            </div>
            <div class="flex flex-wrap items-center justify-center gap-2 text-xs">
                <?php
                $quickPills = is_bn()
                    ? ['অ্যালার্জি', 'চর্মরোগ', 'মাইগ্রেন', 'অনিয়মিত মাসিক', 'টনসিল', 'বন্ধ্যাত্ব']
                    : ['Allergy', 'Skin', 'Migraine', 'PCOS', 'Tonsils', 'Fertility'];
                foreach ($quickPills as $pill):
                ?>
                    <button type="button" data-symptom-pill="<?= e($pill) ?>"
                            class="px-3 py-1 rounded-full bg-white border border-brandBlue/25 text-brandBlue hover:bg-brandBlue hover:text-white transition-colors font-medium">
                        <?= e($pill) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($services as $srv):
                $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                $short = is_bn() ? $srv['short_bn'] : $srv['short_en'];
                $conds = is_bn() ? $srv['conditions_bn'] : $srv['conditions_en'];
                $keywords = $title . ' ' . $short . ' ' . implode(' ', $conds) . ' ' . $srv['title_bn'] . ' ' . $srv['title_en'];
            ?>
                <div data-service-card data-category="<?= e($srv['id']) ?>" data-keywords="<?= e($keywords) ?>"
                     class="bg-white rounded-3xl p-6 border border-mint shadow-sm hover:shadow-xl transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-14 h-14 rounded-2xl <?= e($srv['color_bg']) ?> flex items-center justify-center mb-4">
                            <i class="<?= e($srv['icon']) ?> text-2xl"></i>
                        </div>
                        <h3 class="font-heading font-bold text-lg text-charcoal mb-2"><?= e($title) ?></h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4"><?= e($short) ?></p>
                        <div class="flex flex-wrap gap-1.5 mb-5">
                            <?php foreach (array_slice($conds, 0, 3) as $c): ?>
                                <span class="text-[11px] bg-mint-soft text-forest border border-forest/15 px-2.5 py-0.5 rounded-full font-medium"><?= e($c) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <a href="<?= e(page_url('appointment', ['service' => $srv['id']])) ?>"
                       class="inline-flex items-center gap-1.5 text-terracotta font-heading font-bold text-sm hover:underline">
                        <span><?= is_bn() ? 'এই সমস্যার সিরিয়াল নিন' : 'Book for this condition' ?></span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-9">
            <a href="<?= e(page_url('services')) ?>" class="inline-flex items-center gap-2 border-2 border-brandBlue text-brandBlue hover:bg-brandBlue hover:text-white font-heading font-semibold px-7 py-3 rounded-full transition-all">
                <span><?= e(t('homeExploreBtn')) ?></span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- ==================== 4-STEP TREATMENT PROCESS ==================== -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-xs font-heading font-bold uppercase tracking-wider text-terracotta mb-2">
                <?= is_bn() ? 'চিকিৎসার ধাপসমূহ' : 'How Care Works' ?>
            </p>
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-charcoal">
                <?= is_bn() ? '৪ ধাপে <span class="text-forest">সঠিক হোমিওপ্যাথিক চিকিৎসা</span>' : '4-Step <span class="text-forest">Classical Homeopathic Care</span>' ?>
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php
            $steps = [
                ['01', 'fa-solid fa-clipboard-list', 'নিবিড় কেস টেকিং', 'Deep Case Taking', 'রোগীর শারীরিক ও মানসিক লক্ষণ এবং পূর্বের ইতিহাস মনোযোগ দিয়ে শোনা।', 'Detailed evaluation of physical, mental symptoms and medical history.', 'bg-forest'],
                ['02', 'fa-solid fa-microscope', 'রোগের মূল কারণ নির্ণয়', 'Root Cause Analysis', 'শুধু উপসর্গ নয়, রোগের গভীর ও মূল কারণ চিহ্নিত করা।', 'Identifying the underlying constitutional cause beyond surface symptoms.', 'bg-brandBlue'],
                ['03', 'fa-solid fa-prescription-bottle-medical', 'সঠিক ওষুধ নির্বাচন', 'Personalized Remedy', 'রোগীর প্রকৃতি অনুযায়ী পার্শ্বপ্রতিক্রিয়ামুক্ত ও বিশুদ্ধ ওষুধ নির্বাচন।', 'Safe, gentle, side-effect-free remedies tailored specifically to you.', 'bg-terracotta'],
                ['04', 'fa-solid fa-heart-pulse', 'নিয়মিত ফলো-আপ', 'Regular Follow-up', 'সুস্থ না হওয়া পর্যন্ত নিয়মিত ফলো-আপ ও প্রয়োজনীয় পরামর্শ।', 'Continuous progress tracking until complete and lasting recovery.', 'bg-roseRing'],
            ];
            foreach ($steps as $st):
            ?>
                <div class="bg-[#FAFBF9] rounded-2xl p-6 border border-stone-200 hover:border-forest/30 transition-colors">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl <?= e($st[6]) ?> text-white flex items-center justify-center shadow-sm">
                            <i class="<?= e($st[1]) ?> text-lg"></i>
                        </div>
                        <span class="font-heading font-bold text-sm text-gray-400"><?= e(is_bn() ? bn_digits($st[0]) : $st[0]) ?></span>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-charcoal mb-1.5"><?= e(is_bn() ? $st[2] : $st[3]) ?></h3>
                    <p class="text-sm text-gray-600 leading-relaxed"><?= e(is_bn() ? $st[4] : $st[5]) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ==================== ABOUT DOCTOR SUMMARY ==================== -->
<section class="py-12 sm:py-14 bg-[#F7FAF8] border-y border-stone-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-5">
                <img src="<?= e($portrait) ?>"
                     alt="<?= e(t('doctorFullName')) ?>"
                     width="760" height="1013"
                     loading="lazy" decoding="async"
                     class="w-full max-w-sm mx-auto rounded-2xl shadow-lg border border-stone-200 bg-white p-1.5 object-cover object-top aspect-[4/5]">
            </div>
            <div class="lg:col-span-7 space-y-4">
                <p class="text-xs font-heading font-bold uppercase tracking-wider text-brandBlue"><?= e(t('aboutTag')) ?></p>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-charcoal"><?= e(t('aboutHeading')) ?></h2>
                <p class="text-terracotta font-semibold text-sm sm:text-base"><?= e(t('aboutDesignation')) ?></p>
                <p class="text-gray-700 leading-relaxed text-sm sm:text-base"><?= e(t('aboutBioP1')) ?></p>
                <p class="text-gray-700 leading-relaxed text-sm sm:text-base"><?= e(t('aboutBioP2')) ?></p>
                <div class="pt-2 flex flex-wrap gap-3">
                    <a href="<?= e(page_url('about')) ?>" class="inline-flex items-center gap-2 bg-forest hover:bg-forest-dark text-white font-heading font-semibold px-6 py-3 rounded-xl shadow-sm transition-all">
                        <span><?= e(t('homeReadMoreAbout')) ?></span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== REAL CLINICAL CASE & VIDEO PREVIEW ==================== -->
<?php $caseMedia = get_case_media(); ?>
<section class="py-12 sm:py-16 bg-white border-b border-stone-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <p class="text-xs font-heading font-bold uppercase tracking-wider text-brandBlue mb-2">
                    <?= e(t('galleryTag')) ?>
                </p>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-charcoal"><?= t('galleryHeading') ?></h2>
                <p class="text-gray-600 text-sm sm:text-base mt-2 max-w-2xl"><?= e(t('gallerySub')) ?></p>
            </div>
            <a href="<?= e(page_url('gallery')) ?>" class="inline-flex items-center gap-2 bg-terracotta hover:bg-terracotta-dark text-white font-heading font-semibold text-sm px-5 py-3 rounded-xl shadow-sm transition-all shrink-0 self-start md:self-auto">
                <i class="fa-solid fa-photo-film"></i>
                <span><?= is_bn() ? 'সকল ১৫টি ছবি ও ৭টি ভিডিও দেখুন' : 'View All 15 Photos & 7 Videos' ?></span>
            </a>
        </div>

        <!-- Featured 3 Videos -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <?php foreach (array_slice($caseMedia['videos'], 0, 3) as $vid): ?>
                <div class="bg-mint-soft rounded-3xl p-4 border border-mint shadow-sm flex flex-col justify-between">
                    <div class="rounded-2xl overflow-hidden bg-black aspect-[9/14] max-h-80 mx-auto w-full">
                        <video controls preload="none" poster="<?= e(optimized_asset_url($vid['poster'])) ?>" class="w-full h-full object-cover">
                            <source src="<?= e(asset_url($vid['file'])) ?>" type="video/mp4">
                        </video>
                    </div>
                    <div class="pt-3 px-1">
                        <span class="text-[11px] font-heading font-bold bg-white text-brandBlue border border-brandBlue/20 px-2.5 py-0.5 rounded-full">
                            <?= e(is_bn() ? $vid['tag_bn'] : $vid['tag_en']) ?>
                        </span>
                        <h3 class="font-heading font-bold text-sm text-charcoal mt-2">
                            <?= e(is_bn() ? $vid['title_bn'] : $vid['title_en']) ?>
                        </h3>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Featured 4 Clinical Case Photos -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <?php foreach (array_slice($caseMedia['photos'], 0, 4) as $ph): ?>
                <a href="<?= e(page_url('gallery')) ?>" class="group bg-mint-soft rounded-2xl p-2.5 border border-mint hover:border-brandBlue/30 hover:shadow-md transition-all">
                    <div class="rounded-xl overflow-hidden aspect-[4/3] bg-gray-100">
                        <img src="<?= e(media_thumb_url($ph)) ?>" alt="<?= e(is_bn() ? $ph['title_bn'] : $ph['title_en']) ?>"
                             width="480" height="360" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                    </div>
                    <p class="font-heading font-semibold text-xs text-charcoal mt-2 px-1 line-clamp-2">
                        <?= e(is_bn() ? $ph['title_bn'] : $ph['title_en']) ?>
                    </p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ==================== SMART INLINE APPOINTMENT FORM ==================== -->
<section id="home-booking" class="py-12 sm:py-16 bg-[#F7FAF8]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php require __DIR__ . '/includes/booking_widget.php'; ?>
    </div>
</section>

<!-- ==================== PATIENT TESTIMONIALS + SHARE REVIEW ==================== -->
<section class="py-12 sm:py-16 bg-[#F7FAF8] border-t border-stone-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-xs font-heading font-bold uppercase tracking-wider text-terracotta mb-2"><?= e(t('reviewTag')) ?></p>
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-charcoal"><?= e(t('reviewHeading')) ?></h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-10">
            <?php foreach (array_slice($reviews, 0, 6) as $rev): ?>
                <div class="bg-white rounded-2xl p-6 border border-stone-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="text-terracotta text-sm">
                                <?php for ($i = 0; $i < (int) ($rev['rating'] ?? 5); $i++): ?>
                                    <i class="fa-solid fa-star"></i>
                                <?php endfor; ?>
                            </div>
                            <span class="text-[11px] bg-brandBlue-soft text-brandBlue-dark font-semibold px-2.5 py-0.5 rounded-md">
                                <?= e(is_bn() ? ($rev['condition_bn'] ?? '') : ($rev['condition_en'] ?? '')) ?>
                            </span>
                        </div>
                        <p class="text-gray-700 text-sm leading-relaxed italic mb-4">
                            "<?= e(is_bn() ? ($rev['text_bn'] ?? '') : ($rev['text_en'] ?? '')) ?>"
                        </p>
                    </div>
                    <p class="font-heading font-bold text-forest text-sm">
                        — <?= e(is_bn() ? ($rev['name_bn'] ?? '') : ($rev['name_en'] ?? '')) ?>, <?= e(is_bn() ? ($rev['location_bn'] ?? '') : ($rev['location_en'] ?? '')) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (!STATIC_EXPORT): ?>
        <div class="max-w-2xl mx-auto bg-white rounded-2xl p-6 sm:p-8 border border-stone-200 shadow-sm">
            <h3 class="font-heading font-bold text-lg text-charcoal mb-3 flex items-center gap-2">
                <i class="fa-regular fa-comment-dots text-forest"></i>
                <span><?= is_bn() ? 'চিকিৎসা নেওয়ার পর আপনার অভিজ্ঞতা লিখুন' : 'Share Your Treatment Experience' ?></span>
            </h3>
            <?php if ($reviewSuccess): ?>
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 text-sm mb-3">
                    <?= is_bn() ? 'ধন্যবাদ! আপনার মতামতটি গ্রহণ করা হয়েছে এবং ডাক্তারের অনুমোদনের পর সাইটে প্রদর্শিত হবে।' : 'Thank you! Your review has been submitted and will appear after moderation.' ?>
                </div>
            <?php elseif ($reviewError !== ''): ?>
                <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 text-sm mb-3"><?= e($reviewError) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php#reviews" class="space-y-3" id="reviews">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="submit_review">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <input type="text" name="review_name" required placeholder="<?= is_bn() ? 'আপনার নাম *' : 'Your Name *' ?>" class="px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-forest outline-none">
                    <input type="text" name="review_location" placeholder="<?= is_bn() ? 'এলাকা (যেমন: পাবনা)' : 'Area (e.g. Pabna)' ?>" class="px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-forest outline-none">
                    <input type="text" name="review_condition" placeholder="<?= is_bn() ? 'রোগ (যেমন: অ্যালার্জি)' : 'Condition (e.g. Allergy)' ?>" class="px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-forest outline-none">
                </div>
                <textarea name="review_text" rows="2" required placeholder="<?= is_bn() ? 'আপনার অভিজ্ঞতা লিখুন...' : 'Write your feedback...' ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm focus:border-forest outline-none"></textarea>
                <button type="submit" class="bg-forest hover:bg-forest-dark text-white font-heading font-semibold text-sm px-5 py-2.5 rounded-xl transition-all">
                    <?= is_bn() ? 'মতামত পাঠান' : 'Submit Review' ?>
                </button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ==================== PATIENT FAQ ACCORDION ==================== -->
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8 sm:mb-10">
            <p class="text-xs font-heading font-bold uppercase tracking-wider text-forest mb-2">FAQ</p>
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-charcoal">
                <?= is_bn() ? 'সাধারণ <span class="text-forest">প্রশ্ন ও উত্তর</span>' : 'Frequently Asked <span class="text-forest">Questions</span>' ?>
            </h2>
        </div>

        <div class="space-y-3">
            <?php foreach ($faqs as $idx => $faq): ?>
                <div class="bg-[#FAFBF9] rounded-xl border border-stone-200 overflow-hidden">
                    <button type="button" data-faq-btn
                            class="w-full px-5 sm:px-6 py-4 text-left flex items-center justify-between gap-4 font-heading font-bold text-sm sm:text-base text-charcoal hover:text-forest transition-colors">
                        <span><?= e(is_bn() ? $faq['q_bn'] : $faq['q_en']) ?></span>
                        <i class="fa-solid fa-chevron-down faq-icon text-forest transition-transform shrink-0 <?= $idx === 0 ? 'rotate-180' : '' ?>"></i>
                    </button>
                    <div class="px-5 sm:px-6 pb-5 text-sm text-gray-700 leading-relaxed <?= $idx === 0 ? '' : 'hidden' ?>">
                        <?= e(is_bn() ? $faq['a_bn'] : $faq['a_en']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ==================== CHAMBER LOCATION PREVIEW ==================== -->
<section class="py-12 sm:py-14 bg-[#F7FAF8] border-t border-stone-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-5 space-y-4">
            <p class="text-xs font-heading font-bold uppercase tracking-wider text-brandBlue">
                <?= e(t('contactTag')) ?>
            </p>
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-brandBlue-dark"><?= e(t('brandName')) ?></h2>
            <p class="text-gray-700"><?= e(is_bn() ? clinic_cfg('address_bn') : clinic_cfg('address_en')) ?></p>
            <div class="space-y-1 font-heading font-bold text-lg">
                <a href="tel:<?= e(clinic_cfg('phone_primary')) ?>" class="block text-roseRing hover:underline">
                    <?= e(is_bn() ? clinic_cfg('phone_primary_bn') : clinic_cfg('phone_primary_fmt')) ?>
                </a>
                <a href="tel:<?= e(clinic_cfg('phone_sec')) ?>" class="block text-forest hover:underline">
                    <?= e(is_bn() ? clinic_cfg('phone_sec_bn') : clinic_cfg('phone_sec_fmt')) ?>
                </a>
            </div>
            <p class="text-sm text-gray-600 break-words">
                <?= e(clinic_cfg('email')) ?> |
                <a href="https://<?= e(preg_replace('#^https?://#i', '', clinic_cfg('website'))) ?>" class="text-brandBlue font-semibold hover:underline"><?= e(clinic_cfg('website')) ?></a>
            </p>
            <a href="<?= e(page_url('contact')) ?>" class="inline-flex items-center gap-2 bg-terracotta hover:bg-terracotta-dark text-white font-heading font-semibold text-sm px-5 py-2.5 rounded-xl transition-all">
                <span><?= is_bn() ? 'মেসেজ পাঠান ও ম্যাপ দেখুন' : 'Send Message & Directions' ?></span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
        <div class="lg:col-span-7 rounded-2xl overflow-hidden shadow-md border border-stone-200 h-72 bg-white p-1.5">
            <iframe title="Gayeshpur Bazar Map" src="https://maps.google.com/maps?q=Gayeshpur%20Bazar,%20Pabna,%20Bangladesh&t=&z=14&ie=UTF8&iwloc=&output=embed" class="w-full h-full rounded-xl border-0" loading="lazy"></iframe>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
