<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'gallery';
$pageTitle  = t('navGallery') . ' | ' . t('brandName');
$pageDescription = is_bn()
    ? 'হলিস্টিক হোমিও কেয়ারের আসল রোগী সুস্থতার কেস গ্যালারি — ১৫টি ক্লিনিক্যাল ছবি ও ৭টি রোগীর ভিডিও অভিজ্ঞতা (একজিমা, চর্মরোগ, ক্ষত ও শিশু রোগ)।'
    : 'Real patient recovery gallery at Holistic Homeo Care — 15 clinical case photographs and 7 patient case videos covering eczema, chronic skin care, ulcers & pediatrics.';
$caseMedia  = get_case_media();

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-16 bg-mint-soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-2xl mx-auto space-y-3">
            <span class="inline-block bg-white border border-brandBlue/25 text-brandBlue font-heading font-semibold text-xs px-4 py-1 rounded-full">
                <?= e(t('galleryTag')) ?>
            </span>
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-charcoal"><?= t('galleryHeading') ?></h1>
            <p class="text-gray-600 text-sm sm:text-base"><?= e(t('gallerySub')) ?></p>
            <div class="inline-flex items-center gap-2 bg-terracotta-soft border border-terracotta/30 text-terracotta-dark font-heading font-bold text-xs sm:text-sm px-4 py-1.5 rounded-xl">
                <i class="fa-solid fa-heart-pulse text-roseRing"></i>
                <span>“<?= e(t('motto')) ?>”</span>
            </div>
        </div>

        <!-- All 7 Patient Case Videos -->
        <div class="space-y-6">
            <h2 class="font-heading font-bold text-2xl text-brandBlue-dark flex items-center gap-2">
                <i class="fa-solid fa-video text-terracotta"></i>
                <span><?= is_bn() ? 'রোগীর ভিডিও ও কেস অভিজ্ঞতা (৭টি)' : 'Patient Case Videos (7)' ?></span>
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($caseMedia['videos'] as $vid): ?>
                    <div class="bg-white rounded-3xl p-4 border border-mint shadow-sm flex flex-col justify-between">
                        <div class="rounded-2xl overflow-hidden bg-black aspect-[9/14] max-h-96 w-full">
                            <video controls preload="none" poster="<?= e(optimized_asset_url($vid['poster'])) ?>" class="w-full h-full object-cover">
                                <source src="<?= e(asset_url($vid['file'])) ?>" type="video/mp4">
                            </video>
                        </div>
                        <div class="pt-3 px-1">
                            <span class="text-[11px] font-heading font-bold bg-brandBlue-soft text-brandBlue px-2.5 py-0.5 rounded-full">
                                <?= e(is_bn() ? $vid['tag_bn'] : $vid['tag_en']) ?>
                            </span>
                            <h3 class="font-heading font-bold text-sm text-charcoal mt-2">
                                <?= e(is_bn() ? $vid['title_bn'] : $vid['title_en']) ?>
                            </h3>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- All 15 Clinical Case Photos with Filter -->
        <div class="space-y-6 pt-4 border-t border-mint">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <h2 class="font-heading font-bold text-2xl text-forest flex items-center gap-2">
                    <i class="fa-regular fa-images"></i>
                    <span><?= is_bn() ? 'ক্লিনিক্যাল কেস ছবি (১৫টি)' : 'Clinical Case Photographs (15)' ?></span>
                </h2>
                <div class="flex flex-wrap gap-2" id="gallery-filter-btns">
                    <button type="button" data-gallery-cat="all" class="px-3.5 py-1.5 rounded-full text-xs font-heading font-semibold bg-forest text-white">
                        <?= is_bn() ? 'সবগুলো (১৫)' : 'All (15)' ?>
                    </button>
                    <button type="button" data-gallery-cat="eczema" class="px-3.5 py-1.5 rounded-full text-xs font-heading font-semibold bg-white text-gray-700 border border-mint">
                        <?= is_bn() ? 'একজিমা' : 'Eczema' ?>
                    </button>
                    <button type="button" data-gallery-cat="ulcer" class="px-3.5 py-1.5 rounded-full text-xs font-heading font-semibold bg-white text-gray-700 border border-mint">
                        <?= is_bn() ? 'ক্ষত ও আলসার' : 'Ulcer & Foot' ?>
                    </button>
                    <button type="button" data-gallery-cat="skin" class="px-3.5 py-1.5 rounded-full text-xs font-heading font-semibold bg-white text-gray-700 border border-mint">
                        <?= is_bn() ? 'চর্মরোগ' : 'Skin Care' ?>
                    </button>
                    <button type="button" data-gallery-cat="pediatric" class="px-3.5 py-1.5 rounded-full text-xs font-heading font-semibold bg-white text-gray-700 border border-mint">
                        <?= is_bn() ? 'শিশু রোগ' : 'Pediatric' ?>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                <?php foreach ($caseMedia['photos'] as $ph):
                    $imgSrc = asset_url($ph['file']);
                    $caption = is_bn() ? $ph['title_bn'] : $ph['title_en'];
                ?>
                    <div data-gallery-card data-cat="<?= e($ph['cat']) ?>"
                         class="bg-white rounded-2xl p-3 border border-mint shadow-sm hover:shadow-lg transition-all">
                        <a href="<?= e($imgSrc) ?>" target="_blank" rel="noopener noreferrer" class="block rounded-xl overflow-hidden aspect-[4/3] bg-gray-100">
                            <img src="<?= e(media_thumb_url($ph)) ?>" alt="<?= e($caption) ?>" width="480" height="360" loading="lazy" decoding="async" class="w-full h-full object-cover hover:scale-105 transition-transform">
                        </a>
                        <p class="font-heading font-semibold text-xs text-charcoal mt-2.5 px-1"><?= e($caption) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
