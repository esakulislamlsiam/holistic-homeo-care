<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'appointment';
$pageTitle  = t('navAppointment') . ' | ' . t('brandName');
$pageDescription = is_bn()
    ? 'ডাঃ মোঃ শামীম খানের অনলাইন অ্যাপয়েন্টমেন্ট ও ডিজিটাল সিরিয়াল টোকেন নিন। নতুন রোগী ৩০০ টাকা, পুরাতন ২০০ টাকা ও অনলাইন ভিডিও পরামর্শ ৫০০ টাকা।'
    : 'Book an online appointment and receive an instant digital serial token with Dr. Md. Shamim Khan at Holistic Homeo Care, Pabna or via video call.';

$bookedRecord = null;
$errors       = [];

if (!STATIC_EXPORT && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'book_appointment') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = is_bn() ? 'নিরাপত্তা টোকেন মেলেনি। পেজ রিফ্রেশ করে আবার চেষ্টা করুন।' : 'Invalid security token. Please refresh and try again.';
    } else {
        $name      = trim((string) ($_POST['name'] ?? ''));
        $phone     = trim((string) ($_POST['phone'] ?? ''));
        $age       = trim((string) ($_POST['age'] ?? ''));
        $gender    = trim((string) ($_POST['gender'] ?? 'male'));
        $visitType = trim((string) ($_POST['visit_type'] ?? 'new'));
        $service   = trim((string) ($_POST['service'] ?? ''));
        $date      = trim((string) ($_POST['date'] ?? date('Y-m-d')));
        $timeSlot  = trim((string) ($_POST['time_slot'] ?? '16:00-17:30'));
        $problem   = trim((string) ($_POST['problem'] ?? ''));

        if ($name === '') {
            $errors[] = is_bn() ? 'রোগীর নাম আবশ্যক।' : 'Patient name is required.';
        }
        if (!is_valid_bd_phone($phone)) {
            $errors[] = is_bn() ? 'সঠিক ১১ ডিজিটের বাংলাদেশি মোবাইল নম্বর দিন (যেমন: 017XXXXXXXX)।' : 'Please enter a valid 11-digit BD mobile number (e.g. 017XXXXXXXX).';
        }
        if ($age === '') {
            $errors[] = is_bn() ? 'রোগীর বয়স উল্লেখ করুন।' : 'Patient age is required.';
        }
        if ($problem === '') {
            $errors[] = is_bn() ? 'রোগের সংক্ষিপ্ত বিবরণ লিখুন।' : 'Please describe the problem briefly.';
        }

        if (empty($errors)) {
            $bookedRecord = create_appointment([
                'name'       => $name,
                'phone'      => $phone,
                'age'        => $age,
                'gender'     => $gender,
                'visit_type' => $visitType,
                'service'    => $service,
                'date'       => $date,
                'time_slot'  => $timeSlot,
                'problem'    => $problem,
            ]);
        }
    }
}

