<?php
declare(strict_types=1);
$isStatic = STATIC_EXPORT;
?>
    </main>

    <!-- ==================== FOOTER ==================== -->
    <footer class="bg-forest-dark text-white pt-12 pb-8 mt-auto no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-8 border-b border-white/15">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center">
                            <i class="fa-solid fa-leaf text-amberGold text-lg"></i>
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-lg text-white"><?= e(t('brandName')) ?></h3>
                            <p class="text-xs text-mint/80"><?= e(t('doctorFullName')) ?> • <?= e(t('regBadge')) ?></p>
                        </div>
                    </div>
                    <p class="text-sm text-mint/80 leading-relaxed">
                        <?= e(t('heroSubtitle')) ?>
                    </p>
                </div>

                <div class="space-y-2.5 text-sm">
                    <h4 class="font-heading font-bold text-amberGold uppercase tracking-wider text-xs">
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
                    <h4 class="font-heading font-bold text-amberGold uppercase tracking-wider text-xs">
                        <?= is_bn() ? 'চেম্বার ও জরুরি যোগাযোগ' : 'Chamber & Emergency' ?>
                    </h4>
                    <p class="text-mint/85 flex items-start gap-2">
                        <i class="fa-solid fa-location-dot text-amberGold mt-1"></i>
                        <span><?= e(is_bn() ? CLINIC_CONFIG['address_bn'] : CLINIC_CONFIG['address_en']) ?></span>
                    </p>
                    <p class="text-mint/90 flex items-center gap-2">
                        <i class="fa-solid fa-phone text-amberGold"></i>
                        <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="hover:underline font-semibold">
                            <?= e(is_bn() ? CLINIC_CONFIG['phone_primary_bn'] : CLINIC_CONFIG['phone_primary_fmt']) ?>
                        </a>
                        <span class="text-white/40">/</span>
                        <a href="tel:<?= e(CLINIC_CONFIG['phone_sec']) ?>" class="hover:underline">
                            <?= e(is_bn() ? CLINIC_CONFIG['phone_sec_bn'] : CLINIC_CONFIG['phone_sec_fmt']) ?>
                        </a>
                    </p>
                    <p class="text-mint/80 flex items-center gap-2">
                        <i class="fa-regular fa-envelope text-amberGold"></i>
                        <span><?= e(CLINIC_CONFIG['email']) ?></span>
                    </p>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-mint/75">
                <p><?= e(t('footerCopy')) ?></p>
                <div class="flex items-center gap-4">
                    <span><?= e(t('footerSub')) ?></span>
                    <?php if (!$isStatic): ?>
                        <a href="admin.php" class="text-mint/70 hover:text-amberGold transition-colors">
                            <i class="fa-solid fa-user-lock mr-1"></i><?= is_bn() ? 'ডাক্তার লগইন' : 'Doctor Login' ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </footer>

    <!-- ==================== MOBILE STICKY BOTTOM ACTION BAR ==================== -->
    <div class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white/95 backdrop-blur-md border-t border-gray-200 shadow-[0_-4px_16px_rgba(0,0,0,0.08)] px-3 py-2 no-print">
        <div class="grid grid-cols-3 gap-2">
            <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="flex items-center justify-center gap-1.5 bg-crimsonAlert text-white font-heading font-semibold text-xs py-2.5 rounded-xl shadow-sm">
                <i class="fa-solid fa-phone"></i><span><?= e(t('stickyCall')) ?></span>
            </a>
            <a href="<?= e(page_url('appointment')) ?>" class="flex items-center justify-center gap-1.5 bg-forest text-white font-heading font-semibold text-xs py-2.5 rounded-xl shadow-sm">
                <i class="fa-regular fa-calendar-check"></i><span><?= e(t('stickySerial')) ?></span>
            </a>
            <a href="https://wa.me/<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-1.5 bg-[#25D366] text-white font-heading font-semibold text-xs py-2.5 rounded-xl shadow-sm">
                <i class="fa-brands fa-whatsapp text-base"></i><span><?= e(t('stickyWa')) ?></span>
            </a>
        </div>
    </div>

    <script src="<?= e(asset_url('assets/js/app.js')) ?>"></script>
</body>
</html>
