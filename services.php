<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'services';
$pageTitle  = t('navServices') . ' | ' . t('brandName');
$pageDescription = is_bn()
    ? 'জটিল ও দীর্ঘমেয়াদি রোগ, স্ত্রী রোগ (PCOS, অনিয়মিত মাসিক), শিশু রোগ, বাত-ব্যথা, অ্যালার্জি ও যৌন স্বাস্থ্যের ক্লাসিক্যাল হোমিওপ্যাথিক চিকিৎসা বিভাগসমূহ।'
    : 'Specialized classical homeopathy departments for chronic diseases, gynecology & PCOS, pediatrics & immunity, sexual health and infertility care.';
$services   = get_services_catalog();

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-20 bg-mint-soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="inline-block bg-white border border-brandBlue/25 text-brandBlue font-heading font-semibold text-xs px-4 py-1 rounded-full mb-3"><?= e(t('servicesTag')) ?></span>
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-charcoal"><?= t('servicesHeading') ?></h1>
            <p class="text-gray-600 mt-2 text-sm sm:text-base"><?= e(t('servicesSub')) ?></p>
        </div>

        <!-- Category Filter Tabs + Search -->
        <div class="max-w-4xl mx-auto mb-10 space-y-4">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-brandBlue/60"></i>
                <input id="symptom-search-input" type="search"
                       placeholder="<?= is_bn() ? 'রোগের নাম বা লক্ষণ লিখে খুঁজুন...' : 'Search disease or symptoms...' ?>"
                       class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-white border border-brandBlue/25 shadow-sm focus:border-brandBlue focus:ring-2 focus:ring-brandBlue/20 outline-none text-sm">
            </div>
            <div class="flex flex-wrap justify-center gap-2">
                <button type="button" data-filter-cat="all" class="px-4 py-2 rounded-full text-xs sm:text-sm font-heading font-semibold bg-forest text-white shadow-sm transition-all">
                    <?= is_bn() ? 'সকল বিভাগ' : 'All Departments' ?>
                </button>
                <?php foreach ($services as $srv): ?>
                    <button type="button" data-filter-cat="<?= e($srv['id']) ?>" class="px-4 py-2 rounded-full text-xs sm:text-sm font-heading font-semibold bg-white text-gray-700 border border-mint hover:border-forest/30 transition-all">
                        <?= e(is_bn() ? $srv['title_bn'] : $srv['title_en']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Detailed Service Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
            <?php foreach ($services as $srv):
                $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                $desc  = is_bn() ? $srv['desc_bn'] : $srv['desc_en'];
                $conds = is_bn() ? $srv['conditions_bn'] : $srv['conditions_en'];
                $keywords = $title . ' ' . $desc . ' ' . implode(' ', $conds) . ' ' . $srv['title_bn'] . ' ' . $srv['title_en'];
            ?>
                <div data-service-card data-category="<?= e($srv['id']) ?>" data-keywords="<?= e($keywords) ?>"
                     class="bg-white rounded-3xl p-7 shadow-sm border border-mint flex flex-col justify-between hover:shadow-xl transition-all">
                    <div class="flex flex-col sm:flex-row gap-5">
                        <div class="w-16 h-16 rounded-2xl <?= e($srv['color_bg']) ?> flex items-center justify-center shrink-0">
                            <i class="<?= e($srv['icon']) ?> text-3xl"></i>
                        </div>
                        <div>
                            <h2 class="font-heading font-bold text-xl text-charcoal mb-2"><?= e($title) ?></h2>
                            <p class="text-gray-600 text-sm leading-relaxed mb-4"><?= e($desc) ?></p>
                            <div class="flex flex-wrap gap-2 mb-5">
                                <?php foreach ($conds as $c): ?>
                                    <span class="text-xs bg-mint-soft text-forest border border-forest/15 px-3 py-1 rounded-full font-medium">
                                        <i class="fa-solid fa-check text-[10px] mr-1"></i><?= e($c) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                        <span class="text-xs text-gray-500">
                            <i class="fa-solid fa-shield-halved text-forest mr-1"></i>
                            <?= is_bn() ? 'পার্শ্বপ্রতিক্রিয়ামুক্ত চিকিৎসা' : 'Side-effect free care' ?>
                        </span>
                        <a href="<?= e(page_url('appointment', ['service' => $srv['id']])) ?>"
                           class="inline-flex items-center gap-2 bg-terracotta hover:bg-terracotta-dark text-white font-heading font-semibold text-xs sm:text-sm px-5 py-2.5 rounded-full transition-all">
                            <span><?= is_bn() ? 'সিরিয়াল নিন' : 'Book Serial' ?></span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
