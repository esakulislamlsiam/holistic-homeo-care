<?php
declare(strict_types=1);

/**
 * Core Helper Functions for Holistic Homeo Care
 */

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_bn(): bool
{
    return APP_LANG === 'bn';
}

function bn_digits(string|int|float $input): string
{
    $str = (string) $input;
    if (!is_bn()) {
        return $str;
    }
    $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
    return str_replace($en, $bn, $str);
}

/**
 * Generate page link that works seamlessly both in Raw PHP and Static HTML export.
 */
function page_url(string $slug, array $params = []): string
{
    $ext = STATIC_EXPORT ? '.html' : '.php';
    $file = ($slug === 'home' ? 'index' : $slug) . $ext;
    if (empty($params)) {
        return $file;
    }
    return $file . '?' . http_build_query($params);
}

function asset_url(string $relPath): string
{
    $clean = ltrim($relPath, '/');
    $segments = array_map('rawurlencode', explode('/', $clean));
    $encoded = implode('/', $segments);
    if (STATIC_EXPORT && !is_bn()) {
        return '../' . $encoded;
    }
    return $encoded;
}

/**
 * Prefer a smaller pre-generated .webp sibling if present on disk.
 */
function optimized_asset_url(string $relPath): string
{
    $clean = ltrim($relPath, '/');
    $webpRel = preg_replace('/\.(jpe?g|png)$/i', '.webp', $clean);
    if ($webpRel !== null && $webpRel !== $clean && is_file(BASE_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $webpRel))) {
        return asset_url($webpRel);
    }
    return asset_url($clean);
}

/**
 * Return lightweight WebP thumbnail URL for clinical gallery photos, falling back to original.
 */
function media_thumb_url(array $photo): string
{
    $id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($photo['id'] ?? ''));
    if ($id !== '') {
        $thumbRel = 'assets/images/thumbs/' . $id . '.webp';
        if (is_file(BASE_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $thumbRel))) {
            return asset_url($thumbRel);
        }
    }
    return asset_url((string) ($photo['file'] ?? ''));
}

/**
 * Append filemtime query string for static CSS/JS cache busting.
 */
function versioned_asset_url(string $relPath): string
{
    $url = asset_url($relPath);
    $full = BASE_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($relPath, '/'));
    if (is_file($full)) {
        return $url . '?v=' . filemtime($full);
    }
    return $url;
}

/**
 * Generate language toggle URL preserving current page.
 */
function lang_switch_url(string $targetLang): string
{
    if (STATIC_EXPORT) {
        return '#lang-' . $targetLang;
    }
    $currentFile = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    $query = $_GET ?? [];
    $query['lang'] = $targetLang;
    return $currentFile . '?' . http_build_query($query);
}

/**
 * Check live chamber open/closed status in Asia/Dhaka timezone.
 * Sat (6), Mon (1), Wed (3): 09:00 - 13:00 & 15:00 - 20:00
 * Sun (7), Tue (2), Thu (4): 15:00 - 20:00
 * Fri (5): Closed (Online only)
 */
function get_chamber_status(): array
{
    $dayOfWeek = (int) date('N'); // 1=Mon ... 5=Fri, 6=Sat, 7=Sun
    $hour = (int) date('G');
    $isFriday = ($dayOfWeek === 5);
    $hasMorning = in_array($dayOfWeek, [6, 1, 3], true);

    $isMorningOpen = $hasMorning
        && $hour >= CLINIC_CONFIG['chamber_morning_start']
        && $hour < CLINIC_CONFIG['chamber_morning_end'];

    $isAfternoonOpen = !$isFriday
        && $hour >= CLINIC_CONFIG['chamber_open_hour']
        && $hour < CLINIC_CONFIG['chamber_close_hour'];

    if ($isFriday) {
        return [
            'open'     => false,
            'friday'   => true,
            'label_bn' => 'শুক্রবার: চেম্বার বন্ধ (অনলাইন পরামর্শ চালু)',
            'label_en' => 'Friday: Chamber Closed (Online Consult Open)',
            'badge_cls'=> 'bg-amber-100 text-amber-900 border-amber-300',
            'dot_cls'  => 'bg-amber-500',
        ];
    }

    if ($isMorningOpen) {
        return [
            'open'     => true,
            'friday'   => false,
            'label_bn' => 'সকালের চেম্বার এখন খোলা (সকাল ৯.০০ – ১.০০ টা)',
            'label_en' => 'Morning Chamber Open Now (9:00 AM – 1:00 PM)',
            'badge_cls'=> 'bg-emerald-100 text-emerald-900 border-emerald-300',
            'dot_cls'  => 'bg-emerald-500 animate-pulse',
        ];
    }

    if ($isAfternoonOpen) {
        return [
            'open'     => true,
            'friday'   => false,
            'label_bn' => 'বিকালের চেম্বার এখন খোলা (বিকাল ৩.০০ – রাত ৮.০০ টা)',
            'label_en' => 'Afternoon Chamber Open Now (3:00 PM – 8:00 PM)',
            'badge_cls'=> 'bg-emerald-100 text-emerald-900 border-emerald-300',
            'dot_cls'  => 'bg-emerald-500 animate-pulse',
        ];
    }

    return [
        'open'     => false,
        'friday'   => false,
        'label_bn' => 'শনি/সোম/বুধ: ৯–১ ও ৩–৮ | রবি/মঙ্গল/বৃহঃ: ৩–৮ (অনলাইন সিরিয়াল চলছে)',
        'label_en' => 'Sat/Mon/Wed: 9–1 & 3–8 | Sun/Tue/Thu: 3–8 PM (Online Serial Open)',
        'badge_cls'=> 'bg-white/90 text-forest border-forest/20',
        'dot_cls'  => 'bg-forest',
    ];
}

