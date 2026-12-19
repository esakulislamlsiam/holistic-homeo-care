<?php
declare(strict_types=1);

/**
 * Structured Clinical Services, Symptom Conditions, Time Slots & FAQs
 */

function get_default_services_catalog(): array
{
    return [
        [
            'id'           => 'chronic',
            'icon'         => 'fa-solid fa-notes-medical',
            'color_bg'     => 'bg-mint text-forest',
            'title_bn'     => 'জটিল ও কঠিন রোগের চিকিৎসা',
            'title_en'     => 'Chronic & Complex Diseases',
            'short_bn'     => 'অ্যালার্জি, চর্মরোগ, বাত-ব্যথা, মাইগ্রেন, হাঁপানি ও গ্যাস্ট্রিক সমস্যার মূল থেকে স্থায়ী সমাধান।',
            'short_en'     => 'Root-cause relief for allergies, skin conditions, arthritis, migraine, asthma & gastric issues.',
            'desc_bn'      => 'দীর্ঘমেয়াদি অ্যালার্জি, সোরিয়াসিস, একজিমা, বাত-ব্যথা, মাইগ্রেন, হাঁপানি (অ্যাজমা), পাইলস, কিডনি পাথর ও গ্যাস্ট্রিক সমস্যাসহ সকল পুরাতন ও জটিল রোগের ক্লাসিক্যাল হোমিওপ্যাথিক চিকিৎসা।',
            'desc_en'      => 'Classical constitutional homeopathy for long-standing allergies, eczema, psoriasis, arthritis, migraines, asthma, piles, kidney stones, and chronic gastritis.',
            'conditions_bn'=> ['অ্যালার্জি ও হাঁপানি', 'একজিমা ও চর্মরোগ', 'বাত-ব্যথা ও মাইগ্রেন', 'গ্যাস্ট্রিক ও পাইলস', 'সাইনোসাইটিস', 'কিডনি পাথর'],
            'conditions_en'=> ['Allergy & Asthma', 'Eczema & Skin', 'Arthritis & Migraine', 'Gastric & Piles', 'Sinusitis', 'Kidney Stones'],
        ],
        [
            'id'           => 'gynecology',
            'icon'         => 'fa-solid fa-person-pregnant',
            'color_bg'     => 'bg-roseRing-soft text-roseRing',
            'title_bn'     => 'স্ত্রী রোগ ও মাতৃত্বকালীন যত্ন',
            'title_en'     => 'Gynecology & Maternal Care',
            'short_bn'     => 'হরমোনাল সমস্যা, অনিয়মিত মাসিক, পিসিওএস ও নারীদের গোপন রোগের নিরাপদ চিকিৎসা।',
            'short_en'     => 'Safe, hormone-friendly care for irregular periods, PCOS, cysts & maternal health.',
            'desc_bn'      => 'হরমোনাল ভারসাম্যহীনতা, অনিয়মিত বা ব্যথাযুক্ত মাসিক, পিসিওএস (PCOS), জরায়ুর টিউমার/সিস্ট, শ্বেতস্রাব এবং গর্ভাবস্থার পূর্ব ও পরবর্তী নিরাপদ ও পার্শ্বপ্রতিক্রিয়ামুক্ত চিকিৎসা।',
            'desc_en'      => 'Hormone-balancing homeopathic remedies for irregular or painful periods, PCOS, ovarian cysts, fibroids, leucorrhea, and safe maternal support.',
            'conditions_bn'=> ['অনিয়মিত মাসিক', 'হরমোনাল সমস্যা ও PCOS', 'জরায়ু টিউমার ও সিস্ট', 'শ্বেতস্রাব', 'মাতৃত্বকালীন যত্ন'],
            'conditions_en'=> ['Irregular Periods', 'PCOS & Hormonal', 'Fibroids & Cysts', 'Leucorrhea', 'Maternal Care'],
        ],
        [
            'id'           => 'pediatrics',
            'icon'         => 'fa-solid fa-child-reaching',
            'color_bg'     => 'bg-brandBlue-soft text-brandBlue',
            'title_bn'     => 'শিশু রোগ ও শারীরিক বিকাশ',
            'title_en'     => 'Pediatrics & Child Immunity',
            'short_bn'     => 'সর্দি-কাশি, টনসিল, ক্ষুধামন্দা ও শিশুদের প্রাকৃতিক রোগ প্রতিরোধ ক্ষমতা বৃদ্ধি।',
            'short_en'     => 'Gentle sweet remedies for frequent colds, tonsils, appetite loss & child immunity.',
            'desc_bn'      => 'শিশুদের ঘন ঘন সর্দি-কাশি, টনসিল বড় হওয়া, এডেনয়েড, নিউমোনিয়া প্রবণতা, ক্ষুধামন্দা, পেটের পীড়া, বিছানায় প্রস্রাব এবং স্বাভাবিক শারীরিক ও মেধা বিকাশের নিরাপদ মিষ্টি হোমিও ওষুধ।',
            'desc_en'      => 'Safe, child-friendly sweet remedies for recurrent colds, tonsillitis, adenoids, poor appetite, digestive trouble, bedwetting, and healthy immunity.',
            'conditions_bn'=> ['ঘন ঘন সর্দি-কাশি', 'টনসিল ও এডেনয়েড', 'ক্ষুধামন্দা ও হজম', 'রোগ প্রতিরোধ ক্ষমতা', 'বিছানায় প্রস্রাব'],
            'conditions_en'=> ['Frequent Colds', 'Tonsils & Adenoids', 'Low Appetite', 'Child Immunity', 'Bedwetting'],
        ],
        [
            'id'           => 'sexual',
            'icon'         => 'fa-solid fa-user-shield',
            'color_bg'     => 'bg-terracotta-soft text-terracotta',
            'title_bn'     => 'যৌন স্বাস্থ্য ও বন্ধ্যাত্ব চিকিৎসা',
            'title_en'     => 'Sexual Health & Infertility',
            'short_bn'     => 'সম্পূর্ণ গোপনীয়তা রক্ষা করে স্থায়ী, প্রাকৃতিক ও পার্শ্বপ্রতিক্রিয়ামুক্ত সমাধান।',
            'short_en'     => '100% confidential, natural & root-cause homeopathic care for sexual health & fertility.',
            'desc_bn'      => 'শতভাগ গোপনীয়তা রক্ষা করে শারীরিক ও স্নায়বিক দুর্বলতা, পুরুষ ও নারীদের বন্ধ্যাত্ব, হরমোন ঘাটতি এবং সকল প্রকার যৌন সমস্যার বিজ্ঞানসম্মত, প্রাকৃতিক ও স্থায়ী হোমিওপ্যাথিক সমাধান।',
            'desc_en'      => 'Strictly confidential, natural constitutional care for vitality, male and female infertility, hormonal vitality, and sexual wellness without side effects.',
            'conditions_bn'=> ['পুরুষ ও নারী বন্ধ্যাত্ব', 'শারীরিক দুর্বলতা', 'হরমোনাল ঘাটতি', 'পূর্ণ গোপনীয়তা'],
            'conditions_en'=> ['Male & Female Fertility', 'Vitality & Stamina', 'Hormonal Balance', 'Strict Privacy'],
        ],
    ];
}

