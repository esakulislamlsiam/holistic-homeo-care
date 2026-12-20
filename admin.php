<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'admin';
$pageTitle  = (is_bn() ? 'ডাক্তার অ্যাডমিন ড্যাশবোর্ড' : 'Doctor Admin Dashboard') . ' | ' . t('brandName');

if (isset($_GET['logout'])) {
    unset($_SESSION['hhc_admin_logged_in']);
    header('Location: admin.php');
    exit;
}

$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'admin_login') {
    $pass = (string) ($_POST['password'] ?? '');
    if (verify_admin_password($pass)) {
        $_SESSION['hhc_admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    }
    $loginError = is_bn() ? 'পাসওয়ার্ড সঠিক নয়।' : 'Incorrect password.';
}

$isLoggedIn = (bool) ($_SESSION['hhc_admin_logged_in'] ?? false);
$activeTab  = $_GET['tab'] ?? ($_POST['tab'] ?? 'appointments');
if (!in_array($activeTab, ['appointments', 'content', 'services', 'media', 'inbox'], true)) {
    $activeTab = 'appointments';
}

// Handle CSV Export
if ($isLoggedIn && isset($_GET['export_csv'])) {
    $appointments = get_appointments();
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="appointments_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'wb');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Serial Code', 'Token', 'Date', 'Slot', 'Name', 'Phone', 'Age', 'Type', 'Fee', 'Service', 'Problem', 'Status', 'Doctor Note']);
    foreach ($appointments as $a) {
        fputcsv($out, [
            $a['serial_code'] ?? '',
            $a['token_number'] ?? '',
            $a['date'] ?? '',
            $a['time_slot'] ?? '',
            $a['name'] ?? '',
            $a['phone'] ?? '',
            $a['age'] ?? '',
            $a['visit_type'] ?? '',
            $a['fee'] ?? '',
            $a['service'] ?? '',
            $a['problem'] ?? '',
            $a['status'] ?? 'pending',
            $a['doctor_note'] ?? '',
        ]);
    }
    fclose($out);
    exit;
}

// Flash helper
$flashSuccess = $_SESSION['hhc_flash_ok'] ?? '';
$flashError   = $_SESSION['hhc_flash_err'] ?? '';
unset($_SESSION['hhc_flash_ok'], $_SESSION['hhc_flash_err']);

function admin_redirect(string $tab, ?string $ok = null, ?string $err = null): never
{
    if ($ok !== null) {
        $_SESSION['hhc_flash_ok'] = $ok;
    }
    if ($err !== null) {
        $_SESSION['hhc_flash_err'] = $err;
    }
    header('Location: admin.php?tab=' . urlencode($tab));
    exit;
}

function handle_safe_upload(array $file, array $allowedMimes, string $subDir): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['error' => is_bn() ? 'ফাইল আপলোড সফল হয়নি।' : 'File upload failed.'];
    }
    $tmp = (string) ($file['tmp_name'] ?? '');
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        return ['error' => is_bn() ? 'অবৈধ ফাইল।' : 'Invalid upload.'];
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (string) $finfo->file($tmp);
    if (!isset($allowedMimes[$mime])) {
        return ['error' => (is_bn() ? 'অনুমোদিত ফরম্যাট নয়: ' : 'Unsupported file type: ') . $mime];
    }
    $ext = $allowedMimes[$mime];
    $targetDir = BASE_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $subDir;
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest = $targetDir . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($tmp, $dest)) {
        return ['error' => is_bn() ? 'ফাইল সংরক্ষণ করা যায়নি।' : 'Could not save uploaded file.'];
    }
    return ['path' => 'uploads/' . $subDir . '/' . $filename, 'mime' => $mime];
}