function csrf_token(): string
{
    if (PHP_SAPI === 'cli') {
        return 'cli-token';
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function get_doctor_portrait(): string
{
    $override = clinic_cfg('portrait_path');
    if (is_string($override) && $override !== '' && file_exists(BASE_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $override))) {
        return $override;
    }
    $candidates = [
        'assets/images/dr-shamim-khan.jpg',
        'assets/images/dr-shamim-khan.png',
        'assets/images/dr-shamim-khan.webp',
        'image_92d424.jpg',
    ];
    foreach ($candidates as $rel) {
        if (file_exists(BASE_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel))) {
            return $rel;
        }
    }
    return 'assets/images/dr-shamim-khan.jpg';
}

function clinic_cfg(string $key, mixed $default = null): mixed
{
    $overrides = function_exists('get_site_overrides') ? get_site_overrides() : [];
    $cfgOverrides = $overrides['config'] ?? [];
    if (array_key_exists($key, $cfgOverrides) && $cfgOverrides[$key] !== '' && $cfgOverrides[$key] !== null) {
        return $cfgOverrides[$key];
    }
    return CLINIC_CONFIG[$key] ?? $default;
}

function verify_admin_password(string $input): bool
{
    $hash = clinic_cfg('admin_password_hash');
    if (is_string($hash) && $hash !== '') {
        return password_verify($input, $hash);
    }
    return hash_equals((string) CLINIC_CONFIG['admin_password'], $input);
}

function normalize_bd_phone(string $phone): string
{
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    if (str_starts_with($digits, '880') && strlen($digits) === 13) {
        $digits = '0' . substr($digits, 3);
    }
    return $digits;
}

function is_valid_bd_phone(string $phone): bool
{
    $normalized = normalize_bd_phone($phone);
    return (bool) preg_match('/^01[3-9]\d{8}$/', $normalized);
}

function format_fee(string $visitCategory): int
{
    $fees = clinic_cfg('fees', CLINIC_CONFIG['fees']);
    return (int) match ($visitCategory) {
        'followup' => ($fees['followup'] ?? CLINIC_CONFIG['fees']['followup']),
        'online'   => ($fees['online'] ?? CLINIC_CONFIG['fees']['online']),
        default    => ($fees['new'] ?? CLINIC_CONFIG['fees']['new']),
    };
}

function visit_category_label(string $cat, string $lang = APP_LANG): string
{
    $map = [
        'new'      => ['bn' => 'নতুন রোগী (চেম্বার)', 'en' => 'New Patient (Chamber)'],
        'followup' => ['bn' => 'পুরাতন / ফলো-আপ (চেম্বার)', 'en' => 'Follow-up (Chamber)'],
        'online'   => ['bn' => 'অনলাইন ভিডিও পরামর্শ', 'en' => 'Online Video Consultation'],
    ];
    return $map[$cat][$lang] ?? $map['new'][$lang];
}

function status_meta(string $status): array
{
    return match ($status) {
        'confirmed' => [
            'bn' => 'নিশ্চিতকৃত (Confirmed)',
            'en' => 'Confirmed',
            'cls'=> 'bg-emerald-100 text-emerald-800 border-emerald-200',
        ],
        'completed' => [
            'bn' => 'সম্পন্ন হয়েছে',
            'en' => 'Completed',
            'cls'=> 'bg-blue-100 text-blue-800 border-blue-200',
        ],
        'cancelled' => [
            'bn' => 'বাতিল',
            'en' => 'Cancelled',
            'cls'=> 'bg-red-100 text-red-800 border-red-200',
        ],
        default => [
            'bn' => 'অপেক্ষমাণ (Pending)',
            'en' => 'Pending Review',
            'cls'=> 'bg-amber-100 text-amber-800 border-amber-200',
        ],
    };
}

require_once __DIR__ . '/storage.php';