function get_services_catalog(): array
{
    $defaults = get_default_services_catalog();
    if (function_exists('get_services_store')) {
        return get_services_store($defaults);
    }
    return $defaults;
}

function get_time_slots(): array
{
    return [
        '09:00-13:00' => [
            'bn'       => 'সকাল ৯:০০ – দুপুর ১:০০ (শনি, সোম, বুধ)',
            'en'       => '9:00 AM – 1:00 PM (Sat, Mon, Wed)',
            'capacity' => 10,
            'mode'     => 'both',
        ],
        '15:00-17:30' => [
            'bn'       => 'বিকাল ৩:০০ – ৫:৩০ (শনি – বৃহস্পতি)',
            'en'       => '3:00 PM – 5:30 PM (Sat – Thu)',
            'capacity' => 8,
            'mode'     => 'both',
        ],
        '17:30-20:00' => [
            'bn'       => 'বিকাল ৫:৩০ – রাত ৮:০০ (শনি – বৃহস্পতি)',
            'en'       => '5:30 PM – 8:00 PM (Sat – Thu)',
            'capacity' => 8,
            'mode'     => 'both',
        ],
        '10:00-12:00' => [
            'bn'       => 'অনলাইন ভিডিও পরামর্শ (শুক্র/সকাল)',
            'en'       => 'Online Video Consult (Fri / Morning)',
            'capacity' => 6,
            'mode'     => 'online',
        ],
    ];
}

