<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';

$activePage = 'contact';
$pageTitle  = t('navContact') . ' | ' . t('brandName');
$pageDescription = is_bn()
    ? 'হলিস্টিক হোমিও কেয়ার চেম্বারের ঠিকানা — গয়েশপুর বাজার, পাবনা। মোবাইল: ০১৭২৩-৯১৫৩৭৭, ০১৭৪৫-২৬৬৬১৪। সরাসরি মেসেজ ও গুগল ম্যাপ লোকেশন।'
    : 'Contact Holistic Homeo Care at Gayeshpur Bazar, Pabna. Call 01723-915377 or message online for chamber directions and homeopathic consultation.';

$sentSuccess = false;
$errorMsg    = '';

if (!STATIC_EXPORT && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'send_contact') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errorMsg = is_bn() ? 'নিরাপত্তা যাচাই ব্যর্থ হয়েছে। আবার চেষ্টা করুন।' : 'Security check failed. Please retry.';
    } else {
        $name    = trim((string) ($_POST['name'] ?? ''));
        $phone   = trim((string) ($_POST['phone'] ?? ''));
        $subject = trim((string) ($_POST['subject'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($name === '' || $phone === '' || $message === '') {
            $errorMsg = is_bn() ? 'অনুগ্রহ করে নাম, মোবাইল নম্বর এবং আপনার বার্তা লিখুন।' : 'Please fill in your name, phone number, and message.';
        } else {
            create_message([
                'name'    => $name,
                'phone'   => $phone,
                'subject' => $subject,
                'message' => $message,
            ]);
            $sentSuccess = true;
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-20 bg-mint-soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-2xl mx-auto">
            <span class="inline-block bg-white border border-brandBlue/25 text-brandBlue font-heading font-semibold text-xs px-4 py-1 rounded-full mb-3"><?= e(t('contactTag')) ?></span>
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-charcoal"><?= t('contactHeading') ?></h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Chamber Details -->
            <div class="lg:col-span-5 bg-white rounded-3xl p-7 sm:p-8 shadow-md border border-brandBlue/15 border-t-4 border-t-brandBlue space-y-5">
                <h2 class="font-heading font-bold text-2xl text-brandBlue-dark"><?= e(t('brandName')) ?></h2>
                <div class="space-y-4 text-sm">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-mint text-forest flex items-center justify-center shrink-0"><i class="fa-solid fa-location-dot"></i></div>
                        <div>
                            <strong class="block text-charcoal"><?= is_bn() ? 'চেম্বারের ঠিকানা' : 'Chamber Address' ?></strong>
                            <span class="text-gray-600"><?= e(is_bn() ? clinic_cfg('address_bn') : clinic_cfg('address_en')) ?></span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-roseRing-soft text-roseRing flex items-center justify-center shrink-0"><i class="fa-solid fa-phone"></i></div>
                        <div>
                            <strong class="block text-charcoal"><?= is_bn() ? 'মোবাইল নম্বর' : 'Phone Numbers' ?></strong>
                            <a href="tel:<?= e(clinic_cfg('phone_primary')) ?>" class="text-roseRing font-bold block hover:underline">
                                <?= e(is_bn() ? clinic_cfg('phone_primary_bn') . ' (' . clinic_cfg('phone_primary_fmt') . ')' : clinic_cfg('phone_primary_fmt')) ?>
                            </a>
                            <a href="tel:<?= e(clinic_cfg('phone_sec')) ?>" class="text-forest font-bold block hover:underline">
                                <?= e(is_bn() ? clinic_cfg('phone_sec_bn') . ' (' . clinic_cfg('phone_sec_fmt') . ')' : clinic_cfg('phone_sec_fmt')) ?>
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-brandBlue-soft text-brandBlue flex items-center justify-center shrink-0"><i class="fa-regular fa-envelope"></i></div>
                        <div>
                            <strong class="block text-charcoal"><?= is_bn() ? 'ইমেইল ও ওয়েবসাইট' : 'Email & Website' ?></strong>
                            <span class="text-gray-600 block"><?= e(clinic_cfg('email')) ?></span>
                            <a href="https://<?= e(preg_replace('#^https?://#i', '', clinic_cfg('website'))) ?>" class="text-brandBlue font-semibold block hover:underline">
                                <?= e(clinic_cfg('website')) ?>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="https://wa.me/<?= e(clinic_cfg('whatsapp_intl')) ?>" target="_blank" rel="noopener noreferrer"
                   class="w-full inline-flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-heading font-bold py-3.5 rounded-xl shadow transition-all">
                    <i class="fa-brands fa-whatsapp text-xl"></i>
                    <span><?= is_bn() ? 'WhatsApp-এ সরাসরি মেসেজ দিন' : 'Message Directly on WhatsApp' ?></span>
                </a>
            </div>

            <!-- Direct Message Form -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-7 sm:p-8 shadow-md border border-mint space-y-5">
                <h2 class="font-heading font-bold text-2xl text-charcoal">
                    <?= is_bn() ? 'সরাসরি বার্তা বা পরামর্শের জন্য লিখুন' : 'Send an Inquiry or Message' ?>
                </h2>

                <?php if ($sentSuccess): ?>
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl p-4 text-sm flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-xl text-forest"></i>
                        <span><?= is_bn() ? 'আপনার বার্তা সফলভাবে পাঠানো হয়েছে! শীঘ্রই আমাদের পক্ষ থেকে যোগাযোগ করা হবে।' : 'Your message has been received! We will get back to you shortly.' ?></span>
                    </div>
                <?php elseif ($errorMsg !== ''): ?>
                    <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl p-4 text-sm"><?= e($errorMsg) ?></div>
                <?php endif; ?>

                <form id="hhc-contact-form" method="POST" action="<?= e(page_url('contact')) ?>" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="send_contact">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <input type="text" name="name" required placeholder="<?= is_bn() ? 'আপনার নাম *' : 'Your Name *' ?>"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none">
                        <input type="tel" name="phone" required placeholder="<?= is_bn() ? 'মোবাইল নম্বর *' : 'Mobile Number *' ?>"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none">
                    </div>
                    <input type="text" name="subject" placeholder="<?= is_bn() ? 'বিষয় (যেমন: ওষুধ কুরিয়ার বা অনলাইন পরামর্শ)' : 'Subject (e.g. Medicine Delivery or Consult)' ?>"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none">
                    <textarea name="message" rows="4" required placeholder="<?= is_bn() ? 'আপনার প্রশ্ন বা বার্তা বিস্তারিত লিখুন *' : 'Write your question or message *' ?>"
                              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none"></textarea>
                    <button type="submit" class="bg-forest hover:bg-forest-dark text-white font-heading font-bold px-7 py-3.5 rounded-xl shadow transition-all inline-flex items-center gap-2">
                        <i class="fa-regular fa-paper-plane"></i>
                        <span><?= is_bn() ? 'বার্তা পাঠান' : 'Send Message' ?></span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Google Map -->
        <div class="bg-white rounded-3xl p-3 shadow-md border border-mint h-80 sm:h-96">
            <iframe title="Gayeshpur Bazar, Pabna Map"
                    src="https://maps.google.com/maps?q=Gayeshpur%20Bazar,%20Pabna,%20Bangladesh&t=&z=14&ie=UTF8&iwloc=&output=embed"
                    class="w-full h-full rounded-2xl border-0" loading="lazy"></iframe>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
