<?php
declare(strict_types=1);

/**
 * Reusable Smart Appointment Booking Widget
 * Expects optional $prefillService, $bookedCounts, $selectedDate
 */
$prefillService = $prefillService ?? ($_GET['service'] ?? '');
$selectedDate   = $selectedDate ?? ($_POST['date'] ?? date('Y-m-d'));
$bookedCounts   = $bookedCounts ?? count_booked_slots($selectedDate);
$timeSlots      = get_time_slots();
$services       = get_services_catalog();
$fees           = clinic_cfg('fees', CLINIC_CONFIG['fees']);
?>
<div class="bg-white rounded-3xl shadow-xl border border-brandBlue/20 overflow-hidden">
    <div class="bg-gradient-to-r from-forest-dark via-forest to-brandBlue-dark text-white p-6 sm:p-8 text-center border-b-4 border-terracotta">
        <span class="inline-flex items-center gap-2 bg-white/15 text-terracotta-light text-xs font-heading font-semibold px-3 py-1 rounded-full mb-2">
            <i class="fa-solid fa-ticket"></i>
            <span><?= is_bn() ? 'তাৎক্ষণিক ডিজিটাল সিরিয়াল টোকেন' : 'Instant Digital Serial Token' ?></span>
        </span>
        <h2 class="text-2xl sm:text-3xl font-heading font-bold"><?= e(t('appHeading')) ?></h2>
        <p class="text-mint/90 text-sm mt-1.5 max-w-xl mx-auto"><?= e(t('appSub')) ?></p>
    </div>

    <div class="p-6 sm:p-8 lg:p-10">
        <form id="hhc-booking-form" action="<?= e(page_url('appointment')) ?>" method="POST" class="space-y-5">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="book_appointment">

            <!-- Visit Type Selector Cards -->
            <div>
                <label class="block text-sm font-heading font-bold text-charcoal mb-2">
                    <?= is_bn() ? 'পরামর্শের ধরন ও ফি নির্বাচন করুন *' : 'Select Consultation Type & Fee *' ?>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="visit_type" value="new" class="peer sr-only" checked data-fee="<?= (int) $fees['new'] ?>">
                        <div class="p-3.5 rounded-2xl border-2 border-gray-200 peer-checked:border-forest peer-checked:bg-mint-soft transition-all">
                            <div class="flex items-center justify-between">
                                <span class="font-heading font-bold text-sm text-charcoal"><?= is_bn() ? 'নতুন রোগী' : 'New Patient' ?></span>
                                <span class="text-xs font-bold bg-forest text-white px-2 py-0.5 rounded-full"><?= e(bn_digits($fees['new'])) ?>৳</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1"><?= is_bn() ? 'চেম্বারে সরাসরি সাক্ষাৎ' : 'In-chamber visit' ?></p>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="visit_type" value="followup" class="peer sr-only" data-fee="<?= (int) $fees['followup'] ?>">
                        <div class="p-3.5 rounded-2xl border-2 border-gray-200 peer-checked:border-brandBlue peer-checked:bg-brandBlue-soft transition-all">
                            <div class="flex items-center justify-between">
                                <span class="font-heading font-bold text-sm text-charcoal"><?= is_bn() ? 'পুরাতন / ফলো-আপ' : 'Follow-up' ?></span>
                                <span class="text-xs font-bold bg-brandBlue text-white px-2 py-0.5 rounded-full"><?= e(bn_digits($fees['followup'])) ?>৳</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1"><?= is_bn() ? 'পূর্ববর্তী রোগীদের জন্য' : 'Returning patients' ?></p>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="visit_type" value="online" class="peer sr-only" data-fee="<?= (int) $fees['online'] ?>">
                        <div class="p-3.5 rounded-2xl border-2 border-gray-200 peer-checked:border-terracotta peer-checked:bg-terracotta-soft transition-all">
                            <div class="flex items-center justify-between">
                                <span class="font-heading font-bold text-sm text-charcoal"><?= is_bn() ? 'অনলাইন ভিডিও' : 'Online Video' ?></span>
                                <span class="text-xs font-bold bg-terracotta text-white px-2 py-0.5 rounded-full"><?= e(bn_digits($fees['online'])) ?>৳</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1"><?= is_bn() ? 'WhatsApp ভিডিও কল' : 'WhatsApp video call' ?></p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Date & Time Slot -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="booking-date" class="block text-sm font-heading font-semibold text-gray-700 mb-1.5">
                        <?= is_bn() ? 'তারিখ নির্বাচন করুন *' : 'Preferred Date *' ?>
                    </label>
                    <input id="booking-date" type="date" name="date" required
                           min="<?= date('Y-m-d') ?>"
                           value="<?= e($selectedDate) ?>"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none">
                    <p id="friday-notice" class="hidden text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-2.5 py-1.5 mt-1.5">
                        <i class="fa-solid fa-circle-info mr-1"></i>
                        <?= is_bn() ? 'শুক্রবার চেম্বার বন্ধ থাকে — শুধুমাত্র অনলাইন পরামর্শ পাওয়া যাবে।' : 'Chamber is closed on Fridays — Online Consultation is available.' ?>
                    </p>
                </div>
                <div>
                    <label for="booking-slot" class="block text-sm font-heading font-semibold text-gray-700 mb-1.5">
                        <?= is_bn() ? 'সময়সূচি (স্লট) *' : 'Preferred Time Slot *' ?>
                    </label>
                    <select id="booking-slot" name="time_slot" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none bg-white">
                        <?php foreach ($timeSlots as $slotKey => $slotMeta):
                            $used = $bookedCounts[$slotKey] ?? 0;
                            $rem = max(0, $slotMeta['capacity'] - $used);
                        ?>
                            <option value="<?= e($slotKey) ?>" data-mode="<?= e($slotMeta['mode']) ?>">
                                <?= e(is_bn() ? $slotMeta['bn'] : $slotMeta['en']) ?>
                                (<?= is_bn() ? 'খালি: ' . bn_digits($rem) : $rem . ' left' ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Patient Name & Phone -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-heading font-semibold text-gray-700 mb-1.5">
                        <?= is_bn() ? 'রোগীর নাম *' : 'Patient Name *' ?>
                    </label>
                    <input type="text" name="name" required
                           placeholder="<?= is_bn() ? 'যেমন: মোঃ আব্দুল করিম' : 'e.g. Md. Abdul Karim' ?>"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-heading font-semibold text-gray-700 mb-1.5">
                        <?= is_bn() ? 'মোবাইল নম্বর *' : 'Mobile Number *' ?>
                    </label>
                    <input type="tel" name="phone" required pattern="^(\+?88)?01[3-9]\d{8}$"
                           placeholder="017XXXXXXXX"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none">
                </div>
            </div>

            <!-- Age, Gender, Department -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-heading font-semibold text-gray-700 mb-1.5">
                        <?= is_bn() ? 'বয়স *' : 'Age *' ?>
                    </label>
                    <input type="text" name="age" required
                           placeholder="<?= is_bn() ? 'যেমন: ৩২ বছর' : 'e.g. 32 Years' ?>"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-heading font-semibold text-gray-700 mb-1.5">
                        <?= is_bn() ? 'লিঙ্গ' : 'Gender' ?>
                    </label>
                    <select name="gender" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none bg-white">
                        <option value="male"><?= is_bn() ? 'পুরুষ' : 'Male' ?></option>
                        <option value="female"><?= is_bn() ? 'মহিলা' : 'Female' ?></option>
                        <option value="child"><?= is_bn() ? 'শিশু' : 'Child' ?></option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-heading font-semibold text-gray-700 mb-1.5">
                        <?= is_bn() ? 'রোগের বিভাগ' : 'Treatment Category' ?>
                    </label>
                    <select name="service" id="booking-service" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none bg-white">
                        <option value=""><?= is_bn() ? 'সাধারণ পরামর্শ' : 'General Consultation' ?></option>
                        <?php foreach ($services as $srv):
                            $sTitle = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                        ?>
                            <option value="<?= e($sTitle) ?>" <?= $prefillService === $srv['id'] || $prefillService === $sTitle ? 'selected' : '' ?>>
                                <?= e($sTitle) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Problem Description -->
            <div>
                <label class="block text-sm font-heading font-semibold text-gray-700 mb-1.5">
                    <?= is_bn() ? 'রোগের সংক্ষিপ্ত বিবরণ ও লক্ষণ *' : 'Brief Description of Symptoms *' ?>
                </label>
                <textarea name="problem" rows="3" required
                          placeholder="<?= is_bn() ? 'কতদিন ধরে সমস্যা হচ্ছে এবং মূল লক্ষণগুলো লিখুন...' : 'Describe symptoms and duration...' ?>"
                          class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-forest focus:ring-2 focus:ring-forest/20 outline-none"></textarea>
            </div>

            <!-- Privacy Notice + Fee Summary -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-mint-soft text-forest px-4 py-3 rounded-xl text-xs sm:text-sm font-medium border border-forest/15">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-base"></i>
                    <span><?= is_bn() ? 'আপনার সকল তথ্য ও রোগের বিবরণ ১০০% গোপন রাখা হবে।' : 'All your personal & medical details are kept 100% confidential.' ?></span>
                </div>
                <div class="font-heading font-bold text-forest shrink-0">
                    <?= is_bn() ? 'সম্ভাব্য ফি:' : 'Estimated Fee:' ?>
                    <span id="live-fee-badge" class="text-terracotta font-extrabold"><?= e(is_bn() ? bn_digits($fees['new']) . ' টাকা' : $fees['new'] . ' BDT') ?></span>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                <button type="submit"
                        class="w-full bg-terracotta hover:bg-terracotta-dark text-white font-heading font-bold text-base py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                    <i class="fa-solid fa-ticket"></i>
                    <span><?= is_bn() ? 'সিরিয়াল বুক করুন ও টোকেন নিন' : 'Confirm Serial & Get Token' ?></span>
                </button>
                <button type="button" id="quick-wa-send-btn"
                        class="w-full bg-[#25D366] hover:bg-[#1ebe5d] text-white font-heading font-bold text-base py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                    <i class="fa-brands fa-whatsapp text-xl"></i>
                    <span><?= is_bn() ? 'সরাসরি WhatsApp-এ পাঠান' : 'Send Directly on WhatsApp' ?></span>
                </button>
            </div>
        </form>
    </div>
</div>