function get_default_case_media(): array
{
    return [
        'videos' => [
            [
                'id'       => 'vid_1',
                'visible'  => true,
                'file'     => 'media/WhatsApp Video 2026-12-19 at 5.57.45 PM.mp4',
                'poster'   => 'assets/images/posters/v1.jpg',
                'title_bn' => 'কেস ভিডিও #১ — ত্বক ও মুখমণ্ডলের সমস্যা',
                'title_en' => 'Case Video #1 — Facial Skin Follow-up',
                'tag_bn'   => 'চর্মরোগ',
                'tag_en'   => 'Dermatology',
            ],
            [
                'id'       => 'vid_2',
                'visible'  => true,
                'file'     => 'media/WhatsApp Video 2026-12-19 at 5.58.35 PM.mp4',
                'poster'   => 'assets/images/posters/v2.jpg',
                'title_bn' => 'কেস ভিডিও #২ — হাতের দীর্ঘমেয়াদি একজিমা ও আরোগ্য',
                'title_en' => 'Case Video #2 — Chronic Hand Eczema Recovery',
                'tag_bn'   => 'একজিমা ও চর্ম',
                'tag_en'   => 'Eczema',
            ],
            [
                'id'       => 'vid_3',
                'visible'  => true,
                'file'     => 'media/WhatsApp Video 2026-12-19 at 6.03.24 PM.mp4',
                'poster'   => 'assets/images/posters/v3.jpg',
                'title_bn' => 'কেস ভিডিও #৩ — পায়ের পুরাতন ক্ষত ও চর্মরোগ',
                'title_en' => 'Case Video #3 — Chronic Leg Lesion Care',
                'tag_bn'   => 'ক্ষত ও চর্ম',
                'tag_en'   => 'Skin & Ulcer',
            ],
            [
                'id'       => 'vid_4',
                'visible'  => true,
                'file'     => 'media/WhatsApp Video 2026-12-19 at 6.03.25 PM (1).mp4',
                'poster'   => 'assets/images/posters/v4.jpg',
                'title_bn' => 'কেস ভিডিও #৪ — শিশুর ত্বক ও অ্যালার্জি চিকিৎসা',
                'title_en' => 'Case Video #4 — Infant Skin & Allergy Care',
                'tag_bn'   => 'শিশু রোগ',
                'tag_en'   => 'Pediatrics',
            ],
            [
                'id'       => 'vid_5',
                'visible'  => true,
                'file'     => 'media/WhatsApp Video 2026-12-19 at 6.03.25 PM.mp4',
                'poster'   => 'assets/images/posters/v5.jpg',
                'title_bn' => 'কেস ভিডিও #৫ — নবজাতক ও শিশুর যত্ন',
                'title_en' => 'Case Video #5 — Pediatric Consultation',
                'tag_bn'   => 'শিশু রোগ',
                'tag_en'   => 'Pediatrics',
            ],
            [
                'id'       => 'vid_6',
                'visible'  => true,
                'file'     => 'media/WhatsApp Video 2026-12-19 at 6.03.26 PM.mp4',
                'poster'   => 'assets/images/posters/v6.jpg',
                'title_bn' => 'কেস ভিডিও #৬ — রোগীর সরাসরি অভিজ্ঞতা',
                'title_en' => 'Case Video #6 — Patient Experience',
                'tag_bn'   => 'রোগীর মতামত',
                'tag_en'   => 'Testimonial',
            ],
            [
                'id'       => 'vid_7',
                'visible'  => true,
                'file'     => 'media/WhatsApp Video 2026-12-19 at 6.19.30 PM.mp4',
                'poster'   => 'assets/images/posters/v7.jpg',
                'title_bn' => 'কেস ভিডিও #৭ — রোগীর সরাসরি অভিজ্ঞতা',
                'title_en' => 'Case Video #7 — Patient Experience',
                'tag_bn'   => 'রোগীর মতামত',
                'tag_en'   => 'Testimonial',
            ],
        ],
        'photos' => [
            ['id' => 'ph_1', 'visible' => true, 'file' => 'media/WhatsApp Image 2026-12-19 at 5.57.35 PM.jpeg', 'cat' => 'skin', 'title_bn' => 'মুখের ত্বক ও চর্মরোগ (পূর্ববর্তী অবস্থা)', 'title_en' => 'Facial Skin Case (Initial)'],
            ['id' => 'ph_2', 'visible' => true, 'file' => 'media/WhatsApp Image 2026-12-19 at 5.57.45 PM.jpeg', 'cat' => 'skin', 'title_bn' => 'মুখের ত্বক ও চর্মরোগ (উন্নতি ও ফলো-আপ)', 'title_en' => 'Facial Skin Case (Progress)'],
            ['id' => 'ph_3', 'visible' => true, 'file' => 'media/WhatsApp Image 2026-12-19 at 5.58.35 PM.jpeg', 'cat' => 'eczema', 'title_bn' => 'হাতের তালুতে পুরাতন একজিমা (শুরুর অবস্থা)', 'title_en' => 'Chronic Palmar Eczema (Before)'],
            ['id' => 'ph_4', 'visible' => true, 'file' => 'media/WhatsApp Image 2026-12-19 at 5.57.46 PM.jpeg', 'cat' => 'eczema', 'title_bn' => 'হাতের তালুতে একজিমা (চিকিৎসা-পরবর্তী উন্নতি)', 'title_en' => 'Chronic Palmar Eczema (After Care)'],
            ['id' => 'ph_5', 'visible' => true, 'file' => 'media/WhatsApp Image 2026-12-19 at 5.58.37 PM.jpeg', 'cat' => 'ulcer', 'title_bn' => 'গোড়ালির দীর্ঘমেয়াদি ক্ষত / আলসার (পূর্ববর্তী)', 'title_en' => 'Ankle Non-Healing Ulcer (Before)'],
            ['id' => 'ph_6', 'visible' => true, 'file' => 'media/WhatsApp Image 2026-12-19 at 5.58.36 PM (1).jpeg', 'cat' => 'ulcer', 'title_bn' => 'গোড়ালির ক্ষত শুকিয়ে আসা (চিকিৎসা-পরবর্তী)', 'title_en' => 'Ankle Ulcer Healing Progress'],
            ['id' => 'ph_7', 'visible' => true, 'file' => 'media/WhatsApp Image 2026-12-19 at 5.58.36 PM.jpeg', 'cat' => 'skin', 'title_bn' => 'পায়ে দীর্ঘমেয়াদি চর্মরোগ / দাদ', 'title_en' => 'Chronic Leg Skin Disorder'],
            ['id' => 'ph_8', 'visible' => true, 'file' => 'media/WhatsApp Image 2026-12-19 at 6.03.24 PM.jpeg', 'cat' => 'ulcer', 'title_bn' => 'পায়ের চর্মরোগ ও ক্ষত চিকিৎসা', 'title_en' => 'Lower Limb Skin & Ulcer Case'],
            ['id' => 'ph_9', 'visible' => true, 'file' => 'media/WhatsApp Image 2026-12-19 at 6.04.04 PM.jpeg', 'cat' => 'pediatric', 'title_bn' => 'শিশুর শরীরে ত্বকের র‍্যাশ ও অ্যালার্জি', 'title_en' => 'Infant Skin Rash & Allergy'],
            ['id' => 'ph_10', 'visible' => true, 'file' => 'media/WhatsApp Image 2026-12-19 at 6.18.45 PM.jpeg', 'cat' => 'eczema', 'title_bn' => 'আঙুলের চর্মরোগ ও ডার্মাটাইটিস', 'title_en' => 'Finger Dermatitis Case'],
            ['id' => 'ph_11', 'visible' => true, 'file' => 'media/WhatsApp Image 2026-12-19 at 6.18.46 PM.jpeg', 'cat' => 'ulcer', 'title_bn' => 'পায়ের আঙুলের ক্ষত ও ইনফেকশন', 'title_en' => 'Toe Ulcer & Infection Case'],
            ['id' => 'ph_12', 'visible' => true, 'file' => 'media/WhatsApp Image 2026-12-19 at 6.18.47 PM.jpeg', 'cat' => 'ulcer', 'title_bn' => 'পায়ের নখ ও ত্বকের ফাঙ্গাল সমস্যা', 'title_en' => 'Nail & Foot Fungal Care'],
            ['id' => 'ph_13', 'visible' => true, 'file' => 'media/WhatsApp Image 2026-12-19 at 6.19.31 PM.jpeg', 'cat' => 'ulcer', 'title_bn' => 'পায়ের তলায় কড়া (কর্ন) চিকিৎসা', 'title_en' => 'Plantar Corn Treatment'],
            ['id' => 'ph_14', 'visible' => true, 'file' => 'media/WhatsApp Image 2026-12-19 at 6.19.32 PM (1).jpeg', 'cat' => 'skin', 'title_bn' => 'হাতের ত্বকের ক্ষত ও দাগ চিকিৎসা', 'title_en' => 'Arm Skin Lesion Case'],
            ['id' => 'ph_15', 'visible' => true, 'file' => 'media/WhatsApp Image 2026-12-19 at 6.19.32 PM.jpeg', 'cat' => 'skin', 'title_bn' => 'পায়ে ত্বকের একজিমা ও প্রদাহ', 'title_en' => 'Leg Eczema & Inflammation'],
        ],
    ];
}

