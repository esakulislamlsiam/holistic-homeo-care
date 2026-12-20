<?php
declare(strict_types=1);

/**
 * Holistic Homeo Care - Central Configuration
 * Edit doctor details, visiting hours, fees, or admin credentials here.
 */

date_default_timezone_set('Asia/Dhaka');

if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    session_start();
}

// Language persistence: ?lang=bn or ?lang=en
if (PHP_SAPI !== 'cli' && isset($_GET['lang']) && in_array($_GET['lang'], ['bn', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
    setcookie('hhc_lang', $_GET['lang'], [
        'expires'  => time() + (86400 * 30),
        'path'     => '/',
        'samesite' => 'Lax',
    ]);
}

$exportLang = getenv('HHC_EXPORT_LANG');
$currentLang = ($exportLang && in_array($exportLang, ['bn', 'en'], true))
    ? $exportLang
    : ($_SESSION['lang'] ?? ($_COOKIE['hhc_lang'] ?? 'bn'));
if (!in_array($currentLang, ['bn', 'en'], true)) {
    $currentLang = 'bn';
}

define('APP_LANG', $currentLang);
define('BASE_PATH', dirname(__DIR__));
define('STORAGE_DIR', BASE_PATH . DIRECTORY_SEPARATOR . 'storage');

// Static-build mode flag (used when exporting a static preview for GitHub Pages)
if (!defined('STATIC_EXPORT')) {
    define('STATIC_EXPORT', getenv('HHC_STATIC_EXPORT') === '1');
}

const CLINIC_CONFIG = [
    'brand_bn'          => 'হলিস্টিক হোমিও কেয়ার',
    'brand_en'          => 'Holistic Homeo Care',
    'doctor_bn'         => 'ডাঃ মোঃ শামীম খান',
    'doctor_en'         => 'Dr. Md. Shamim Khan',
    'degrees_bn'        => 'ডি.এইচ.এম.এস (ঢাকা), এম.এস.সি (প্রাণী বিদ্যা)',
    'degrees_en'        => 'DHMS (Dhaka), M.Sc. (Zoology)',
    'designation_bn'    => 'প্রভাষক, শামসুর রহমান শরীফ হোমিওপ্যাথিক মেডিকেল কলেজ ও হাসপাতাল, ঈশ্বরদী, পাবনা',
    'designation_en'    => 'Lecturer, Shamsur Rahman Sharif Homeopathic Medical College & Hospital, Ishwardi, Pabna',
    'reg_no'            => '26915',
    'reg_no_bn'         => '২৬৯১৫',
    'phone_primary'     => '01723915377',
    'phone_primary_fmt' => '01723-915377',
    'phone_primary_bn'  => '০১৭২৩-৯১৫৩৭৭',
    'phone_sec'         => '01745266614',
    'phone_sec_fmt'     => '01745-266614',
    'phone_sec_bn'      => '০১৭৪৫-২৬৬৬১৪',
    'whatsapp_intl'     => '8801723915377',
    'email'             => 'shamim251290@gmail.com',
    'website'           => 'holistichomeobd.com',
    'address_bn'        => 'হলিস্টিক হোমিও কেয়ার, গয়েশপুর বাজার, পাবনা।',
    'address_en'        => 'Holistic Homeo Care, Gayeshpur Bazar, Pabna.',
    'chamber_morning_start' => 9,  // 9:00 AM (Sat, Mon, Wed)
    'chamber_morning_end'   => 13, // 1:00 PM
    'chamber_open_hour'     => 15, // 3:00 PM (Sat - Thu)
    'chamber_close_hour'    => 20, // 8:00 PM
    'fees' => [
        'new'      => 300,
        'followup' => 200,
        'online'   => 300,
    ],
    // Change this password before deploying to production
    'admin_password' => 'shamim@26915',
    'portrait_path'  => 'assets/images/dr-shamim-khan.jpg',
];
