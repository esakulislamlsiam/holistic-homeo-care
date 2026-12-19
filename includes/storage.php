<?php
declare(strict_types=1);

/**
 * Lightweight Thread-Safe JSON Storage Layer (Zero External DB Setup Required)
 */

function ensure_storage_dir(): void
{
    if (!is_dir(STORAGE_DIR)) {
        mkdir(STORAGE_DIR, 0755, true);
    }
    $htaccess = STORAGE_DIR . DIRECTORY_SEPARATOR . '.htaccess';
    if (!file_exists($htaccess)) {
        file_put_contents($htaccess, "Require all denied\nDeny from all\n");
    }
}

function read_json_store(string $filename, array $default = []): array
{
    ensure_storage_dir();
    $path = STORAGE_DIR . DIRECTORY_SEPARATOR . $filename;
    if (!file_exists($path)) {
        write_json_store($filename, $default);
        return $default;
    }
    $fp = fopen($path, 'rb');
    if (!$fp) {
        return $default;
    }
    flock($fp, LOCK_SH);
    $content = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    if ($content === false || trim($content) === '') {
        return $default;
    }
    $decoded = json_decode($content, true);
    return is_array($decoded) ? $decoded : $default;
}

function write_json_store(string $filename, array $data): bool
{
    ensure_storage_dir();
    $path = STORAGE_DIR . DIRECTORY_SEPARATOR . $filename;
    $fp = fopen($path, 'c+b');
    if (!$fp) {
        return false;
    }
    flock($fp, LOCK_EX);
    ftruncate($fp, 0);
    rewind($fp);
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    $written = fwrite($fp, $json !== false ? $json : '[]');
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $written !== false;
}

function get_appointments(): array
{
    return read_json_store('appointments.json', []);
}

function count_booked_slots(string $date): array
{
    $appointments = get_appointments();
    $counts = [];
    foreach ($appointments as $appt) {
        if (($appt['date'] ?? '') === $date && ($appt['status'] ?? 'pending') !== 'cancelled') {
            $slot = $appt['time_slot'] ?? '';
            if ($slot !== '') {
                $counts[$slot] = ($counts[$slot] ?? 0) + 1;
            }
        }
    }
    return $counts;
}

function create_appointment(array $input): array
{
    $appointments = get_appointments();
    $date = $input['date'] ?? date('Y-m-d');
    $dateCompact = str_replace('-', '', $date);

    $sameDayCount = 0;
    foreach ($appointments as $item) {
        if (($item['date'] ?? '') === $date) {
            $sameDayCount++;
        }
    }
    $tokenNumber = $sameDayCount + 1;
    $serialCode = sprintf('HHC-%s-%02d', substr($dateCompact, 2), $tokenNumber);

    $record = [
        'id'           => bin2hex(random_bytes(6)),
        'serial_code'  => $serialCode,
        'token_number' => $tokenNumber,
        'name'         => trim((string) ($input['name'] ?? '')),
        'phone'        => normalize_bd_phone((string) ($input['phone'] ?? '')),
        'age'          => trim((string) ($input['age'] ?? '')),
        'gender'       => trim((string) ($input['gender'] ?? 'male')),
        'visit_type'   => trim((string) ($input['visit_type'] ?? 'new')), // new | followup | online
        'fee'          => format_fee((string) ($input['visit_type'] ?? 'new')),
        'service'      => trim((string) ($input['service'] ?? '')),
        'date'         => $date,
        'time_slot'    => trim((string) ($input['time_slot'] ?? '16:00-17:30')),
        'problem'      => trim((string) ($input['problem'] ?? '')),
        'status'       => 'pending',
        'created_at'   => date('Y-m-d H:i:s'),
    ];

    array_unshift($appointments, $record);
    write_json_store('appointments.json', $appointments);
    return $record;
}