function get_case_media(bool $onlyVisible = true): array
{
    $defaults = get_default_case_media();
    $all = function_exists('get_media_store') ? get_media_store($defaults) : $defaults;
    if (!$onlyVisible) {
        return $all;
    }
    return [
        'videos' => array_values(array_filter($all['videos'] ?? [], fn($v) => ($v['visible'] ?? true) !== false)),
        'photos' => array_values(array_filter($all['photos'] ?? [], fn($p) => ($p['visible'] ?? true) !== false)),
    ];
}

function get_faqs(): array
{
    return [
        [
            'q_bn' => 'হোমিওপ্যাথিক চিকিৎসায় কি সুস্থ হতে বেশি সময় লাগে?',
            'q_en' => 'Does homeopathic treatment always take a long time to heal?',
            'a_bn' => 'নতুন বা তীব্র রোগে (যেমন সর্দি-জ্বর, টনসিল বা গ্যাস্ট্রিক) খুব দ্রুত কাজ করে। আর বছরের পর বছর ধরে জমে থাকা পুরাতন বা জটিল রোগের মূল নির্মূল করতে রোগের গভীরতা অনুযায়ী কিছুদিন নিয়মিত ওষুধ সেবন করতে হয়।',
            'a_en' => 'Acute issues (colds, fever, acute gastric pain) respond rapidly. Long-standing chronic conditions require steady constitutional care depending on the disease duration so the root cause is permanently resolved.',
        ],
        [
            'q_bn' => 'অনলাইন ভিডিও পরামর্শে ওষুধ কিভাবে পাবো?',
            'q_en' => 'How do I receive medicines after an Online Video Consultation?',
            'a_bn' => 'অনলাইন পরামর্শের পর ডাঃ মোঃ শামীম খান আপনার সম্পূর্ণ কেস হিস্ট্রি অনুযায়ী প্রেসক্রিপশন তৈরি করেন এবং প্রয়োজনীয় জার্মান/ভারতীয়/দেশীয় মানসম্মত ওষুধ কুরিয়ারের মাধ্যমে সারা বাংলাদেশে পৌঁছে দেওয়া হয় অথবা প্রেসক্রিপশন পাঠানো হয়।',
            'a_en' => 'After your video consultation, Dr. Md. Shamim Khan prepares your tailored prescription. Quality medicines can be couriered anywhere in Bangladesh or you can collect them locally with the digital prescription.',
        ],
        [
            'q_bn' => 'চেম্বারে আসার আগে কি অনলাইনে সিরিয়াল নেওয়া বাধ্যতামূলক?',
            'q_en' => 'Is online serial booking required before visiting the chamber?',
            'a_bn' => 'সরাসরি চেম্বারে এসেও সিরিয়াল নেওয়া যায়, তবে অনলাইনে আগে সিরিয়াল বুক করলে দীর্ঘক্ষণ অপেক্ষা করতে হয় না এবং আপনার ডিজিটাল টোকেন অনুযায়ী নির্ধারিত সময়ে ডাক্তার দেখাতে পারবেন।',
            'a_en' => 'Walk-ins are welcome, but booking your serial online secures a specific time slot, minimizes waiting time at the chamber, and provides a digital serial token.',
        ],
        [
            'q_bn' => 'যৌন ও স্ত্রী রোগের ক্ষেত্রে রোগীর তথ্যের গোপনীয়তা কতটুকু সুরক্ষিত?',
            'q_en' => 'How confidential is patient data for gynecology and sexual health?',
            'a_bn' => 'হলিস্টিক হোমিও কেয়ারে প্রতিটি রোগীর নাম, ফোন নম্বর ও রোগের ইতিহাস শতভাগ গোপন রাখা হয়। অনলাইন বা চেম্বার—উভয় ক্ষেত্রেই ব্যক্তিগত গোপনীয়তা সর্বোচ্চ গুরুত্বের সাথে রক্ষা করা হয়।',
            'a_en' => 'At Holistic Homeo Care, every patient\'s identity, phone number, and medical history are kept 100% confidential for both chamber visits and online consultations.',
        ],
    ];
}