// Handle Authenticated Dashboard Actions
if ($isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        admin_redirect($activeTab, null, is_bn() ? 'সেশন টোকেন মেলেনি, আবার চেষ্টা করুন।' : 'Invalid CSRF token.');
    }

    $act = (string) ($_POST['action'] ?? '');

    // 1. Appointments Actions
    if ($act === 'update_status') {
        update_appointment_status((string) ($_POST['id'] ?? ''), (string) ($_POST['status'] ?? 'pending'));
        admin_redirect('appointments', is_bn() ? 'সিরিয়াল স্ট্যাটাস আপডেট হয়েছে।' : 'Appointment status updated.');
    } elseif ($act === 'save_appt_note') {
        update_appointment_note((string) ($_POST['id'] ?? ''), (string) ($_POST['doctor_note'] ?? ''));
        admin_redirect('appointments', is_bn() ? 'ডাক্তারের নোট সংরক্ষিত হয়েছে।' : 'Doctor note saved.');
    } elseif ($act === 'delete_appt') {
        delete_appointment((string) ($_POST['id'] ?? ''));
        admin_redirect('appointments', is_bn() ? 'অ্যাপয়েন্টমেন্ট মুছে ফেলা হয়েছে।' : 'Appointment deleted.');
    } elseif ($act === 'add_walkin_appt') {
        $name  = trim((string) ($_POST['name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        if ($name === '' || !is_valid_bd_phone($phone)) {
            admin_redirect('appointments', null, is_bn() ? 'রোগীর নাম ও ১১ ডিজিটের মোবাইল নম্বর দিন।' : 'Valid name and 11-digit BD phone required.');
        }
        $rec = create_appointment([
            'name'       => $name,
            'phone'      => $phone,
            'age'        => trim((string) ($_POST['age'] ?? '-')),
            'gender'     => trim((string) ($_POST['gender'] ?? 'male')),
            'visit_type' => trim((string) ($_POST['visit_type'] ?? 'new')),
            'service'    => trim((string) ($_POST['service'] ?? '')),
            'date'       => trim((string) ($_POST['date'] ?? date('Y-m-d'))),
            'time_slot'  => trim((string) ($_POST['time_slot'] ?? '15:00-17:30')),
            'problem'    => trim((string) ($_POST['problem'] ?? 'Chamber walk-in')),
        ]);
        update_appointment_status($rec['id'], 'confirmed');
        admin_redirect('appointments', (is_bn() ? 'নতুন সিরিয়াল যোগ হয়েছে: ' : 'Walk-in added: ') . $rec['serial_code']);
    }

    // 2. Content, Schedule, Fees & Contact Overrides
    elseif ($act === 'save_content') {
        $ov = get_site_overrides();
        $cfg = $ov['config'] ?? [];
        $cfg['phone_primary']     = normalize_bd_phone((string) ($_POST['phone_primary'] ?? CLINIC_CONFIG['phone_primary']));
        $cfg['phone_primary_fmt'] = trim((string) ($_POST['phone_primary_fmt'] ?? CLINIC_CONFIG['phone_primary_fmt']));
        $cfg['phone_primary_bn']  = trim((string) ($_POST['phone_primary_bn'] ?? CLINIC_CONFIG['phone_primary_bn']));
        $cfg['phone_sec']         = normalize_bd_phone((string) ($_POST['phone_sec'] ?? CLINIC_CONFIG['phone_sec']));
        $cfg['phone_sec_fmt']     = trim((string) ($_POST['phone_sec_fmt'] ?? CLINIC_CONFIG['phone_sec_fmt']));
        $cfg['phone_sec_bn']      = trim((string) ($_POST['phone_sec_bn'] ?? CLINIC_CONFIG['phone_sec_bn']));
        $cfg['whatsapp_intl']     = preg_replace('/\D+/', '', (string) ($_POST['whatsapp_intl'] ?? CLINIC_CONFIG['whatsapp_intl']));
        $cfg['email']             = trim((string) ($_POST['email'] ?? CLINIC_CONFIG['email']));
        $cfg['website']           = trim((string) ($_POST['website'] ?? CLINIC_CONFIG['website']));
        $cfg['address_bn']        = trim((string) ($_POST['address_bn'] ?? CLINIC_CONFIG['address_bn']));
        $cfg['address_en']        = trim((string) ($_POST['address_en'] ?? CLINIC_CONFIG['address_en']));
        $cfg['fees'] = [
            'new'      => max(0, (int) ($_POST['fee_new'] ?? 300)),
            'followup' => max(0, (int) ($_POST['fee_followup'] ?? 200)),
            'online'   => max(0, (int) ($_POST['fee_online'] ?? 300)),
        ];

        $editableKeys = [
            'brandName', 'doctorFullName', 'doctorShortName', 'doctorDegreesShort',
            'regBadge', 'badgeLecturer', 'motto', 'heroTitle', 'heroSubtitle',
            'hoursTitle', 'hoursSatMonWedLabel', 'hoursSatMonWedVal',
            'hoursSunTueThuLabel', 'hoursSunTueThuVal', 'hoursFriLabel', 'hoursFriVal',
            'aboutBioP1', 'aboutBioP2', 'aboutBioP3', 'footerCopy'
        ];
        foreach ($editableKeys as $k) {
            if (isset($_POST['bn_' . $k])) {
                $ov['i18n']['bn'][$k] = trim((string) $_POST['bn_' . $k]);
            }
            if (isset($_POST['en_' . $k])) {
                $ov['i18n']['en'][$k] = trim((string) $_POST['en_' . $k]);
            }
        }
        $ov['config'] = $cfg;
        save_site_overrides($ov);
        admin_redirect('content', is_bn() ? 'সব লিখা, সময়সূচি ও ফি আপডেট হয়েছে!' : 'Texts, schedule, and fees saved!');
    } elseif ($act === 'reset_content') {
        $ov = get_site_overrides();
        $keepPortrait = $ov['config']['portrait_path'] ?? '';
        $keepPass     = $ov['config']['admin_password_hash'] ?? '';
        $newOv = ['config' => [], 'i18n' => ['bn' => [], 'en' => []]];
        if ($keepPortrait !== '') {
            $newOv['config']['portrait_path'] = $keepPortrait;
        }
        if ($keepPass !== '') {
            $newOv['config']['admin_password_hash'] = $keepPass;
        }
        save_site_overrides($newOv);
        admin_redirect('content', is_bn() ? 'সব লিখা ডিফল্ট অবস্থায় ফিরিয়ে আনা হয়েছে।' : 'Content reset to defaults.');
    }

    // 3. Doctor Portrait & Services
    elseif ($act === 'upload_portrait') {
        $res = handle_safe_upload($_FILES['portrait'] ?? [], [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ], 'portrait');
        if (isset($res['error'])) {
            admin_redirect('services', null, $res['error']);
        }
        $ov = get_site_overrides();
        $ov['config']['portrait_path'] = $res['path'];
        save_site_overrides($ov);
        admin_redirect('services', is_bn() ? 'ডাক্তারের নতুন ছবি আপডেট হয়েছে!' : 'Doctor portrait updated!');
    } elseif ($act === 'reset_portrait') {
        $ov = get_site_overrides();
        unset($ov['config']['portrait_path']);
        save_site_overrides($ov);
        admin_redirect('services', is_bn() ? 'ডিফল্ট ডাক্তারের ছবি ফিরিয়ে আনা হয়েছে।' : 'Default doctor portrait restored.');
    } elseif ($act === 'save_services') {
        $current = get_services_catalog();
        $ids = $_POST['srv_id'] ?? [];
        $updated = [];
        foreach ($ids as $idx => $sid) {
            $base = $current[$idx] ?? ['icon' => 'fa-solid fa-notes-medical', 'color_bg' => 'bg-emerald-50 text-forest'];
            $condsBn = array_values(array_filter(array_map('trim', explode(',', (string) ($_POST['srv_conds_bn'][$idx] ?? '')))));
            $condsEn = array_values(array_filter(array_map('trim', explode(',', (string) ($_POST['srv_conds_en'][$idx] ?? '')))));
            $updated[] = [
                'id'            => preg_replace('/[^a-z0-9_-]/i', '', (string) $sid) ?: ('srv_' . $idx),
                'icon'          => trim((string) ($_POST['srv_icon'][$idx] ?? $base['icon'])),
                'color_bg'      => $base['color_bg'] ?? 'bg-emerald-50 text-forest',
                'title_bn'      => trim((string) ($_POST['srv_title_bn'][$idx] ?? '')),
                'title_en'      => trim((string) ($_POST['srv_title_en'][$idx] ?? '')),
                'short_bn'      => trim((string) ($_POST['srv_short_bn'][$idx] ?? '')),
                'short_en'      => trim((string) ($_POST['srv_short_en'][$idx] ?? '')),
                'desc_bn'       => trim((string) ($_POST['srv_desc_bn'][$idx] ?? '')),
                'desc_en'       => trim((string) ($_POST['srv_desc_en'][$idx] ?? '')),
                'conditions_bn' => $condsBn,
                'conditions_en' => $condsEn,
            ];
        }
        save_services_store($updated);
        admin_redirect('services', is_bn() ? 'চিকিৎসা সেবাসমূহ আপডেট হয়েছে!' : 'Services updated!');
    }

    // 4. Media Gallery (Upload / Edit / Toggle / Delete)
    elseif ($act === 'upload_media') {
        $mediaType = ($_POST['media_type'] ?? 'photo') === 'video' ? 'video' : 'photo';
        $allowed = $mediaType === 'video'
            ? ['video/mp4' => 'mp4', 'video/webm' => 'webm']
            : ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $res = handle_safe_upload($_FILES['media_file'] ?? [], $allowed, 'media');
        if (isset($res['error'])) {
            admin_redirect('media', null, $res['error']);
        }
        $store = get_case_media(false);
        $titleBn = trim((string) ($_POST['title_bn'] ?? 'নতুন কেস'));
        $titleEn = trim((string) ($_POST['title_en'] ?? $titleBn));
        if ($mediaType === 'video') {
            array_unshift($store['videos'], [
                'id'       => 'vid_' . bin2hex(random_bytes(4)),
                'visible'  => true,
                'file'     => $res['path'],
                'poster'   => 'assets/images/posters/v1.jpg',
                'title_bn' => $titleBn,
                'title_en' => $titleEn,
                'tag_bn'   => trim((string) ($_POST['tag_bn'] ?? 'কেস ভিডিও')),
                'tag_en'   => trim((string) ($_POST['tag_en'] ?? 'Case Video')),
            ]);
        } else {
            array_unshift($store['photos'], [
                'id'       => 'ph_' . bin2hex(random_bytes(4)),
                'visible'  => true,
                'file'     => $res['path'],
                'cat'      => trim((string) ($_POST['cat'] ?? 'skin')),
                'title_bn' => $titleBn,
                'title_en' => $titleEn,
            ]);
        }
        save_media_store($store);
        admin_redirect('media', is_bn() ? 'নতুন মিডিয়া সফলভাবে আপলোড হয়েছে!' : 'New media uploaded!');
    } elseif ($act === 'update_media_item') {
        $kind = ($_POST['kind'] ?? 'photos') === 'videos' ? 'videos' : 'photos';
        $id   = (string) ($_POST['id'] ?? '');
        $store = get_case_media(false);
        foreach ($store[$kind] as &$item) {
            if (($item['id'] ?? '') === $id) {
                $item['title_bn'] = trim((string) ($_POST['title_bn'] ?? ($item['title_bn'] ?? '')));
                $item['title_en'] = trim((string) ($_POST['title_en'] ?? ($item['title_en'] ?? '')));
                $item['visible']  = ($_POST['visible'] ?? '1') === '1';
                if ($kind === 'photos') {
                    $item['cat'] = trim((string) ($_POST['cat'] ?? ($item['cat'] ?? 'skin')));
                } else {
                    $item['tag_bn'] = trim((string) ($_POST['tag_bn'] ?? ($item['tag_bn'] ?? '')));
                    $item['tag_en'] = trim((string) ($_POST['tag_en'] ?? ($item['tag_en'] ?? '')));
                }
                break;
            }
        }
        unset($item);
        save_media_store($store);
        admin_redirect('media', is_bn() ? 'মিডিয়া তথ্য আপডেট হয়েছে।' : 'Media item updated.');
    } elseif ($act === 'delete_media_item') {
        $kind = ($_POST['kind'] ?? 'photos') === 'videos' ? 'videos' : 'photos';
        $id   = (string) ($_POST['id'] ?? '');
        $store = get_case_media(false);
        $store[$kind] = array_values(array_filter($store[$kind], function ($item) use ($id) {
            if (($item['id'] ?? '') === $id) {
                $rel = (string) ($item['file'] ?? '');
                if (str_starts_with($rel, 'uploads/')) {
                    $abs = BASE_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
                    if (file_exists($abs)) {
                        @unlink($abs);
                    }
                }
                return false;
            }
            return true;
        }));
        save_media_store($store);
        admin_redirect('media', is_bn() ? 'মিডিয়া আইটেম সরানো হয়েছে।' : 'Media item deleted.');
    }

    // 5. Inbox, Reviews & Password
    elseif ($act === 'mark_read') {
        mark_message_read((string) ($_POST['id'] ?? ''));
        admin_redirect('inbox', is_bn() ? 'বার্তা পঠিত হিসেবে চিহ্নিত হয়েছে।' : 'Message marked as read.');
    } elseif ($act === 'toggle_review') {
        toggle_review_approval((string) ($_POST['id'] ?? ''), ($_POST['approved'] ?? '0') === '1');
        admin_redirect('inbox', is_bn() ? 'রিভিউ স্ট্যাটাস আপডেট হয়েছে।' : 'Review status updated.');
    } elseif ($act === 'change_password') {
        $p1 = (string) ($_POST['new_password'] ?? '');
        $p2 = (string) ($_POST['confirm_password'] ?? '');
        if (strlen($p1) < 6 || $p1 !== $p2) {
            admin_redirect('inbox', null, is_bn() ? 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে এবং উভয় ঘরে মিলতে হবে।' : 'Password must be at least 6 characters and match.');
        }
        $ov = get_site_overrides();
        $ov['config']['admin_password_hash'] = password_hash($p1, PASSWORD_DEFAULT);
        save_site_overrides($ov);
        admin_redirect('inbox', is_bn() ? 'অ্যাডমিন পাসওয়ার্ড পরিবর্তন করা হয়েছে!' : 'Admin password updated!');
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="py-10 bg-mint-soft min-h-[75vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (!$isLoggedIn): ?>
            <div class="max-w-md mx-auto bg-white rounded-3xl shadow-xl border border-mint p-8 space-y-5 mt-8">
                <div class="text-center space-y-2">
                    <div class="w-14 h-14 rounded-2xl bg-forest text-white mx-auto flex items-center justify-center text-2xl">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                    <h1 class="font-heading font-bold text-2xl text-charcoal">
                        <?= is_bn() ? 'ডাক্তার ও CMS ড্যাশবোর্ড' : 'Doctor & CMS Dashboard' ?>
                    </h1>
                    <p class="text-xs text-gray-500">
                        <?= is_bn() ? 'ওয়েবসাইটের সব লিখা, ছবি, মিডিয়া এবং অ্যাপয়েন্টমেন্ট পরিচালনা করতে লগইন করুন' : 'Sign in to manage appointments, media, photos, and site content' ?>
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
                        <input type="password" name="password" required autofocus placeholder="••••••••••"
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
            $services     = get_services_catalog();
            $caseMedia    = get_case_media(false);
            $slots        = get_time_slots();
            $fees         = clinic_cfg('fees', CLINIC_CONFIG['fees']);
            $today        = date('Y-m-d');

            $todayCount     = count(array_filter($appointments, fn($a) => ($a['date'] ?? '') === $today));
            $pendingCount   = count(array_filter($appointments, fn($a) => ($a['status'] ?? 'pending') === 'pending'));
            $confirmedCount = count(array_filter($appointments, fn($a) => ($a['status'] ?? '') === 'confirmed'));
            $unreadMsgs     = count(array_filter($messages, fn($m) => !($m['read'] ?? false)));
        ?>
            <!-- Top Header & Actions -->
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="font-heading font-bold text-2xl sm:text-3xl text-charcoal">
                        <?= is_bn() ? 'চেম্বার ও ওয়েবসাইট ম্যানেজমেন্ট ড্যাশবোর্ড' : 'Chamber & CMS Dashboard' ?>
                    </h1>
                    <p class="text-sm text-gray-600"><?= e(t('doctorFullName')) ?> • <?= e(date('d M Y')) ?></p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="index.php" target="_blank" class="inline-flex items-center gap-2 bg-white border border-mint text-forest hover:bg-mint/40 font-heading font-semibold text-sm px-4 py-2 rounded-xl">
                        <i class="fa-solid fa-up-right-from-square"></i>
                        <span><?= is_bn() ? 'ওয়েবসাইট দেখুন' : 'View Site' ?></span>
                    </a>
                    <a href="admin.php?logout=1" class="inline-flex items-center gap-2 bg-white border border-red-200 text-crimsonAlert hover:bg-red-50 font-heading font-semibold text-sm px-4 py-2 rounded-xl">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span><?= is_bn() ? 'লগআউট' : 'Logout' ?></span>
                    </a>
                </div>
            </div>

            <?php if ($flashSuccess !== ''): ?>
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl px-5 py-3.5 text-sm flex items-center gap-2.5 shadow-sm">
                    <i class="fa-solid fa-circle-check text-forest text-lg"></i>
                    <span><?= e($flashSuccess) ?></span>
                </div>
            <?php endif; ?>
            <?php if ($flashError !== ''): ?>
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 rounded-2xl px-5 py-3.5 text-sm flex items-center gap-2.5 shadow-sm">
                    <i class="fa-solid fa-triangle-exclamation text-lg"></i>
                    <span><?= e($flashError) ?></span>
                </div>
            <?php endif; ?>

            <!-- Navigation Tabs -->
            <div class="flex flex-wrap gap-2 mb-8 border-b border-mint pb-4">
                <?php
                $tabs = [
                    'appointments' => [is_bn() ? 'অ্যাপয়েন্টমেন্ট' : 'Appointments', 'fa-regular fa-calendar-check', count($appointments)],
                    'content'      => [is_bn() ? 'লিখা, সময় ও ফি' : 'Texts, Hours & Fees', 'fa-solid fa-pen-to-square', null],
                    'services'     => [is_bn() ? 'ডাক্তারের ছবি ও সেবা' : 'Photo & Services', 'fa-solid fa-user-doctor', count($services)],
                    'media'        => [is_bn() ? 'মিডিয়া (ছবি ও ভিডিও)' : 'Media Gallery', 'fa-solid fa-photo-film', count($caseMedia['videos']) + count($caseMedia['photos'])],
                    'inbox'        => [is_bn() ? 'বার্তা, রিভিউ ও পাসওয়ার্ড' : 'Inbox & Security', 'fa-regular fa-envelope', $unreadMsgs],
                ];
                foreach ($tabs as $tKey => [$tLabel, $tIcon, $tCount]):
                    $isAct = ($activeTab === $tKey);
                ?>
                    <a href="admin.php?tab=<?= e($tKey) ?>"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-heading font-semibold text-xs sm:text-sm transition-all <?= $isAct ? 'bg-forest text-white shadow-md' : 'bg-white text-gray-700 border border-mint hover:border-forest/30' ?>">
                        <i class="<?= e($tIcon) ?>"></i>
                        <span><?= e($tLabel) ?></span>
                        <?php if ($tCount !== null): ?>
                            <span class="px-2 py-0.5 rounded-full text-[11px] <?= $isAct ? 'bg-white/20 text-white' : 'bg-mint text-forest' ?>">
                                <?= e(bn_digits($tCount)) ?>
                            </span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- ==================== TAB 1: APPOINTMENTS ==================== -->
            <?php if ($activeTab === 'appointments'):
                $qFilter      = trim((string) ($_GET['q'] ?? ''));
                $statusFilter = trim((string) ($_GET['status'] ?? 'all'));
                $dateFilter   = trim((string) ($_GET['date'] ?? ''));

                $filtered = array_values(array_filter($appointments, function ($a) use ($qFilter, $statusFilter, $dateFilter) {
                    if ($statusFilter !== 'all' && ($a['status'] ?? 'pending') !== $statusFilter) {
                        return false;
                    }
                    if ($dateFilter !== '' && ($a['date'] ?? '') !== $dateFilter) {
                        return false;
                    }
                    if ($qFilter !== '') {
                        $hay = strtolower(($a['serial_code'] ?? '') . ' ' . ($a['name'] ?? '') . ' ' . ($a['phone'] ?? '') . ' ' . ($a['problem'] ?? ''));
                        if (!str_contains($hay, strtolower($qFilter))) {
                            return false;
                        }
                    }
                    return true;
                }));
            ?>
                <!-- KPI Cards -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white rounded-2xl p-5 border border-mint shadow-sm">
                        <span class="text-xs text-gray-500"><?= is_bn() ? 'মোট সিরিয়াল' : 'Total Serials' ?></span>
                        <strong class="block text-3xl font-heading text-forest mt-1"><?= e(bn_digits(count($appointments))) ?></strong>
                    </div>
                    <div class="bg-white rounded-2xl p-5 border border-mint shadow-sm">
                        <span class="text-xs text-gray-500"><?= is_bn() ? 'আজকের সিরিয়াল' : 'Today' ?></span>
                        <strong class="block text-3xl font-heading text-charcoal mt-1"><?= e(bn_digits($todayCount)) ?></strong>
                    </div>
                    <div class="bg-white rounded-2xl p-5 border border-mint shadow-sm">
                        <span class="text-xs text-gray-500"><?= is_bn() ? 'অপেক্ষমাণ (Pending)' : 'Pending' ?></span>
                        <strong class="block text-3xl font-heading text-amber-600 mt-1"><?= e(bn_digits($pendingCount)) ?></strong>
                    </div>
                    <div class="bg-white rounded-2xl p-5 border border-mint shadow-sm">
                        <span class="text-xs text-gray-500"><?= is_bn() ? 'নিশ্চিতকৃত (Confirmed)' : 'Confirmed' ?></span>
                        <strong class="block text-3xl font-heading text-emerald-700 mt-1"><?= e(bn_digits($confirmedCount)) ?></strong>
                    </div>
                </div>

                <!-- Search / Filter / Walk-in Bar -->
                <div class="bg-white rounded-2xl p-5 border border-mint shadow-sm mb-6 space-y-4">
                    <form method="GET" action="admin.php" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                        <input type="hidden" name="tab" value="appointments">
                        <input type="text" name="q" value="<?= e($qFilter) ?>" placeholder="<?= is_bn() ? 'নাম, মোবাইল বা সিরিয়াল কোড...' : 'Name, phone, serial...' ?>" class="px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm outline-none focus:border-forest">
                        <select name="status" class="px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm bg-white outline-none focus:border-forest">
                            <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>><?= is_bn() ? 'সকল স্ট্যাটাস' : 'All Statuses' ?></option>
                            <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="confirmed" <?= $statusFilter === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                            <option value="completed" <?= $statusFilter === 'completed' ? 'selected' : '' ?>>Completed</option>
                            <option value="cancelled" <?= $statusFilter === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                        <input type="date" name="date" value="<?= e($dateFilter) ?>" class="px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm outline-none focus:border-forest">
                        <button type="submit" class="bg-forest text-white font-heading font-semibold text-sm rounded-xl px-4 py-2.5">
                            <i class="fa-solid fa-filter mr-1"></i><?= is_bn() ? 'ফিল্টার' : 'Filter' ?>
                        </button>
                        <a href="admin.php?export_csv=1" class="inline-flex items-center justify-center gap-2 bg-mint text-forest font-heading font-semibold text-sm rounded-xl px-4 py-2.5 hover:bg-forest hover:text-white transition-colors">
                            <i class="fa-solid fa-file-csv"></i><span><?= is_bn() ? 'CSV ডাউনলোড' : 'Export CSV' ?></span>
                        </a>
                    </form>

                    <!-- Quick Walk-in Serial Form -->
                    <details class="border-t border-gray-100 pt-3">
                        <summary class="cursor-pointer font-heading font-bold text-sm text-forest">
                            <i class="fa-solid fa-plus-circle mr-1"></i><?= is_bn() ? 'সরাসরি চেম্বার / ফোনের সিরিয়াল যোগ করুন' : 'Add Manual / Walk-in Appointment' ?>
                        </summary>
                        <form method="POST" action="admin.php?tab=appointments" class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-6 gap-3 mt-4">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="add_walkin_appt">
                            <input type="text" name="name" required placeholder="<?= is_bn() ? 'রোগীর নাম *' : 'Patient Name *' ?>" class="px-3 py-2 rounded-xl border border-gray-300 text-sm">
                            <input type="tel" name="phone" required placeholder="017XXXXXXXX *" class="px-3 py-2 rounded-xl border border-gray-300 text-sm">
                            <input type="text" name="age" placeholder="<?= is_bn() ? 'বয়স' : 'Age' ?>" class="px-3 py-2 rounded-xl border border-gray-300 text-sm">
                            <input type="date" name="date" value="<?= date('Y-m-d') ?>" class="px-3 py-2 rounded-xl border border-gray-300 text-sm">
                            <select name="time_slot" class="px-3 py-2 rounded-xl border border-gray-300 text-sm bg-white">
                                <?php foreach ($slots as $sk => $sm): ?>
                                    <option value="<?= e($sk) ?>"><?= e(is_bn() ? $sm['bn'] : $sm['en']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="bg-forest text-white font-heading font-bold text-sm rounded-xl px-4 py-2"><?= is_bn() ? 'যোগ করুন' : 'Add Serial' ?></button>
                        </form>
                    </details>
                </div>

                <!-- Appointments Table -->
                <div class="bg-white rounded-3xl shadow-sm border border-mint overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-mint-soft text-xs uppercase text-gray-600">
                                <tr>
                                    <th class="px-5 py-3"><?= is_bn() ? 'সিরিয়াল ও তারিখ' : 'Serial & Date' ?></th>
                                    <th class="px-5 py-3"><?= is_bn() ? 'রোগী' : 'Patient' ?></th>
                                    <th class="px-5 py-3"><?= is_bn() ? 'সমস্যা ও ডাক্তারের নোট' : 'Symptoms & Note' ?></th>
                                    <th class="px-5 py-3"><?= is_bn() ? 'স্ট্যাটাস' : 'Status' ?></th>
                                    <th class="px-5 py-3"><?= is_bn() ? 'অ্যাকশন' : 'Actions' ?></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php if (empty($filtered)): ?>
                                    <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500"><?= is_bn() ? 'কোনো সিরিয়াল পাওয়া যায়নি।' : 'No appointments found.' ?></td></tr>
                                <?php else: foreach ($filtered as $appt):
                                    $stMeta = status_meta((string) ($appt['status'] ?? 'pending'));
                                    $slotLabel = $slots[$appt['time_slot']][APP_LANG] ?? ($appt['time_slot'] ?? '');
                                    $ptWa = 'https://wa.me/88' . ltrim((string) ($appt['phone'] ?? ''), '88') . '?text=' . rawurlencode("Holistic Homeo Care: আপনার সিরিয়াল {$appt['serial_code']} ({$appt['date']}, {$slotLabel})।");
                                ?>
                                    <tr class="hover:bg-gray-50/70 align-top">
                                        <td class="px-5 py-4 whitespace-nowrap">
                                            <span class="font-heading font-bold text-forest block"><?= e($appt['serial_code']) ?></span>
                                            <span class="text-xs text-gray-500 block"><?= e($appt['date']) ?></span>
                                            <span class="text-[11px] text-gray-500"><?= e($slotLabel) ?></span>
                                        </td>
                                        <td class="px-5 py-4">
                                            <strong class="block text-charcoal"><?= e($appt['name']) ?></strong>
                                            <a href="tel:<?= e($appt['phone']) ?>" class="text-xs text-crimsonAlert font-semibold hover:underline"><?= e($appt['phone']) ?></a>
                                            <span class="block text-xs text-gray-500"><?= e($appt['age']) ?> • <?= e(visit_category_label((string) ($appt['visit_type'] ?? 'new'))) ?></span>
                                        </td>
                                        <td class="px-5 py-4 min-w-[230px]">
                                            <p class="text-xs text-gray-700 mb-2"><?= e($appt['problem']) ?></p>
                                            <form method="POST" action="admin.php?tab=appointments" class="flex gap-1.5">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="action" value="save_appt_note">
                                                <input type="hidden" name="id" value="<?= e($appt['id']) ?>">
                                                <input type="text" name="doctor_note" value="<?= e($appt['doctor_note'] ?? '') ?>" placeholder="<?= is_bn() ? 'প্রেসক্রিপশন/নোট...' : 'Doctor note...' ?>" class="flex-1 px-2.5 py-1 rounded-lg border border-gray-200 text-xs">
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-gray-100 hover:bg-forest hover:text-white text-xs font-semibold"><?= is_bn() ? 'সেভ' : 'Save' ?></button>
                                            </form>
                                        </td>
                                        <td class="px-5 py-4">
                                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border <?= e($stMeta['cls']) ?>">
                                                <?= e(is_bn() ? $stMeta['bn'] : $stMeta['en']) ?>
                                            </span>
                                        </td>
                                        <td class="px-5 py-4">
                                            <div class="flex flex-wrap gap-1.5">
                                                <?php foreach (['confirmed' => ['bg-emerald-600 text-white', is_bn() ? 'নিশ্চিত' : 'Confirm'], 'completed' => ['bg-blue-600 text-white', is_bn() ? 'সম্পন্ন' : 'Done'], 'cancelled' => ['bg-amber-100 text-amber-800', is_bn() ? 'বাতিল' : 'Cancel']] as $stKey => [$btnCls, $btnTxt]): ?>
                                                    <form method="POST" action="admin.php?tab=appointments" class="inline">
                                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                        <input type="hidden" name="action" value="update_status">
                                                        <input type="hidden" name="id" value="<?= e($appt['id']) ?>">
                                                        <input type="hidden" name="status" value="<?= e($stKey) ?>">
                                                        <button class="px-2.5 py-1 rounded-lg text-xs font-semibold <?= e($btnCls) ?>"><?= e($btnTxt) ?></button>
                                                    </form>
                                                <?php endforeach; ?>
                                                <a href="<?= e($ptWa) ?>" target="_blank" rel="noopener noreferrer" class="px-2.5 py-1 rounded-lg bg-[#25D366] text-white text-xs" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                                                <form method="POST" action="admin.php?tab=appointments" class="inline" onsubmit="return confirm('Delete this appointment?');">
                                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                    <input type="hidden" name="action" value="delete_appt">
                                                    <input type="hidden" name="id" value="<?= e($appt['id']) ?>">
                                                    <button class="px-2 py-1 rounded-lg bg-red-50 text-crimsonAlert text-xs" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <!-- ==================== TAB 2: TEXTS, SCHEDULE, FEES & CONTACT ==================== -->
            <?php elseif ($activeTab === 'content'): ?>
                <form method="POST" action="admin.php?tab=content" class="space-y-6">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="save_content">

                    <!-- Contact, Phones & Fees -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-mint shadow-sm space-y-5">
                        <h2 class="font-heading font-bold text-xl text-forest border-b border-mint pb-3">
                            <?= is_bn() ? 'ফি, মোবাইল নম্বর ও চেম্বারের ঠিকানা' : 'Fees, Phones & Chamber Contact' ?>
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1"><?= is_bn() ? 'নতুন রোগী ফি (টাকা)' : 'New Patient Fee (BDT)' ?></label>
                                <input type="number" name="fee_new" value="<?= (int) $fees['new'] ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1"><?= is_bn() ? 'পুরাতন/ফলো-আপ ফি (টাকা)' : 'Follow-up Fee (BDT)' ?></label>
                                <input type="number" name="fee_followup" value="<?= (int) $fees['followup'] ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1"><?= is_bn() ? 'অনলাইন ভিডিও ফি (টাকা)' : 'Online Fee (BDT)' ?></label>
                                <input type="number" name="fee_online" value="<?= (int) $fees['online'] ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">Primary Phone (tel:)</label>
                                <input type="text" name="phone_primary" value="<?= e(clinic_cfg('phone_primary')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">Primary Phone (EN Display)</label>
                                <input type="text" name="phone_primary_fmt" value="<?= e(clinic_cfg('phone_primary_fmt')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">Primary Phone (BN Display)</label>
                                <input type="text" name="phone_primary_bn" value="<?= e(clinic_cfg('phone_primary_bn')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">Secondary Phone (tel:)</label>
                                <input type="text" name="phone_sec" value="<?= e(clinic_cfg('phone_sec')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">Secondary Phone (EN)</label>
                                <input type="text" name="phone_sec_fmt" value="<?= e(clinic_cfg('phone_sec_fmt')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">Secondary Phone (BN)</label>
                                <input type="text" name="phone_sec_bn" value="<?= e(clinic_cfg('phone_sec_bn')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">WhatsApp Intl (e.g. 88017...)</label>
                                <input type="text" name="whatsapp_intl" value="<?= e(clinic_cfg('whatsapp_intl')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">Email</label>
                                <input type="email" name="email" value="<?= e(clinic_cfg('email')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">Website</label>
                                <input type="text" name="website" value="<?= e(clinic_cfg('website')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1"><?= is_bn() ? 'ঠিকানা (বাংলা)' : 'Address (BN)' ?></label>
                                <input type="text" name="address_bn" value="<?= e(clinic_cfg('address_bn')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">Address (EN)</label>
                                <input type="text" name="address_en" value="<?= e(clinic_cfg('address_en')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                            </div>
                        </div>
                    </div>

                    <!-- Bilingual Website Texts & Schedule -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-mint shadow-sm space-y-5">
                        <h2 class="font-heading font-bold text-xl text-forest border-b border-mint pb-3">
                            <?= is_bn() ? 'ওয়েবসাইটের সকল লিখা ও সময়সূচি (বাংলা ও English)' : 'Website Texts & Visiting Hours (BN & EN)' ?>
                        </h2>
                        <?php
                        $textFields = [
                            ['brandName', 'ক্লিনিকের নাম / Brand Name', 'text'],
                            ['doctorFullName', 'ডাক্তারের নাম / Doctor Name', 'text'],
                            ['doctorDegreesShort', 'ডিগ্রি / Qualifications', 'text'],
                            ['badgeLecturer', 'পদবি ব্যাজ / Designation Badge', 'text'],
                            ['regBadge', 'নিবন্ধন ব্যাজ / Reg Badge', 'text'],
                            ['motto', 'চিকিৎসার মূলনীতি / Motto', 'text'],
                            ['heroTitle', 'হিরো শিরোনাম / Hero Headline (HTML allowed)', 'textarea'],
                            ['heroSubtitle', 'হিরো সাব-টাইটেল / Hero Subtitle', 'textarea'],
                            ['hoursTitle', 'সময়সূচির শিরোনাম / Schedule Title', 'text'],
                            ['hoursSatMonWedLabel', 'শনি/সোম/বুধ লেবেল', 'text'],
                            ['hoursSatMonWedVal', 'শনি/সোম/বুধ সময়', 'text'],
                            ['hoursSunTueThuLabel', 'রবি/মঙ্গল/বৃহঃ লেবেল', 'text'],
                            ['hoursSunTueThuVal', 'রবি/মঙ্গল/বৃহঃ সময়', 'text'],
                            ['hoursFriLabel', 'শুক্রবার লেবেল', 'text'],
                            ['hoursFriVal', 'শুক্রবার সময়', 'text'],
                            ['aboutBioP1', 'পরিচিতি অনুচ্ছেদ ১ / Bio Para 1', 'textarea'],
                            ['aboutBioP2', 'পরিচিতি অনুচ্ছেদ ২ / Bio Para 2', 'textarea'],
                            ['aboutBioP3', 'পরিচিতি অনুচ্ছেদ ৩ / Bio Para 3', 'textarea'],
                            ['footerCopy', 'ফুটার কপিরাইট / Footer Copyright', 'text'],
                        ];
                        foreach ($textFields as [$key, $label, $type]):
                        ?>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pb-3 border-b border-gray-100">
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1"><?= e($label) ?> (বাংলা)</label>
                                    <?php if ($type === 'textarea'): ?>
                                        <textarea name="bn_<?= e($key) ?>" rows="2" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm"><?= e(t($key, 'bn')) ?></textarea>
                                    <?php else: ?>
                                        <input type="text" name="bn_<?= e($key) ?>" value="<?= e(t($key, 'bn')) ?>" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm">
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1"><?= e($label) ?> (EN)</label>
                                    <?php if ($type === 'textarea'): ?>
                                        <textarea name="en_<?= e($key) ?>" rows="2" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm"><?= e(t($key, 'en')) ?></textarea>
                                    <?php else: ?>
                                        <input type="text" name="en_<?= e($key) ?>" value="<?= e(t($key, 'en')) ?>" class="w-full px-3 py-2 rounded-xl border border-gray-300 text-sm">
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                            <button type="submit" class="bg-forest hover:bg-forest-dark text-white font-heading font-bold px-7 py-3 rounded-xl shadow">
                                <i class="fa-solid fa-floppy-disk mr-1.5"></i><?= is_bn() ? 'সব পরিবর্তন সেভ করুন' : 'Save All Changes' ?>
                            </button>
                        </div>
                    </div>
                </form>

                <form method="POST" action="admin.php?tab=content" class="mt-4" onsubmit="return confirm('Reset all texts & fees to defaults?');">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="reset_content">
                    <button type="submit" class="text-xs text-crimsonAlert font-semibold hover:underline">
                        <i class="fa-solid fa-rotate-left mr-1"></i><?= is_bn() ? 'সব লিখা ডিফল্ট অবস্থায় রিসেট করুন' : 'Reset Texts & Fees to Defaults' ?>
                    </button>
                </form>

            <!-- ==================== TAB 3: DOCTOR PHOTO & SERVICES ==================== -->
            <?php elseif ($activeTab === 'services'): ?>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
                    <!-- Doctor Portrait Uploader -->
                    <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-mint shadow-sm space-y-4">
                        <h2 class="font-heading font-bold text-lg text-forest">
                            <?= is_bn() ? 'ডাক্তারের প্রোফাইল ছবি পরিবর্তন' : 'Update Doctor Portrait Photo' ?>
                        </h2>
                        <div class="w-48 aspect-[4/5] rounded-2xl overflow-hidden border border-mint mx-auto bg-mint-soft">
                            <img src="<?= e(asset_url(get_doctor_portrait())) ?>" alt="Doctor Portrait" class="w-full h-full object-cover object-top">
                        </div>
                        <form method="POST" action="admin.php?tab=services" enctype="multipart/form-data" class="space-y-3">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="upload_portrait">
                            <input type="file" name="portrait" accept="image/jpeg,image/png,image/webp" required class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-mint file:text-forest file:font-semibold">
                            <button type="submit" class="w-full bg-forest hover:bg-forest-dark text-white font-heading font-bold text-sm py-2.5 rounded-xl">
                                <i class="fa-solid fa-upload mr-1.5"></i><?= is_bn() ? 'নতুন ছবি আপলোড করুন' : 'Upload New Portrait' ?>
                            </button>
                        </form>
                        <form method="POST" action="admin.php?tab=services">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="reset_portrait">
                            <button type="submit" class="text-xs text-gray-500 hover:text-forest underline">
                                <?= is_bn() ? 'আগের ডিফল্ট ছবি ফিরিয়ে আনুন' : 'Restore Default Portrait' ?>
                            </button>
                        </form>
                    </div>

                    <!-- Edit Clinical Services -->
                    <div class="lg:col-span-7 bg-white rounded-3xl p-6 border border-mint shadow-sm">
                        <h2 class="font-heading font-bold text-lg text-forest mb-4">
                            <?= is_bn() ? 'চিকিৎসা সেবাসমূহ মডিফাই করুন' : 'Edit Treatment Services' ?>
                        </h2>
                        <form method="POST" action="admin.php?tab=services" class="space-y-5">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="save_services">
                            <?php foreach ($services as $idx => $srv): ?>
                                <div class="p-4 rounded-2xl bg-mint-soft border border-mint space-y-3">
                                    <input type="hidden" name="srv_id[]" value="<?= e($srv['id']) ?>">
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                        <input type="text" name="srv_title_bn[]" value="<?= e($srv['title_bn']) ?>" placeholder="শিরোনাম (BN)" class="px-3 py-2 rounded-xl border border-gray-300 bg-white text-sm font-semibold">
                                        <input type="text" name="srv_title_en[]" value="<?= e($srv['title_en']) ?>" placeholder="Title (EN)" class="px-3 py-2 rounded-xl border border-gray-300 bg-white text-sm font-semibold">
                                        <input type="text" name="srv_icon[]" value="<?= e($srv['icon']) ?>" placeholder="FA Icon Class" class="px-3 py-2 rounded-xl border border-gray-300 bg-white text-xs">
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <textarea name="srv_short_bn[]" rows="2" placeholder="সংক্ষিপ্ত (BN)" class="px-3 py-2 rounded-xl border border-gray-300 bg-white text-xs"><?= e($srv['short_bn']) ?></textarea>
                                        <textarea name="srv_short_en[]" rows="2" placeholder="Short (EN)" class="px-3 py-2 rounded-xl border border-gray-300 bg-white text-xs"><?= e($srv['short_en']) ?></textarea>
                                        <textarea name="srv_desc_bn[]" rows="2" placeholder="বিস্তারিত (BN)" class="px-3 py-2 rounded-xl border border-gray-300 bg-white text-xs"><?= e($srv['desc_bn']) ?></textarea>
                                        <textarea name="srv_desc_en[]" rows="2" placeholder="Full Desc (EN)" class="px-3 py-2 rounded-xl border border-gray-300 bg-white text-xs"><?= e($srv['desc_en']) ?></textarea>
                                        <input type="text" name="srv_conds_bn[]" value="<?= e(implode(', ', $srv['conditions_bn'] ?? [])) ?>" placeholder="রোগের ট্যাগ (কমা দিয়ে)" class="px-3 py-2 rounded-xl border border-gray-300 bg-white text-xs">
                                        <input type="text" name="srv_conds_en[]" value="<?= e(implode(', ', $srv['conditions_en'] ?? [])) ?>" placeholder="Condition tags (comma separated)" class="px-3 py-2 rounded-xl border border-gray-300 bg-white text-xs">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <button type="submit" class="bg-forest hover:bg-forest-dark text-white font-heading font-bold px-6 py-3 rounded-xl shadow">
                                <i class="fa-solid fa-floppy-disk mr-1.5"></i><?= is_bn() ? 'সেবাসমূহ সেভ করুন' : 'Save Services' ?>
                            </button>
                        </form>
                    </div>
                </div>

            <!-- ==================== TAB 4: MEDIA GALLERY (PHOTOS & VIDEOS) ==================== -->
            <?php elseif ($activeTab === 'media'): ?>
                <!-- Upload New Photo / Video -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-mint shadow-sm mb-8">
                    <h2 class="font-heading font-bold text-xl text-forest mb-4">
                        <i class="fa-solid fa-cloud-arrow-up mr-2"></i><?= is_bn() ? 'নতুন কেস ছবি বা ভিডিও আপলোড করুন' : 'Upload New Photo or Video' ?>
                    </h2>
                    <form method="POST" action="admin.php?tab=media" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="upload_media">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1"><?= is_bn() ? 'ধরন' : 'Media Type' ?></label>
                            <select name="media_type" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm bg-white">
                                <option value="photo"><?= is_bn() ? 'ছবি (JPG / PNG / WEBP)' : 'Photo (JPG/PNG/WEBP)' ?></option>
                                <option value="video"><?= is_bn() ? 'ভিডিও (MP4 / WEBM)' : 'Video (MP4/WEBM)' ?></option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1"><?= is_bn() ? 'ক্যাটাগরি (ছবির জন্য)' : 'Category' ?></label>
                            <select name="cat" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm bg-white">
                                <option value="skin"><?= is_bn() ? 'চর্মরোগ' : 'Skin Care' ?></option>
                                <option value="eczema"><?= is_bn() ? 'একজিমা' : 'Eczema' ?></option>
                                <option value="ulcer"><?= is_bn() ? 'ক্ষত ও আলসার' : 'Ulcer & Foot' ?></option>
                                <option value="pediatric"><?= is_bn() ? 'শিশু রোগ' : 'Pediatric' ?></option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1"><?= is_bn() ? 'ফাইল নির্বাচন করুন *' : 'Choose File *' ?></label>
                            <input type="file" name="media_file" required class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-mint file:text-forest file:font-semibold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1"><?= is_bn() ? 'শিরোনাম (বাংলা)' : 'Title (BN)' ?></label>
                            <input type="text" name="title_bn" required placeholder="<?= is_bn() ? 'যেমন: অ্যালার্জি কেস ফলো-আপ' : 'Title in Bengali' ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Title (English)</label>
                            <input type="text" name="title_en" placeholder="English title" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full bg-forest hover:bg-forest-dark text-white font-heading font-bold text-sm py-2.5 rounded-xl shadow">
                                <i class="fa-solid fa-plus mr-1.5"></i><?= is_bn() ? 'আপলোড করুন' : 'Upload Media' ?>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Videos List -->
                <div class="bg-white rounded-3xl p-6 border border-mint shadow-sm mb-8 space-y-4">
                    <h3 class="font-heading font-bold text-lg text-charcoal"><?= is_bn() ? 'ভিডিও তালিকা' : 'Videos' ?> (<?= e(bn_digits(count($caseMedia['videos']))) ?>)</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php foreach ($caseMedia['videos'] as $vid): ?>
                            <div class="p-4 rounded-2xl border border-mint bg-mint-soft flex gap-4 items-start">
                                <img src="<?= e(asset_url($vid['poster'] ?? 'assets/images/posters/v1.jpg')) ?>" alt="" class="w-20 h-28 object-cover rounded-xl shrink-0 bg-black">
                                <div class="flex-1 space-y-2">
                                    <form method="POST" action="admin.php?tab=media" class="space-y-2">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="update_media_item">
                                        <input type="hidden" name="kind" value="videos">
                                        <input type="hidden" name="id" value="<?= e($vid['id']) ?>">
                                        <input type="text" name="title_bn" value="<?= e($vid['title_bn']) ?>" class="w-full px-2.5 py-1.5 rounded-lg border border-gray-300 bg-white text-xs font-semibold">
                                        <input type="text" name="title_en" value="<?= e($vid['title_en']) ?>" class="w-full px-2.5 py-1.5 rounded-lg border border-gray-300 bg-white text-xs">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <input type="text" name="tag_bn" value="<?= e($vid['tag_bn'] ?? '') ?>" class="w-28 px-2 py-1 rounded-lg border border-gray-300 bg-white text-xs">
                                            <select name="visible" class="px-2 py-1 rounded-lg border border-gray-300 bg-white text-xs">
                                                <option value="1" <?= ($vid['visible'] ?? true) ? 'selected' : '' ?>><?= is_bn() ? 'প্রকাশিত' : 'Visible' ?></option>
                                                <option value="0" <?= !($vid['visible'] ?? true) ? 'selected' : '' ?>><?= is_bn() ? 'লুকানো' : 'Hidden' ?></option>
                                            </select>
                                            <button type="submit" class="px-3 py-1 rounded-lg bg-forest text-white text-xs font-semibold"><?= is_bn() ? 'সেভ' : 'Save' ?></button>
                                        </div>
                                    </form>
                                    <form method="POST" action="admin.php?tab=media" onsubmit="return confirm('Remove this video?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete_media_item">
                                        <input type="hidden" name="kind" value="videos">
                                        <input type="hidden" name="id" value="<?= e($vid['id']) ?>">
                                        <button type="submit" class="text-[11px] text-crimsonAlert hover:underline"><?= is_bn() ? 'মুছে ফেলুন' : 'Delete' ?></button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Photos List -->
                <div class="bg-white rounded-3xl p-6 border border-mint shadow-sm space-y-4">
                    <h3 class="font-heading font-bold text-lg text-charcoal"><?= is_bn() ? 'ক্লিনিক্যাল ছবি তালিকা' : 'Clinical Photos' ?> (<?= e(bn_digits(count($caseMedia['photos']))) ?>)</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <?php foreach ($caseMedia['photos'] as $ph): ?>
                            <div class="p-3.5 rounded-2xl border border-mint bg-mint-soft space-y-2.5">
                                <img src="<?= e(asset_url($ph['file'])) ?>" alt="" class="w-full h-36 object-cover rounded-xl bg-gray-100">
                                <form method="POST" action="admin.php?tab=media" class="space-y-2">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="update_media_item">
                                    <input type="hidden" name="kind" value="photos">
                                    <input type="hidden" name="id" value="<?= e($ph['id']) ?>">
                                    <input type="text" name="title_bn" value="<?= e($ph['title_bn']) ?>" class="w-full px-2.5 py-1.5 rounded-lg border border-gray-300 bg-white text-xs font-semibold">
                                    <input type="text" name="title_en" value="<?= e($ph['title_en']) ?>" class="w-full px-2.5 py-1.5 rounded-lg border border-gray-300 bg-white text-xs">
                                    <div class="flex items-center gap-1.5">
                                        <select name="cat" class="flex-1 px-2 py-1 rounded-lg border border-gray-300 bg-white text-xs">
                                            <?php foreach (['skin' => 'Skin', 'eczema' => 'Eczema', 'ulcer' => 'Ulcer', 'pediatric' => 'Pediatric'] as $ck => $cl): ?>
                                                <option value="<?= e($ck) ?>" <?= ($ph['cat'] ?? '') === $ck ? 'selected' : '' ?>><?= e($cl) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <select name="visible" class="px-2 py-1 rounded-lg border border-gray-300 bg-white text-xs">
                                            <option value="1" <?= ($ph['visible'] ?? true) ? 'selected' : '' ?>>Show</option>
                                            <option value="0" <?= !($ph['visible'] ?? true) ? 'selected' : '' ?>>Hide</option>
                                        </select>
                                        <button type="submit" class="px-3 py-1 rounded-lg bg-forest text-white text-xs font-semibold">Save</button>
                                    </div>
                                </form>
                                <form method="POST" action="admin.php?tab=media" onsubmit="return confirm('Delete this photo?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="delete_media_item">
                                    <input type="hidden" name="kind" value="photos">
                                    <input type="hidden" name="id" value="<?= e($ph['id']) ?>">
                                    <button type="submit" class="text-[11px] text-crimsonAlert hover:underline"><?= is_bn() ? 'মুছে ফেলুন' : 'Delete' ?></button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            <!-- ==================== TAB 5: MESSAGES, REVIEWS & PASSWORD ==================== -->
            <?php elseif ($activeTab === 'inbox'): ?>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white rounded-3xl p-6 border border-mint shadow-sm space-y-4">
                        <h2 class="font-heading font-bold text-lg text-charcoal">
                            <i class="fa-regular fa-envelope text-forest mr-2"></i><?= is_bn() ? 'রোগীদের বার্তা' : 'Patient Messages' ?>
                        </h2>
                        <?php if (empty($messages)): ?>
                            <p class="text-sm text-gray-500"><?= is_bn() ? 'কোনো বার্তা নেই।' : 'No messages yet.' ?></p>
                        <?php else: foreach ($messages as $m): ?>
                            <div class="p-4 rounded-2xl border <?= ($m['read'] ?? false) ? 'border-gray-100 bg-gray-50/50' : 'border-forest/30 bg-mint-soft' ?>">
                                <div class="flex items-center justify-between gap-2">
                                    <strong class="text-sm"><?= e($m['name']) ?> (<?= e($m['phone']) ?>)</strong>
                                    <?php if (!($m['read'] ?? false)): ?>
                                        <form method="POST" action="admin.php?tab=inbox">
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
                        <?php endforeach; endif; ?>
                    </div>

                    <div class="bg-white rounded-3xl p-6 border border-mint shadow-sm space-y-4">
                        <h2 class="font-heading font-bold text-lg text-charcoal">
                            <i class="fa-regular fa-star text-amberGold mr-2"></i><?= is_bn() ? 'মতামত অনুমোদন (Reviews)' : 'Patient Reviews Moderation' ?>
                        </h2>
                        <div class="space-y-3">
                            <?php foreach ($reviews as $rev): ?>
                                <div class="p-4 rounded-2xl border border-gray-100 bg-gray-50/60 flex items-start justify-between gap-3">
                                    <div>
                                        <strong class="text-sm block"><?= e($rev['name_bn'] ?? '') ?></strong>
                                        <p class="text-xs text-gray-600 mt-1"><?= e($rev['text_bn'] ?? '') ?></p>
                                    </div>
                                    <form method="POST" action="admin.php?tab=inbox">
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

                <!-- Change Password -->
                <div class="max-w-lg bg-white rounded-3xl p-6 border border-mint shadow-sm space-y-4">
                    <h2 class="font-heading font-bold text-lg text-charcoal">
                        <i class="fa-solid fa-key text-forest mr-2"></i><?= is_bn() ? 'ড্যাশবোর্ড পাসওয়ার্ড পরিবর্তন' : 'Change Dashboard Password' ?>
                    </h2>
                    <form method="POST" action="admin.php?tab=inbox" class="space-y-3">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="change_password">
                        <input type="password" name="new_password" required minlength="6" placeholder="<?= is_bn() ? 'নতুন পাসওয়ার্ড (কমপক্ষে ৬ অক্ষর)' : 'New Password (min 6 chars)' ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                        <input type="password" name="confirm_password" required minlength="6" placeholder="<?= is_bn() ? 'পুনরায় নতুন পাসওয়ার্ড' : 'Confirm Password' ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-sm">
                        <button type="submit" class="bg-forest hover:bg-forest-dark text-white font-heading font-bold text-sm px-6 py-2.5 rounded-xl">
                            <?= is_bn() ? 'পাসওয়ার্ড আপডেট করুন' : 'Update Password' ?>
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