function find_appointments_by_query(string $query): array
{
    $q = trim($query);
    if ($q === '') {
        return [];
    }
    $qUpper = strtoupper($q);
    $qPhone = normalize_bd_phone($q);
    $results = [];

    foreach (get_appointments() as $appt) {
        if (strtoupper($appt['serial_code'] ?? '') === $qUpper) {
            $results[] = $appt;
            continue;
        }
        if ($qPhone !== '' && strlen($qPhone) >= 6 && str_contains((string) ($appt['phone'] ?? ''), $qPhone)) {
            $results[] = $appt;
        }
    }
    return $results;
}

function update_appointment_status(string $id, string $status): bool
{
    if (!in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
        return false;
    }
    $appointments = get_appointments();
    $updated = false;
    foreach ($appointments as &$appt) {
        if (($appt['id'] ?? '') === $id) {
            $appt['status'] = $status;
            $appt['updated_at'] = date('Y-m-d H:i:s');
            $updated = true;
            break;
        }
    }
    unset($appt);
    if ($updated) {
        write_json_store('appointments.json', $appointments);
    }
    return $updated;
}

function get_messages(): array
{
    return read_json_store('messages.json', []);
}

function create_message(array $input): array
{
    $messages = get_messages();
    $record = [
        'id'         => bin2hex(random_bytes(6)),
        'name'       => trim((string) ($input['name'] ?? '')),
        'phone'      => normalize_bd_phone((string) ($input['phone'] ?? '')),
        'subject'    => trim((string) ($input['subject'] ?? '')),
        'message'    => trim((string) ($input['message'] ?? '')),
        'read'       => false,
        'created_at' => date('Y-m-d H:i:s'),
    ];
    array_unshift($messages, $record);
    write_json_store('messages.json', $messages);
    return $record;
}

function mark_message_read(string $id): bool
{
    $messages = get_messages();
    foreach ($messages as &$m) {
        if (($m['id'] ?? '') === $id) {
            $m['read'] = true;
            write_json_store('messages.json', $messages);
            return true;
        }
    }
    return false;
}

function get_reviews(bool $onlyApproved = true): array
{
    $defaultReviews = [
        [
            'id'         => 'rev_1',
            'name_bn'    => 'মোঃ রফিকুল ইসলাম',
            'name_en'    => 'Md. Rafiqul Islam',
            'location_bn'=> 'পাবনা সদর',
            'location_en'=> 'Pabna Sadar',
            'condition_bn'=> 'অ্যালার্জি ও শ্বাসকষ্ট',
            'condition_en'=> 'Allergy & Breathing',
            'rating'     => 5,
            'text_bn'    => 'দীর্ঘদিন অ্যালার্জির সমস্যায় ভুগছিলাম। ডাঃ শামীম খানের ক্লাসিক্যাল হোমিওপ্যাথিক চিকিৎসায় এখন সম্পূর্ণ সুস্থ আছি।',
            'text_en'    => 'I suffered from chronic allergies for years. With Dr. Shamim Khan\'s classical homeopathic treatment, I am completely cured.',
            'approved'   => true,
            'created_at' => '2026-11-10',
        ],
        [
            'id'         => 'rev_2',
            'name_bn'    => 'মোছাঃ নাসরিন আক্তার',
            'name_en'    => 'Nasrin Akter',
            'location_bn'=> 'ঈশ্বরদী',
            'location_en' => 'Ishwardi',
            'condition_bn'=> 'শিশু রোগ ও টনসিল',
            'condition_en'=> 'Pediatric & Tonsils',
            'rating'     => 5,
            'text_bn'    => 'আমার বাচ্চার ঘন ঘন সর্দি-কাশি ও টনসিলের সমস্যা হতো। এখানকার নিরাপদ ও মিষ্টি ওষুধে সে এখন অনেক সুস্থ ও চনমনে আছে।',
            'text_en'    => 'My child used to catch colds and tonsillitis frequently. These gentle remedies boosted his immunity remarkably.',
            'approved'   => true,
            'created_at' => '2026-11-24',
        ],
        [
            'id'         => 'rev_3',
            'name_bn'    => 'মোঃ তানভীর আহমেদ',
            'name_en'    => 'Md. Tanvir Ahmed',
            'location_bn'=> 'গয়েশপুর বাজার',
            'location_en'=> 'Gayeshpur Bazar',
            'condition_bn'=> 'মাইগ্রেন ও গ্যাস্ট্রিক',
            'condition_en'=> 'Migraine & Gastric',
            'rating'     => 5,
            'text_bn'    => 'ডাক্তার সাহেব খুব আন্তরিক ও ধৈর্য নিয়ে রোগীর সব কথা শোনেন। সম্পূর্ণ গোপনীয়তা রক্ষা করে সঠিক পরামর্শ ও চিকিৎসা দেন।',
            'text_en'    => 'Very empathetic doctor who listens patiently to every detail and maintains complete confidentiality.',
            'approved'   => true,
            'created_at' => '2026-12-05',
        ],
    ];

    $all = read_json_store('reviews.json', $defaultReviews);
    if (!$onlyApproved) {
        return $all;
    }
    return array_values(array_filter($all, fn($r) => (bool) ($r['approved'] ?? false)));
}

