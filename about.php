<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';

$activePage = 'about';
$pageTitle  = t('navAbout') . ' | ' . t('brandName');
$pageDescription = is_bn()
    ? 'ডাঃ মোঃ শামীম খান — ডি.এইচ.এম.এস (ঢাকা), এম.এস.সি (প্রাণী বিদ্যা), প্রভাষক (শামসুর রহমান শরীফ হোমিওপ্যাথিক মেডিকেল কলেজ), ভারতে উন্নত প্রশিক্ষণপ্রাপ্ত ও গভঃ রেজিঃ ২৬৯১৫।'
    : 'Dr. Md. Shamim Khan (DHMS Dhaka, M.Sc. Zoology), Lecturer & Govt. Reg. 26915 Classical Homeopathic Physician trained in India, serving Pabna & online patients.';
$portrait   = optimized_asset_url(get_doctor_portrait());

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-20 bg-mint-soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-block bg-white border border-brandBlue/25 text-brandBlue font-heading font-semibold text-xs px-4 py-1 rounded-full mb-3"><?= e(t('aboutTag')) ?></span>
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-charcoal"><?= e(t('aboutHeading')) ?></h1>
            <p class="text-terracotta font-semibold mt-2"><?= e(t('aboutDesignation')) ?></p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5">
                <div class="bg-white rounded-3xl p-4 shadow-lg border border-brandBlue/15">
                    <img src="<?= e($portrait) ?>" alt="<?= e(t('doctorFullName')) ?>"
                         width="760" height="1013" fetchpriority="high" decoding="async"
                         class="doctor-portrait w-full rounded-2xl aspect-[4/5] object-cover object-top">
                    <div class="mt-4 p-4 bg-mint-soft rounded-2xl border border-forest/10 space-y-2.5 text-sm">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-graduation-cap text-forest w-5"></i>
                            <span><?= e(t('trustDegreeText')) ?></span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-award text-brandBlue w-5"></i>
                            <span><?= e(t('trustTrainingText')) ?></span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-certificate text-terracotta w-5"></i>
                            <span><?= e(t('regBadge')) ?></span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-hospital text-roseRing w-5"></i>
                            <span><?= e(t('trustChamberText')) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-mint space-y-4 text-gray-700 leading-relaxed">
                    <h2 class="font-heading font-bold text-2xl text-forest"><?= e(t('aboutBioTitle')) ?></h2>
                    <p><?= e(t('aboutBioP1')) ?></p>
                    <p><?= e(t('aboutBioP2')) ?></p>
                    <p><?= e(t('aboutBioP3')) ?></p>
                </div>

                <!-- Key Medical Ethics & Highlights -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white rounded-2xl p-5 border border-mint shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-mint text-forest flex items-center justify-center mb-3">
                            <i class="fa-solid fa-seedling text-lg"></i>
                        </div>
                        <h3 class="font-heading font-bold text-charcoal mb-1">
                            <?= is_bn() ? 'পার্শ্বপ্রতিক্রিয়ামুক্ত চিকিৎসা' : 'Side-Effect-Free Care' ?>
                        </h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            <?= is_bn() ? 'শিশু, বৃদ্ধ এবং গর্ভবতী মায়েদের জন্য শতভাগ নিরাপদ ও মৃদু হোমিও ওষুধ।' : 'Gentle, non-toxic homeopathic remedies safe for children, seniors, and expecting mothers.' ?>
                        </p>
                    </div>
                    <div class="bg-white rounded-2xl p-5 border border-brandBlue/15 shadow-sm">
                        <div class="w-10 h-10 rounded-xl bg-brandBlue-soft text-brandBlue flex items-center justify-center mb-3">
                            <i class="fa-solid fa-user-lock text-lg"></i>
                        </div>
                        <h3 class="font-heading font-bold text-charcoal mb-1">
                            <?= is_bn() ? 'রোগীর শতভাগ গোপনীয়তা' : '100% Confidentiality' ?>
                        </h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            <?= is_bn() ? 'প্রতিটি রোগীর ব্যক্তিগত তথ্য ও রোগের ইতিহাস অত্যন্ত গোপন ও নিরাপদ রাখা হয়।' : 'Strict privacy for every patient record, especially gynecology and sexual wellness cases.' ?>
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="<?= e(page_url('appointment')) ?>" class="bg-terracotta hover:bg-terracotta-dark text-white font-heading font-semibold px-7 py-3.5 rounded-full shadow-md transition-all inline-flex items-center gap-2">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span><?= e(t('heroCtaPrimary')) ?></span>
                    </a>
                    <a href="<?= e(page_url('services')) ?>" class="bg-white hover:bg-brandBlue-soft text-brandBlue border border-brandBlue/25 font-heading font-semibold px-7 py-3.5 rounded-full transition-all inline-flex items-center gap-2">
                        <span><?= e(t('homeExploreBtn')) ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
