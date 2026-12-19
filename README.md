# হলিস্টিক হোমিও কেয়ার (Holistic Homeo Care)

Official Raw PHP web application for **ডাঃ মোঃ শামীম খান (Dr. Md. Shamim Khan)** — Lecturer, Shamsur Rahman Sharif Homeopathic Medical College & Hospital, Ishwardi (Govt. Reg. No: 26915).

## Features (Raw PHP 8.2 — Zero Dependencies)
- **Bilingual (বাংলা / English)** server-side rendering (`config/i18n.php`) with session & cookie persistence.
- **Live Chamber Open/Closed Indicator** computed in `Asia/Dhaka` timezone (`Sat–Thu 4:00 PM – 9:00 PM`).
- **Smart Appointment Booking (`appointment.php`)**:
  - Automatic fee calculation (New Patient 500 BDT, Follow-up 300 BDT, Online Video 500 BDT).
  - Automatic Friday check (suggests Online Consultation when Chamber is closed).
  - Live per-slot availability counter & CSRF-protected PHP form submission.
  - Instant printable **Digital Serial Token Receipt** (`HHC-YYMMDD-XX`) + one-click **WhatsApp** confirmation.
- **Live Serial Status Tracker (`track.php`)**: Check appointment status by Serial Code or Mobile Number.
- **Interactive Symptom & Treatment Directory (`services.php`)**: Live search & category filtering.
- **Contact & Patient Reviews (`contact.php`, `index.php`)**: Thread-safe JSON flat-file persistence (`storage/*.json`).
- **Doctor CMS & Chamber Dashboard (`admin.php`)**:
  - **Appointments**: Search, filter by status/date, walk-in serial creation, Confirm/Complete/Cancel/Delete, doctor notes, WhatsApp notify, CSV export.
  - **Texts, Hours & Fees**: Edit bilingual site texts, motto, chamber visiting hours, consultation fees, phone numbers, email, and address live.
  - **Photo & Services**: Upload/replace doctor portrait photo and edit all treatment services.
  - **Media Gallery (`gallery.php`)**: Upload new clinical photos/videos, edit captions/categories, show/hide or delete items.
  - **Inbox & Security**: Read patient messages, moderate reviews, and change dashboard password (Default password in `config/config.php`: `shamim@26915`).

## Run Locally with PHP
```bash
php -S localhost:8000
```
Open `http://localhost:8000` in your browser.
- **Doctor Admin Panel**: `http://localhost:8000/admin.php` (Default password in `config/config.php`: `shamim@26915` — change before production deployment).

## Hosting Note (PHP vs GitHub Pages)
- The `main` branch contains the full **Raw PHP** backend application for any PHP 8.x hosting (cPanel, Hostinger, VPS, or Docker).
- GitHub Pages serves static files only, so `.github/workflows/pages.yml` automatically renders a static preview (`scripts/export_static.php`) to GitHub Pages on every push to `main`.
