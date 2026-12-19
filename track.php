<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'track';
$pageTitle  = t('navTrack') . ' | ' . t('brandName');
$pageDescription = is_bn()
    ? 'আপনার সিরিয়াল কোড বা মোবাইল নম্বর দিয়ে হলিস্টিক হোমিও কেয়ারের লাইভ অ্যাপয়েন্টমেন্ট সিরিয়াল স্ট্যাটাস যাচাই করুন।'
    : 'Track your live appointment serial status at Holistic Homeo Care using your serial code or mobile number.';

$query   = trim((string) ($_GET['q'] ?? ''));
$results = (!STATIC_EXPORT && $query !== '') ? find_appointments_by_query($query) : [];
$slots   = get_time_slots();

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-20 bg-mint-soft">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center space-y-3">
            <span class="inline-block bg-white border border-brandBlue/25 text-brandBlue font-heading font-semibold text-xs px-4 py-1 rounded-full">
                <?= is_bn() ? 'লাইভ সিরিয়াল যাচাই' : 'Live Serial Verification' ?>
            </span>
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-charcoal">
                <?= is_bn() ? 'আপনার <span class="text-forest">সিরিয়াল স্ট্যাটাস</span> দেখুন' : 'Track Your <span class="text-forest">Appointment Serial</span>' ?>
            </h1>
            <p class="text-sm sm:text-base text-gray-600">
                <?= is_bn() ? 'বুকিংয়ের সময় পাওয়া সিরিয়াল কোড (যেমন: HHC-261219-01) অথবা মোবাইল নম্বর দিয়ে খুঁজুন।' : 'Enter your Serial Code (e.g. HHC-261219-01) or mobile number to check your status.' ?>
            </p>
        </div>

        <form id="hhc-track-form" method="GET" action="<?= e(page_url('track')) ?>" class="bg-white p-4 sm:p-6 rounded-3xl shadow-md border border-brandBlue/15 flex flex-col sm:flex-row gap-3">
            <input type="text" name="q" required value="<?= e($query) ?>"
                   placeholder="<?= is_bn() ? 'সিরিয়াল কোড বা মোবাইল নম্বর লিখুন...' : 'Enter Serial Code or Phone Number...' ?>"
                   class="flex-1 px-4 py-3.5 rounded-xl border border-gray-300 focus:border-brandBlue focus:ring-2 focus:ring-brandBlue/20 outline-none">
            <button type="submit" class="bg-terracotta hover:bg-terracotta-dark text-white font-heading font-bold px-7 py-3.5 rounded-xl shadow transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span><?= is_bn() ? 'খুঁজুন' : 'Check Status' ?></span>
            </button>
        </form>

        <div id="static-track-results" class="space-y-4">
            <?php if (!STATIC_EXPORT && $query !== ''): ?>
                <?php if (empty($results)): ?>
                    <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl p-6 text-center text-sm">
                        <i class="fa-solid fa-circle-info text-lg mb-2 block"></i>
                        <?= is_bn() ? 'দুঃখিত, এই কোড বা মোবাইল নম্বরে কোনো সিরিয়াল পাওয়া যায়নি। প্রয়োজনে সরাসরি কল করুন: ০১৭২৩-৯১৫৩৭৭' : 'No appointment found for this code or phone number. Call 01723-915377 for help.' ?>
                    </div>
                <?php else: ?>
                    <?php foreach ($results as $row):
                        $stMeta = status_meta((string) ($row['status'] ?? 'pending'));
                        $slotTxt = $slots[$row['time_slot']][APP_LANG] ?? ($row['time_slot'] ?? '');
                    ?>
                        <div class="bg-white rounded-3xl p-6 shadow-sm border border-mint flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-heading font-bold bg-mint text-forest px-3 py-1 rounded-full"><?= e($row['serial_code']) ?></span>
                                    <span class="text-xs font-bold text-gray-500"><?= is_bn() ? 'টোকেন #' . bn_digits($row['token_number']) : 'Token #' . $row['token_number'] ?></span>
                                </div>
                                <h3 class="font-heading font-bold text-lg text-charcoal pt-1"><?= e($row['name']) ?></h3>
                                <p class="text-sm text-gray-600">
                                    <i class="fa-regular fa-calendar mr-1 text-forest"></i><?= e($row['date']) ?> • <?= e($slotTxt) ?>
                                </p>
                                <p class="text-xs text-gray-500"><?= e(visit_category_label((string) ($row['visit_type'] ?? 'new'))) ?> — <?= e(bn_digits($row['fee'] ?? 500)) ?> <?= is_bn() ? 'টাকা' : 'BDT' ?></p>
                            </div>
                            <div class="flex flex-col items-start sm:items-end gap-2">
                                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-heading font-bold border <?= e($stMeta['cls']) ?>">
                                    <?= e(is_bn() ? $stMeta['bn'] : $stMeta['en']) ?>
                                </span>
                                <a href="https://wa.me/<?= e(clinic_cfg('whatsapp_intl')) ?>?text=<?= rawurlencode('Serial Query: ' . $row['serial_code']) ?>"
                                   target="_blank" rel="noopener noreferrer"
                                   class="text-xs text-forest font-semibold hover:underline">
                                    <i class="fa-brands fa-whatsapp mr-1"></i><?= is_bn() ? 'WhatsApp সহায়তা' : 'WhatsApp Support' ?>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
