<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'admin';
$pageTitle  = (is_bn() ? 'ডাক্তার প্যানেল' : 'Doctor Chamber Panel') . ' | ' . t('brandName');

if (isset($_GET['logout'])) {
    unset($_SESSION['hhc_admin_logged_in']);
    header('Location: admin.php');
    exit;
}

$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'admin_login') {
    $pass = (string) ($_POST['password'] ?? '');
    if (hash_equals(CLINIC_CONFIG['admin_password'], $pass)) {
        $_SESSION['hhc_admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    }
    $loginError = is_bn() ? 'পাসওয়ার্ড সঠিক নয়।' : 'Incorrect password.';
}

$isLoggedIn = (bool) ($_SESSION['hhc_admin_logged_in'] ?? false);

if ($isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
    $act = $_POST['action'] ?? '';
    if ($act === 'update_status') {
        update_appointment_status((string) ($_POST['id'] ?? ''), (string) ($_POST['status'] ?? 'pending'));
    } elseif ($act === 'mark_read') {
        mark_message_read((string) ($_POST['id'] ?? ''));
    } elseif ($act === 'toggle_review') {
        toggle_review_approval((string) ($_POST['id'] ?? ''), ($_POST['approved'] ?? '0') === '1');
    }
    header('Location: admin.php');
    exit;
}

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 bg-mint-soft min-h-[70vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (!$isLoggedIn): ?>
            <div class="max-w-md mx-auto bg-white rounded-3xl shadow-xl border border-mint p-8 space-y-5">
                <div class="text-center space-y-2">
                    <div class="w-14 h-14 rounded-2xl bg-forest text-white mx-auto flex items-center justify-center text-2xl">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                    <h1 class="font-heading font-bold text-2xl text-charcoal">
                        <?= is_bn() ? 'ডাক্তার চেম্বার ড্যাশবোর্ড' : 'Doctor Chamber Panel' ?>
                    </h1>
                    <p class="text-xs text-gray-500">
                        <?= is_bn() ? 'সিরিয়াল ও রোগীর বার্তা পরিচালনা করতে লগইন করুন' : 'Sign in to manage appointments and inquiries' ?>
                    </p>
                </div>

                <?php if ($loginError !== ''): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl p-3 text-center"><?= e($loginError) ?></div>
                <?php endif; ?>

                <form method="POST" action="admin.php" class="space-y-4">
                    <input type="hidden" name="action" value="admin_login">
                    <div>
                        <label class="block text-sm font-heading font-semibold text-gray-700 mb-1">
                            <?= is_bn() ? 'অ্যাডমিন পাসওয়ার্ড' : 'Admin Password' ?>
                        </label>
                        <input type="password" name="password" required autofocus
                               placeholder="••••••••••"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-forest outline-none">
                    </div>
                    <button type="submit" class="w-full bg-forest hover:bg-forest-dark text-white font-heading font-bold py-3 rounded-xl shadow transition-all">
                        <?= is_bn() ? 'লগইন করুন' : 'Sign In' ?>
                    </button>
                </form>
            </div>
        <?php else:
            $appointments = get_appointments();
            $messages     = get_messages();
            $reviews      = get_reviews(false);
            $slots        = get_time_slots();
            $today        = date('Y-m-d');

            $todayCount   = count(array_filter($appointments, fn($a) => ($a['date'] ?? '') === $today));
            $pendingCount = count(array_filter($appointments, fn($a) => ($a['status'] ?? 'pending') === 'pending'));
            $unreadMsgs   = count(array_filter($messages, fn($m) => !($m['read'] ?? false)));
        ?>
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="font-heading font-bold text-2xl sm:text-3xl text-charcoal">
                        <?= is_bn() ? 'চেম্বার ম্যানেজমেন্ট প্যানেল' : 'Chamber Management Dashboard' ?>
                    </h1>
                    <p class="text-sm text-gray-600"><?= e(t('doctorFullName')) ?> • <?= e(date('d M Y')) ?></p>
                </div>
                <a href="admin.php?logout=1" class="inline-flex items-center gap-2 bg-white border border-red-200 text-crimsonAlert hover:bg-red-50 font-heading font-semibold text-sm px-4 py-2 rounded-xl">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span><?= is_bn() ? 'লগআউট' : 'Logout' ?></span>
                </a>
            </div>

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-2xl p-5 border border-mint shadow-sm">
                    <span class="text-xs text-gray-500 font-medium"><?= is_bn() ? 'মোট অ্যাপয়েন্টমেন্ট' : 'Total Appointments' ?></span>
                    <strong class="block text-3xl font-heading text-forest mt-1"><?= e(bn_digits(count($appointments))) ?></strong>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-mint shadow-sm">
                    <span class="text-xs text-gray-500 font-medium"><?= is_bn() ? 'আজকের সিরিয়াল' : 'Today\'s Serials' ?></span>
                    <strong class="block text-3xl font-heading text-charcoal mt-1"><?= e(bn_digits($todayCount)) ?></strong>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-mint shadow-sm">
                    <span class="text-xs text-gray-500 font-medium"><?= is_bn() ? 'অপেক্ষমাণ (Pending)' : 'Pending Confirmation' ?></span>
                    <strong class="block text-3xl font-heading text-amber-600 mt-1"><?= e(bn_digits($pendingCount)) ?></strong>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-mint shadow-sm">
                    <span class="text-xs text-gray-500 font-medium"><?= is_bn() ? 'অপঠিত বার্তা' : 'Unread Messages' ?></span>
                    <strong class="block text-3xl font-heading text-crimsonAlert mt-1"><?= e(bn_digits($unreadMsgs)) ?></strong>
                </div>
            </div>

            <!-- Appointments Queue -->
            <div class="bg-white rounded-3xl shadow-sm border border-mint overflow-hidden mb-8">
                <div class="px-6 py-4 border-b border-mint flex items-center justify-between">
                    <h2 class="font-heading font-bold text-lg text-charcoal">
                        <i class="fa-regular fa-calendar-check text-forest mr-2"></i>
                        <?= is_bn() ? 'রোগীদের সিরিয়াল তালিকা' : 'Patient Appointment Queue' ?>
                    </h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-mint-soft text-xs uppercase text-gray-600">
                            <tr>
                                <th class="px-5 py-3"><?= is_bn() ? 'সিরিয়াল ও তারিখ' : 'Serial & Date' ?></th>
                                <th class="px-5 py-3"><?= is_bn() ? 'রোগী' : 'Patient' ?></th>
                                <th class="px-5 py-3"><?= is_bn() ? 'ধরন / সমস্যা' : 'Type & Symptoms' ?></th>
                                <th class="px-5 py-3"><?= is_bn() ? 'স্ট্যাটাস' : 'Status' ?></th>
                                <th class="px-5 py-3"><?= is_bn() ? 'অ্যাকশন' : 'Actions' ?></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php if (empty($appointments)): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        <?= is_bn() ? 'এখনও কোনো অনলাইন সিরিয়াল জমা হয়নি।' : 'No appointments booked yet.' ?>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($appointments as $appt):
                                    $stMeta = status_meta((string) ($appt['status'] ?? 'pending'));
                                    $slotLabel = $slots[$appt['time_slot']][APP_LANG] ?? ($appt['time_slot'] ?? '');
                                    $ptWa = 'https://wa.me/88' . ltrim((string) ($appt['phone'] ?? ''), '88') . '?text=' . rawurlencode("Holistic Homeo Care: Your serial {$appt['serial_code']} for {$appt['date']} ({$slotLabel}) status is now updated.");
                                ?>
                                <tr class="hover:bg-gray-50/70">
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="font-heading font-bold text-forest block"><?= e($appt['serial_code']) ?></span>
                                        <span class="text-xs text-gray-500"><?= e($appt['date']) ?> • <?= e($slotLabel) ?></span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <strong class="block text-charcoal"><?= e($appt['name']) ?></strong>
                                        <span class="text-xs text-gray-500"><?= e($appt['phone']) ?> • <?= e($appt['age']) ?></span>
                                    </td>
                                    <td class="px-5 py-4 max-w-xs">
                                        <span class="text-xs font-semibold text-forest block"><?= e(visit_category_label((string) ($appt['visit_type'] ?? 'new'))) ?></span>
                                        <p class="text-xs text-gray-600 line-clamp-2"><?= e($appt['problem']) ?></p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border <?= e($stMeta['cls']) ?>">
                                            <?= e(is_bn() ? $stMeta['bn'] : $stMeta['en']) ?>
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <form method="POST" action="admin.php" class="inline">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="id" value="<?= e($appt['id']) ?>">
                                                <input type="hidden" name="status" value="confirmed">
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-xs hover:bg-emerald-700"><?= is_bn() ? 'নিশ্চিত' : 'Confirm' ?></button>
                                            </form>
                                            <form method="POST" action="admin.php" class="inline">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="id" value="<?= e($appt['id']) ?>">
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-blue-600 text-white text-xs hover:bg-blue-700"><?= is_bn() ? 'সম্পন্ন' : 'Done' ?></button>
                                            </form>
                                            <form method="POST" action="admin.php" class="inline">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="id" value="<?= e($appt['id']) ?>">
                                                <input type="hidden" name="status" value="cancelled">
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-100 text-red-700 text-xs hover:bg-red-200"><?= is_bn() ? 'বাতিল' : 'Cancel' ?></button>
                                            </form>
                                            <a href="<?= e($ptWa) ?>" target="_blank" rel="noopener noreferrer" class="px-2.5 py-1 rounded-lg bg-[#25D366] text-white text-xs" title="Message on WhatsApp">
                                                <i class="fa-brands fa-whatsapp"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Messages & Reviews Moderation -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-3xl p-6 border border-mint shadow-sm space-y-4">
                    <h2 class="font-heading font-bold text-lg text-charcoal">
                        <i class="fa-regular fa-envelope text-forest mr-2"></i>
                        <?= is_bn() ? 'রোগীদের বার্তা' : 'Patient Messages' ?>
                    </h2>
                    <?php if (empty($messages)): ?>
                        <p class="text-sm text-gray-500"><?= is_bn() ? 'কোনো বার্তা নেই।' : 'No messages yet.' ?></p>
                    <?php else: ?>
                        <div class="space-y-3">
                            <?php foreach ($messages as $m): ?>
                                <div class="p-4 rounded-2xl border <?= ($m['read'] ?? false) ? 'border-gray-100 bg-gray-50/50' : 'border-forest/30 bg-mint-soft' ?>">
                                    <div class="flex items-center justify-between gap-2">
                                        <strong class="text-sm"><?= e($m['name']) ?> (<?= e($m['phone']) ?>)</strong>
                                        <?php if (!($m['read'] ?? false)): ?>
                                            <form method="POST" action="admin.php">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="action" value="mark_read">
                                                <input type="hidden" name="id" value="<?= e($m['id']) ?>">
                                                <button class="text-xs text-forest font-bold hover:underline"><?= is_bn() ? 'পঠিত চিহ্ন দিন' : 'Mark Read' ?></button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($m['subject'])): ?>
                                        <p class="text-xs font-semibold text-forest mt-1"><?= e($m['subject']) ?></p>
                                    <?php endif; ?>
                                    <p class="text-xs text-gray-700 mt-1"><?= e($m['message']) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-mint shadow-sm space-y-4">
                    <h2 class="font-heading font-bold text-lg text-charcoal">
                        <i class="fa-regular fa-star text-amberGold mr-2"></i>
                        <?= is_bn() ? 'মতামত অনুমোদন (Reviews)' : 'Patient Reviews Moderation' ?>
                    </h2>
                    <div class="space-y-3">
                        <?php foreach ($reviews as $rev): ?>
                            <div class="p-4 rounded-2xl border border-gray-100 bg-gray-50/60 flex items-start justify-between gap-3">
                                <div>
                                    <strong class="text-sm block"><?= e($rev['name_bn'] ?? '') ?></strong>
                                    <p class="text-xs text-gray-600 mt-1"><?= e($rev['text_bn'] ?? '') ?></p>
                                </div>
                                <form method="POST" action="admin.php">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="toggle_review">
                                    <input type="hidden" name="id" value="<?= e($rev['id']) ?>">
                                    <input type="hidden" name="approved" value="<?= ($rev['approved'] ?? false) ? '0' : '1' ?>">
                                    <button class="px-3 py-1 rounded-lg text-xs font-semibold <?= ($rev['approved'] ?? false) ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' ?>">
                                        <?= ($rev['approved'] ?? false) ? (is_bn() ? 'প্রকাশিত' : 'Published') : (is_bn() ? 'অনুমোদন দিন' : 'Approve') ?>
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