$timeSlots = get_time_slots();
require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-16 bg-mint-soft">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Schedule & Fees Summary -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 no-print">
            <div class="bg-white rounded-2xl p-6 border border-brandBlue/15 border-t-4 border-t-brandBlue shadow-sm">
                <h3 class="font-heading font-bold text-lg text-brandBlue-dark mb-2 flex items-center gap-2">
                    <i class="fa-regular fa-clock text-brandBlue"></i>
                    <span><?= e(t('hoursTitle')) ?></span>
                </h3>
                <p class="text-sm text-gray-800"><strong><?= e(t('hoursSatMonWedLabel')) ?>:</strong> <?= e(t('hoursSatMonWedVal')) ?></p>
                <p class="text-sm text-gray-800 mt-1"><strong><?= e(t('hoursSunTueThuLabel')) ?>:</strong> <?= e(t('hoursSunTueThuVal')) ?></p>
                <p class="text-sm text-gray-700 mt-1"><strong><?= e(t('hoursFriLabel')) ?>:</strong> <?= e(t('hoursFriVal')) ?></p>
            </div>
            <?php $fees = clinic_cfg('fees', CLINIC_CONFIG['fees']); ?>
            <div class="bg-white rounded-2xl p-6 border border-terracotta/15 border-t-4 border-t-terracotta shadow-sm">
                <h3 class="font-heading font-bold text-lg text-terracotta mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-money-bill-wave text-terracotta"></i>
                    <span><?= e(t('feesTitle')) ?></span>
                </h3>
                <p class="text-sm text-gray-800">
                    <strong><?= e(t('feeNewLabel')) ?>:</strong> <?= e(bn_digits($fees['new'])) ?> <?= is_bn() ? 'টাকা' : 'BDT' ?> |
                    <strong><?= e(t('feeFollowLabel')) ?>:</strong> <?= e(bn_digits($fees['followup'])) ?> <?= is_bn() ? 'টাকা' : 'BDT' ?>
                </p>
                <p class="text-sm text-gray-700 mt-1"><strong><?= e(t('feeOnlineLabel')) ?>:</strong> <?= e(bn_digits($fees['online'])) ?> <?= is_bn() ? 'টাকা' : 'BDT' ?></p>
            </div>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl p-5 space-y-1 text-sm">
                <p class="font-heading font-bold"><i class="fa-solid fa-triangle-exclamation mr-1"></i> <?= is_bn() ? 'অনুগ্রহ করে নিচের তথ্যগুলো ঠিক করুন:' : 'Please fix the following errors:' ?></p>
                <ul class="list-disc pl-5">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($bookedRecord !== null):
            $slotLabel = $timeSlots[$bookedRecord['time_slot']][APP_LANG] ?? $bookedRecord['time_slot'];
            $visitLabel = visit_category_label($bookedRecord['visit_type']);
            $waMessage = is_bn()
                ? "আসসালামু আলাইকুম, আমি অনলাইনে সিরিয়াল বুক করেছি।\nসিরিয়াল কোড: {$bookedRecord['serial_code']}\nটোকেন নং: #{$bookedRecord['token_number']}\nরোগীর নাম: {$bookedRecord['name']}\nমোবাইল: {$bookedRecord['phone']}\nতারিখ: {$bookedRecord['date']} ({$slotLabel})\nধরন: {$visitLabel}\nসমস্যা: {$bookedRecord['problem']}"
                : "Assalamu Alaikum, I booked an appointment online.\nSerial Code: {$bookedRecord['serial_code']}\nToken: #{$bookedRecord['token_number']}\nPatient: {$bookedRecord['name']}\nPhone: {$bookedRecord['phone']}\nDate: {$bookedRecord['date']} ({$slotLabel})\nType: {$visitLabel}\nProblem: {$bookedRecord['problem']}";
            $waUrl = 'https://wa.me/' . clinic_cfg('whatsapp_intl') . '?text=' . rawurlencode($waMessage);
        ?>
            <!-- Instant Printable Digital Serial Receipt -->
            <div class="bg-white rounded-3xl shadow-xl border-2 border-forest/30 p-6 sm:p-10 print-only-card">
                <div class="text-center space-y-3 pb-6 border-b border-dashed border-gray-300">
                    <img src="<?= e(asset_url('assets/images/logo.png')) ?>" alt="<?= e(t('brandName')) ?>" width="64" height="64" decoding="async" class="w-16 h-16 mx-auto rounded-full object-contain">
                    <h1 class="font-heading font-bold text-2xl sm:text-3xl text-forest">
                        <?= is_bn() ? 'সিরিয়াল বুকিং সফল হয়েছে!' : 'Appointment Serial Confirmed!' ?>
                    </h1>
                    <p class="text-sm text-gray-600">
                        <?= is_bn() ? 'নিচের ডিজিটাল টোকেনটি সংরক্ষণ করুন অথবা প্রিন্ট করে চেম্বারে নিয়ে আসুন।' : 'Please save this digital serial token or print it for your chamber visit.' ?>
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-6 text-sm">
                    <div class="bg-mint-soft rounded-2xl p-4 border border-mint">
                        <span class="text-xs text-gray-500 block"><?= is_bn() ? 'ডিজিটাল সিরিয়াল কোড' : 'Digital Serial Code' ?></span>
                        <strong class="text-2xl font-heading text-forest"><?= e($bookedRecord['serial_code']) ?></strong>
                    </div>
                    <div class="bg-mint-soft rounded-2xl p-4 border border-mint">
                        <span class="text-xs text-gray-500 block"><?= is_bn() ? 'দৈনিক টোকেন নম্বর' : 'Daily Token Number' ?></span>
                        <strong class="text-2xl font-heading text-crimsonAlert">#<?= e(bn_digits(str_pad((string) $bookedRecord['token_number'], 2, '0', STR_PAD_LEFT))) ?></strong>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-xl"><span class="text-gray-500 block text-xs"><?= is_bn() ? 'রোগীর নাম' : 'Patient Name' ?></span><strong><?= e($bookedRecord['name']) ?></strong></div>
                    <div class="p-3 bg-gray-50 rounded-xl"><span class="text-gray-500 block text-xs"><?= is_bn() ? 'মোবাইল নম্বর' : 'Mobile' ?></span><strong><?= e($bookedRecord['phone']) ?></strong></div>
                    <div class="p-3 bg-gray-50 rounded-xl"><span class="text-gray-500 block text-xs"><?= is_bn() ? 'তারিখ ও সময়' : 'Date & Time Slot' ?></span><strong><?= e($bookedRecord['date']) ?> • <?= e($slotLabel) ?></strong></div>
                    <div class="p-3 bg-gray-50 rounded-xl"><span class="text-gray-500 block text-xs"><?= is_bn() ? 'পরামর্শের ধরন ও ফি' : 'Visit Type & Fee' ?></span><strong><?= e($visitLabel) ?> — <?= e(bn_digits($bookedRecord['fee'])) ?> <?= is_bn() ? 'টাকা' : 'BDT' ?></strong></div>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-4 no-print">
                    <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-heading font-bold px-6 py-3.5 rounded-xl shadow">
                        <i class="fa-brands fa-whatsapp text-xl"></i>
                        <span><?= is_bn() ? 'ডাক্তারের WhatsApp-এ পাঠান' : 'Send to Doctor on WhatsApp' ?></span>
                    </a>
                    <button type="button" onclick="window.print()"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-mint text-forest border-2 border-forest font-heading font-semibold px-6 py-3 rounded-xl">
                        <i class="fa-solid fa-print"></i>
                        <span><?= is_bn() ? 'স্লিপ প্রিন্ট করুন' : 'Print Serial Slip' ?></span>
                    </button>
                    <a href="<?= e(page_url('track', ['q' => $bookedRecord['serial_code']])) ?>"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 text-forest font-heading font-semibold px-5 py-3 hover:underline">
                        <span><?= is_bn() ? 'স্ট্যাটাস ট্র্যাক করুন →' : 'Track Status →' ?></span>
                    </a>
                </div>
            </div>
        <?php else: ?>
            <?php require __DIR__ . '/includes/booking_widget.php'; ?>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