function create_review(array $input): array
{
    $reviews = get_reviews(false);
    $name = trim((string) ($input['name'] ?? ''));
    $location = trim((string) ($input['location'] ?? ''));
    $condition = trim((string) ($input['condition'] ?? ''));
    $text = trim((string) ($input['text'] ?? ''));
    $rating = max(1, min(5, (int) ($input['rating'] ?? 5)));

    $record = [
        'id'           => 'rev_' . bin2hex(random_bytes(4)),
        'name_bn'      => $name,
        'name_en'      => $name,
        'location_bn'  => $location !== '' ? $location : 'পাবনা',
        'location_en'  => $location !== '' ? $location : 'Pabna',
        'condition_bn' => $condition !== '' ? $condition : 'সাধারণ চিকিৎসা',
        'condition_en' => $condition !== '' ? $condition : 'General Care',
        'rating'       => $rating,
        'text_bn'      => $text,
        'text_en'      => $text,
        'approved'     => false, // Moderated in Admin panel
        'created_at'   => date('Y-m-d'),
    ];
    array_unshift($reviews, $record);
    write_json_store('reviews.json', $reviews);
    return $record;
}

function toggle_review_approval(string $id, bool $approved): bool
{
    $reviews = get_reviews(false);
    foreach ($reviews as &$r) {
        if (($r['id'] ?? '') === $id) {
            $r['approved'] = $approved;
            write_json_store('reviews.json', $reviews);
            return true;
        }
    }
    return false;
}

function delete_appointment(string $id): bool
{
    $appointments = get_appointments();
    $filtered = array_values(array_filter($appointments, fn($a) => ($a['id'] ?? '') !== $id));
    if (count($filtered) === count($appointments)) {
        return false;
    }
    return write_json_store('appointments.json', $filtered);
}

function update_appointment_note(string $id, string $note): bool
{
    $appointments = get_appointments();
    foreach ($appointments as &$appt) {
        if (($appt['id'] ?? '') === $id) {
            $appt['doctor_note'] = trim($note);
            $appt['updated_at'] = date('Y-m-d H:i:s');
            return write_json_store('appointments.json', $appointments);
        }
    }
    return false;
}

function get_site_overrides(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $data = read_json_store('site_overrides.json', ['config' => [], 'i18n' => ['bn' => [], 'en' => []]]);
    $cache = is_array($data) ? $data : ['config' => [], 'i18n' => ['bn' => [], 'en' => []]];
    return $cache;
}

function save_site_overrides(array $data): bool
{
    return write_json_store('site_overrides.json', $data);
}

function get_services_store(array $defaults): array
{
    return read_json_store('services.json', $defaults);
}

function save_services_store(array $services): bool
{
    return write_json_store('services.json', $services);
}

function get_media_store(array $defaults): array
{
    return read_json_store('media.json', $defaults);
}

function save_media_store(array $media): bool
{
    return write_json_store('media.json', $media);
}
