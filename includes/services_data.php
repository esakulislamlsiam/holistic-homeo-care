<?php
declare(strict_types=1);

/**
 * Structured Clinical Services, Symptom Conditions, Time Slots & FAQs
 */

function get_services_catalog(): array
{
    return [
        [
            'id'           => 'chronic',
            'icon'         => 'fa-solid fa-notes-medical',
            'color_bg'     => 'bg-emerald-50 text-forest',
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
            'color_bg'     => 'bg-rose-50 text-rose-700',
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
            'color_bg'     => 'bg-sky-50 text-sky-700',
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
            'color_bg'     => 'bg-amber-50 text-amber-800',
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

function get_time_slots(): array
{
    return [
        '16:00-17:30' => [
            'bn'       => 'বিকাল ৪:০০ – ৫:৩০',
            'en'       => '4:00 PM – 5:30 PM',
            'capacity' => 8,
            'mode'     => 'both',
        ],
        '17:30-19:00' => [
            'bn'       => 'বিকাল ৫:৩০ – সন্ধ্যা ৭:০০',
            'en'       => '5:30 PM – 7:00 PM',
            'capacity' => 8,
            'mode'     => 'both',
        ],
        '19:00-21:00' => [
            'bn'       => 'সন্ধ্যা ৭:০০ – রাত ৯:০০',
            'en'       => '7:00 PM – 9:00 PM',
            'capacity' => 10,
            'mode'     => 'both',
        ],
        '10:00-12:00' => [
            'bn'       => 'সকাল ১০:০০ – দুপুর ১২:০০ (শুধু অনলাইন)',
            'en'       => '10:00 AM – 12:00 PM (Online Only)',
            'capacity' => 6,
            'mode'     => 'online',
        ],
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
