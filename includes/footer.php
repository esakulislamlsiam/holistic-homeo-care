<?php
declare(strict_types=1);
$isStatic = STATIC_EXPORT;
?>
    </main>

    <!-- ==================== FOOTER ==================== -->
    <footer class="bg-gradient-to-br from-forest-dark via-forest-dark to-brandBlue-dark text-white pt-12 pb-8 mt-auto no-print border-t-4 border-terracotta">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-8 border-b border-white/15">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <img src="<?= e(asset_url('assets/images/logo.png')) ?>" alt="<?= e(t('brandName')) ?>"
                             width="48" height="48" loading="lazy" decoding="async"
                             class="w-12 h-12 rounded-full object-contain bg-white p-0.5 shadow-sm shrink-0">
                        <div>
                            <h3 class="font-heading font-bold text-lg text-white"><?= e(t('brandName')) ?></h3>
                            <p class="text-xs text-brandBlue-light font-medium"><?= e(t('doctorFullName')) ?> • <?= e(t('regBadge')) ?></p>
                        </div>
                    </div>
                    <p class="text-sm text-mint/80 leading-relaxed">
                        <?= e(t('heroSubtitle')) ?>
                    </p>
                </div>

                <div class="space-y-2.5 text-sm">
                    <h4 class="font-heading font-bold text-terracotta-light uppercase tracking-wider text-xs">
                        <?= is_bn() ? 'দ্রুত লিঙ্কসমূহ' : 'Quick Links' ?>
                    </h4>
                    <div class="grid grid-cols-2 gap-2 text-mint/85">
                        <a href="<?= e(page_url('home')) ?>" class="hover:text-white transition-colors"><?= e(t('navHome')) ?></a>
                        <a href="<?= e(page_url('about')) ?>" class="hover:text-white transition-colors"><?= e(t('navAbout')) ?></a>
                        <a href="<?= e(page_url('services')) ?>" class="hover:text-white transition-colors"><?= e(t('navServices')) ?></a>
                        <a href="<?= e(page_url('gallery')) ?>" class="hover:text-white transition-colors"><?= e(t('navGallery')) ?></a>
                        <a href="<?= e(page_url('appointment')) ?>" class="hover:text-white transition-colors"><?= e(t('navAppointment')) ?></a>
                        <a href="<?= e(page_url('track')) ?>" class="hover:text-white transition-colors"><?= e(t('navTrack')) ?></a>
                        <a href="<?= e(page_url('contact')) ?>" class="hover:text-white transition-colors"><?= e(t('navContact')) ?></a>
                    </div>
                </div>

                <div class="space-y-2.5 text-sm">
                    <h4 class="font-heading font-bold text-brandBlue-light uppercase tracking-wider text-xs">
                        <?= is_bn() ? 'চেম্বার ও জরুরি যোগাযোগ' : 'Chamber & Emergency' ?>
                    </h4>
                    <p class="text-mint/85 flex items-start gap-2">
                        <i class="fa-solid fa-location-dot text-terracotta-light mt-1"></i>
                        <span><?= e(is_bn() ? clinic_cfg('address_bn') : clinic_cfg('address_en')) ?></span>
                    </p>
                    <p class="text-mint/90 flex items-center gap-2">
                        <i class="fa-solid fa-phone text-terracotta-light"></i>
                        <a href="tel:<?= e(clinic_cfg('phone_primary')) ?>" class="hover:underline font-semibold">
                            <?= e(is_bn() ? clinic_cfg('phone_primary_bn') : clinic_cfg('phone_primary_fmt')) ?>
                        </a>
                        <span class="text-white/40">/</span>
                        <a href="tel:<?= e(clinic_cfg('phone_sec')) ?>" class="hover:underline">
                            <?= e(is_bn() ? clinic_cfg('phone_sec_bn') : clinic_cfg('phone_sec_fmt')) ?>
                        </a>
                    </p>
                    <p class="text-mint/80 flex items-center gap-2">
                        <i class="fa-regular fa-envelope text-brandBlue-light"></i>
                        <span><?= e(clinic_cfg('email')) ?></span>
                    </p>
                    <p class="text-mint/80 flex items-center gap-2">
                        <i class="fa-solid fa-globe text-brandBlue-light"></i>
                        <a href="https://<?= e(preg_replace('#^https?://#i', '', clinic_cfg('website'))) ?>" class="hover:text-white hover:underline font-medium">
                            <?= e(clinic_cfg('website')) ?>
                        </a>
                    </p>
                </div>
            </div>

            <div class="pt-6 flex flex-col md:flex-row items-center justify-between gap-3 text-xs text-mint/80">
                <p class="text-center md:text-left"><?= e(t('footerCopy')) ?></p>
                <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4">
                    <span class="text-mint/75"><?= e(t('footerSub')) ?></span>
                    <span class="hidden sm:inline text-white/25">|</span>
                    <a href="https://wa.me/8801631293505" target="_blank" rel="noopener noreferrer"
                       aria-label="Design and Developed by Zayvik (WhatsApp 01631293505)"
                       class="inline-flex items-center gap-2 text-white/90 hover:text-white transition-opacity group">
                        <span><?= is_bn() ? 'ডিজাইন ও ডেভলপড বাই' : 'Design & Developed by' ?></span>
                        <span class="inline-flex items-center bg-white/95 group-hover:bg-white px-2 py-0.5 rounded shadow-sm transition-colors">
                            <img src="<?= e(asset_url('assets/images/zayvik-logo.png')) ?>" alt="Zayvik" width="70" height="24" loading="lazy" decoding="async" class="h-4 sm:h-[18px] w-auto object-contain">
                        </span>
                    </a>
                    <?php if (!$isStatic): ?>
                        <span class="text-white/25">|</span>
                        <a href="admin.php" class="text-mint/70 hover:text-terracotta-light transition-colors">
                            <i class="fa-solid fa-user-lock mr-1"></i><?= is_bn() ? 'ডাক্তার লগইন' : 'Doctor Login' ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </footer>

    <!-- ==================== MOBILE STICKY BOTTOM ACTION BAR ==================== -->
    <div class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white/95 backdrop-blur-md border-t border-brandBlue/15 shadow-[0_-4px_16px_rgba(0,0,0,0.08)] px-3 py-2 no-print">
        <div class="grid grid-cols-3 gap-2">
            <a href="tel:<?= e(clinic_cfg('phone_primary')) ?>" class="flex items-center justify-center gap-1.5 bg-roseRing text-white font-heading font-semibold text-xs py-2.5 rounded-xl shadow-sm">
                <i class="fa-solid fa-phone"></i><span><?= e(t('stickyCall')) ?></span>
            </a>
            <a href="<?= e(page_url('appointment')) ?>" class="flex items-center justify-center gap-1.5 bg-terracotta text-white font-heading font-semibold text-xs py-2.5 rounded-xl shadow-sm">
                <i class="fa-regular fa-calendar-check"></i><span><?= e(t('stickySerial')) ?></span>
            </a>
            <a href="https://wa.me/<?= e(clinic_cfg('whatsapp_intl')) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-1.5 bg-forest text-white font-heading font-semibold text-xs py-2.5 rounded-xl shadow-sm">
                <i class="fa-brands fa-whatsapp text-base"></i><span><?= e(t('stickyWa')) ?></span>
            </a>
        </div>
    </div>

    <script src="<?= e(versioned_asset_url('assets/js/app.js')) ?>" defer></script>
<script src="https://esakulislamlsiam.github.io/demo-lock/lock.js" defer></script>
</body>
</html>
