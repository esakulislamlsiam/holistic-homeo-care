/**
 * Holistic Homeo Care - Progressive UI/UX Interactions & Static Preview Support
 */
(function () {
    const body = document.body;
    const isStatic = body.dataset.staticMode === '1';
    const lang = body.dataset.lang || 'bn';
    const waNumber = body.dataset.waNumber || '8801723915377';

    // 1. Mobile Navigation Drawer
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            if (menuIcon) {
                menuIcon.classList.toggle('fa-bars');
                menuIcon.classList.toggle('fa-xmark');
            }
        });
    }

    // 2. Smart Booking Form Enhancements (Fee Calculator, Friday Check, Quick WhatsApp)
    const bookingForm = document.getElementById('hhc-booking-form');
    if (bookingForm) {
        const feeBadge = document.getElementById('live-fee-badge');
        const dateInput = document.getElementById('booking-date');
        const fridayNotice = document.getElementById('friday-notice');
        const visitRadios = bookingForm.querySelectorAll('input[name="visit_type"]');
        const quickWaBtn = document.getElementById('quick-wa-send-btn');

        function toBnDigits(str) {
            const map = { '0': '০', '1': '১', '2': '২', '3': '৩', '4': '৪', '5': '৫', '6': '৬', '7': '৭', '8': '৮', '9': '৯' };
            return String(str).replace(/[0-9]/g, (d) => map[d]);
        }

        function updateFeeDisplay() {
            const checked = bookingForm.querySelector('input[name="visit_type"]:checked');
            if (!checked || !feeBadge) return;
            const fee = checked.dataset.fee || '300';
            feeBadge.textContent = lang === 'bn' ? `${toBnDigits(fee)} টাকা` : `${fee} BDT`;
        }

        function checkFriday() {
            if (!dateInput || !fridayNotice) return;
            const val = dateInput.value;
            if (!val) return;
            const day = new Date(val + 'T12:00:00').getDay(); // 5 = Friday
            if (day === 5) {
                fridayNotice.classList.remove('hidden');
                const onlineRadio = bookingForm.querySelector('input[name="visit_type"][value="online"]');
                if (onlineRadio) {
                    onlineRadio.checked = true;
                    updateFeeDisplay();
                }
            } else {
                fridayNotice.classList.add('hidden');
            }
        }

        visitRadios.forEach((r) => r.addEventListener('change', updateFeeDisplay));
        if (dateInput) {
            dateInput.addEventListener('change', checkFriday);
            checkFriday();
        }
        updateFeeDisplay();

        function buildWhatsAppText(serialCode) {
            const name = bookingForm.querySelector('[name="name"]')?.value.trim() || '';
            const phone = bookingForm.querySelector('[name="phone"]')?.value.trim() || '';
            const age = bookingForm.querySelector('[name="age"]')?.value.trim() || '';
            const date = bookingForm.querySelector('[name="date"]')?.value || '';
            const slotEl = bookingForm.querySelector('[name="time_slot"]');
            const slotText = slotEl ? slotEl.options[slotEl.selectedIndex].text.split('(')[0].trim() : '';
            const visitRadio = bookingForm.querySelector('input[name="visit_type"]:checked');
            const visitType = visitRadio ? visitRadio.value : 'new';
            const service = bookingForm.querySelector('[name="service"]')?.value || '';
            const problem = bookingForm.querySelector('[name="problem"]')?.value.trim() || '';

            const visitLabels = {
                new: lang === 'bn' ? 'নতুন রোগী (চেম্বার)' : 'New Patient (Chamber)',
                followup: lang === 'bn' ? 'পুরাতন / ফলো-আপ' : 'Follow-up',
                online: lang === 'bn' ? 'অনলাইন ভিডিও পরামর্শ' : 'Online Video Consultation'
            };

            if (lang === 'bn') {
                return `আসসালামু আলাইকুম, আমি ডাঃ মোঃ শামীম খানের সিরিয়াল নিতে চাই।\n`
                    + (serialCode ? `সিরিয়াল কোড: ${serialCode}\n` : '')
                    + `রোগীর নাম: ${name}\nমোবাইল: ${phone}\nবয়স: ${age}\nধরন: ${visitLabels[visitType] || visitType}\n`
                    + (service ? `বিভাগ: ${service}\n` : '')
                    + `তারিখ: ${date}\nসময়: ${slotText}\nসমস্যার বিবরণ: ${problem}`;
            }
            return `Assalamu Alaikum, I would like to book an appointment with Dr. Md. Shamim Khan.\n`
                + (serialCode ? `Serial Code: ${serialCode}\n` : '')
                + `Patient Name: ${name}\nMobile: ${phone}\nAge: ${age}\nType: ${visitLabels[visitType] || visitType}\n`
                + (service ? `Department: ${service}\n` : '')
                + `Date: ${date}\nSlot: ${slotText}\nSymptoms: ${problem}`;
        }

        if (quickWaBtn) {
            quickWaBtn.addEventListener('click', () => {
                if (!bookingForm.reportValidity()) return;
                const msg = buildWhatsAppText('');
                window.open(`https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener,noreferrer');
            });
        }

        // Static GitHub Pages fallback (saves locally to localStorage & renders instant digital serial token)
        if (isStatic) {
            bookingForm.addEventListener('submit', (e) => {
                e.preventDefault();
                if (!bookingForm.reportValidity()) return;

                const name = bookingForm.querySelector('[name="name"]').value.trim();
                const phone = bookingForm.querySelector('[name="phone"]').value.trim();
                const age = bookingForm.querySelector('[name="age"]').value.trim();
                const date = bookingForm.querySelector('[name="date"]').value;
                const slotEl = bookingForm.querySelector('[name="time_slot"]');
                const slotText = slotEl.options[slotEl.selectedIndex].text.split('(')[0].trim();
                const visitRadio = bookingForm.querySelector('input[name="visit_type"]:checked');
                const fee = visitRadio ? visitRadio.dataset.fee : '300';
                const visitType = visitRadio ? visitRadio.value : 'new';
                const problem = bookingForm.querySelector('[name="problem"]').value.trim();

                const store = JSON.parse(localStorage.getItem('hhc_appointments') || '[]');
                const token = store.filter((x) => x.date === date).length + 1;
                const compact = date.replace(/-/g, '').slice(2);
                const serialCode = `HHC-${compact}-${String(token).padStart(2, '0')}`;

                const record = { serial_code: serialCode, token_number: token, name, phone, age, date, time_slot: slotText, visit_type: visitType, fee, problem, status: 'pending' };
                store.unshift(record);
                localStorage.setItem('hhc_appointments', JSON.stringify(store));

                const waMsg = buildWhatsAppText(serialCode);
                const waUrl = `https://wa.me/${waNumber}?text=${encodeURIComponent(waMsg)}`;

                const wrapper = bookingForm.closest('#hhc-booking-card') || bookingForm.closest('.bg-white');
                if (wrapper) {
                    wrapper.innerHTML = `
                        <div class="p-6 sm:p-10 text-center space-y-5">
                            <div class="w-16 h-16 rounded-full bg-emerald-100 text-forest mx-auto flex items-center justify-center text-3xl">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <h3 class="font-heading font-bold text-2xl text-forest">
                                ${lang === 'bn' ? 'আপনার সিরিয়াল টোকেন তৈরি হয়েছে!' : 'Your Serial Token is Ready!'}
                            </h3>
                            <div class="max-w-md mx-auto bg-mint-soft border-2 border-dashed border-forest/40 rounded-2xl p-5 text-left space-y-2 text-sm">
                                <div class="flex justify-between"><span class="text-gray-500">${lang === 'bn' ? 'সিরিয়াল কোড:' : 'Serial Code:'}</span><strong class="text-forest text-base">${serialCode}</strong></div>
                                <div class="flex justify-between"><span class="text-gray-500">${lang === 'bn' ? 'রোগীর নাম:' : 'Patient:'}</span><strong>${name}</strong></div>
                                <div class="flex justify-between"><span class="text-gray-500">${lang === 'bn' ? 'মোবাইল:' : 'Phone:'}</span><strong>${phone}</strong></div>
                                <div class="flex justify-between"><span class="text-gray-500">${lang === 'bn' ? 'তারিখ ও সময়:' : 'Date & Slot:'}</span><strong>${date} (${slotText})</strong></div>
                                <div class="flex justify-between"><span class="text-gray-500">${lang === 'bn' ? 'পরামর্শ ফি:' : 'Fee:'}</span><strong class="text-crimsonAlert">${fee} ${lang === 'bn' ? 'টাকা' : 'BDT'}</strong></div>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-3 justify-center pt-2">
                                <a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-[#25D366] text-white font-heading font-bold px-6 py-3 rounded-xl shadow">
                                    <i class="fa-brands fa-whatsapp text-xl"></i>
                                    <span>${lang === 'bn' ? 'WhatsApp-এ নিশ্চিত করুন' : 'Confirm on WhatsApp'}</span>
                                </a>
                                <button onclick="window.print()" class="inline-flex items-center justify-center gap-2 bg-white border border-forest text-forest font-heading font-semibold px-6 py-3 rounded-xl">
                                    <i class="fa-solid fa-print"></i>
                                    <span>${lang === 'bn' ? 'স্লিপ প্রিন্ট করুন' : 'Print Slip'}</span>
                                </button>
                            </div>
                        </div>`;
                }
            });
        }
    }

    // 3. Static Tracker Support (reads localStorage if running in static GitHub Pages mode)
    const trackForm = document.getElementById('hhc-track-form');
    if (trackForm && isStatic) {
        trackForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const q = (trackForm.querySelector('[name="q"]')?.value || '').trim().toUpperCase();
            const resultsBox = document.getElementById('static-track-results');
            if (!resultsBox || !q) return;
            const store = JSON.parse(localStorage.getItem('hhc_appointments') || '[]');
            const matches = store.filter((x) =>
                (x.serial_code || '').toUpperCase() === q || (x.phone || '').includes(q)
            );
            if (matches.length === 0) {
                resultsBox.innerHTML = `<div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl p-5 text-center text-sm">${
                    lang === 'bn' ? 'কোনো সিরিয়াল পাওয়া যায়নি। অনুগ্রহ করে সঠিক সিরিয়াল কোড বা মোবাইল নম্বর দিন।' : 'No matching serial found. Please verify your serial code or phone number.'
                }</div>`;
            } else {
                resultsBox.innerHTML = matches.map((m) => `
                    <div class="bg-white border border-mint rounded-2xl p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span class="text-xs font-bold bg-mint text-forest px-2.5 py-1 rounded-full">${m.serial_code}</span>
                            <h4 class="font-heading font-bold text-lg mt-2">${m.name} (${m.phone})</h4>
                            <p class="text-sm text-gray-600">${m.date} • ${m.time_slot}</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                            ${lang === 'bn' ? 'অপেক্ষমাণ (Pending)' : 'Pending Review'}
                        </span>
                    </div>`).join('');
            }
        });
    }

    // 4. Interactive Symptom / Service Search & Filter
    const searchInput = document.getElementById('symptom-search-input');
    const filterButtons = document.querySelectorAll('[data-filter-cat]');
    const serviceCards = document.querySelectorAll('[data-service-card]');

    if (serviceCards.length > 0) {
        let activeCat = 'all';

        function applyFilters() {
            const term = (searchInput ? searchInput.value : '').trim().toLowerCase();
            serviceCards.forEach((card) => {
                const cat = card.dataset.category || '';
                const text = (card.dataset.keywords || card.textContent || '').toLowerCase();
                const catOk = activeCat === 'all' || cat === activeCat;
                const termOk = term === '' || text.includes(term);
                card.classList.toggle('hidden', !(catOk && termOk));
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }

        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeCat = btn.dataset.filterCat || 'all';
                filterButtons.forEach((b) => {
                    b.classList.remove('bg-forest', 'text-white');
                    b.classList.add('bg-white', 'text-gray-700');
                });
                btn.classList.remove('bg-white', 'text-gray-700');
                btn.classList.add('bg-forest', 'text-white');
                applyFilters();
            });
        });

        // Quick symptom pill click
        document.querySelectorAll('[data-symptom-pill]').forEach((pill) => {
            pill.addEventListener('click', () => {
                if (searchInput) {
                    searchInput.value = pill.dataset.symptomPill || '';
                    applyFilters();
                }
            });
        });
    }

    // 5. FAQ Accordion
    document.querySelectorAll('[data-faq-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const panel = btn.nextElementSibling;
            const icon = btn.querySelector('.faq-icon');
            if (!panel) return;
            panel.classList.toggle('hidden');
            if (icon) {
                icon.classList.toggle('rotate-180');
            }
        });
    });

    // 6. URL ?service= Pre-fill helper in Static Mode
    const params = new URLSearchParams(window.location.search);
    const preSrv = params.get('service');
    const srvSelect = document.getElementById('booking-service');
    if (preSrv && srvSelect) {
        for (const opt of srvSelect.options) {
            if (opt.value === preSrv || opt.text.toLowerCase().includes(preSrv.toLowerCase())) {
                opt.selected = true;
                break;
            }
        }
    }

    // 7. Static Contact Form Fallback (for GitHub Pages static preview)
    const contactForm = document.getElementById('hhc-contact-form');
    if (contactForm && isStatic) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            if (!contactForm.reportValidity()) return;
            const name = contactForm.querySelector('[name="name"]')?.value.trim() || '';
            const phone = contactForm.querySelector('[name="phone"]')?.value.trim() || '';
            const subject = contactForm.querySelector('[name="subject"]')?.value.trim() || '';
            const message = contactForm.querySelector('[name="message"]')?.value.trim() || '';

            const waText = (lang === 'bn'
                ? `আসসালামু আলাইকুম,\nনাম: ${name}\nমোবাইল: ${phone}\nবিষয়: ${subject}\nবার্তা: ${message}`
                : `Assalamu Alaikum,\nName: ${name}\nPhone: ${phone}\nSubject: ${subject}\nMessage: ${message}`);
            const waUrl = `https://wa.me/${waNumber}?text=${encodeURIComponent(waText)}`;

            contactForm.outerHTML = `
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl p-6 space-y-4">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-2xl text-forest"></i>
                        <strong class="font-heading text-lg">${lang === 'bn' ? 'বার্তা প্রস্তুত হয়েছে!' : 'Message Ready!'}</strong>
                    </div>
                    <p class="text-sm">${lang === 'bn' ? 'লাইভ পিএইচপি সার্ভারে বার্তা সরাসরি সংরক্ষিত হয়। স্ট্যাটিক প্রিভিউ থেকে এখনই WhatsApp-এ পাঠাতে নিচের বাটনে ক্লিক করুন:' : 'In full PHP hosting, messages save directly to the chamber inbox. From this preview, send immediately via WhatsApp:'}</p>
                    <a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-[#25D366] text-white font-heading font-bold px-6 py-3 rounded-xl shadow">
                        <i class="fa-brands fa-whatsapp text-xl"></i>
                        <span>${lang === 'bn' ? 'WhatsApp-এ পাঠান' : 'Send via WhatsApp'}</span>
                    </a>
                </div>`;
        });
    }

    // 8. Gallery Photo Category Filter
    const galleryBtns = document.querySelectorAll('[data-gallery-cat]');
    const galleryCards = document.querySelectorAll('[data-gallery-card]');
    if (galleryBtns.length > 0 && galleryCards.length > 0) {
        galleryBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const cat = btn.dataset.galleryCat || 'all';
                galleryBtns.forEach((b) => {
                    b.classList.remove('bg-forest', 'text-white');
                    b.classList.add('bg-white', 'text-gray-700');
                });
                btn.classList.remove('bg-white', 'text-gray-700');
                btn.classList.add('bg-forest', 'text-white');

                galleryCards.forEach((card) => {
                    card.classList.toggle('hidden', cat !== 'all' && card.dataset.cat !== cat);
                });
            });
        });
    }
})();
