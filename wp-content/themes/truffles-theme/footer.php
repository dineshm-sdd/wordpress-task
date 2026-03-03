</main><!-- #primary -->

<footer id="colophon" class="site-footer bg-truffle-black text-white pt-24 pb-12">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16 border-b border-white/10 pb-20">
            <!-- Left: Contact & Social -->
            <div class="space-y-12">
                <div class="flex space-x-6">
                    <a href="#"
                        class="text-white hover:text-truffle-gold transition-colors font-bold tracking-[0.2em] uppercase">Instagram</a>
                    <a href="#"
                        class="text-white hover:text-truffle-gold transition-colors font-bold tracking-[0.2em] uppercase">Facebook</a>
                </div>
                <div>
                    <a href="tel:+"
                        class="text-4xl md:text-5xl font-serif italic hover:text-truffle-gold transition-colors block mb-4">8272.077.881</a>
                    <p class="text-[11px] font-bold tracking-[0.2em] opacity-50 uppercase">ALPHARETTA | BUCKHEAD |
                        FAYETTEVILLE</p>
                </div>
            </div>

            <!-- Center: Logo -->
            <div class="flex flex-col items-center justify-center">
                <div class="site-branding mb-8">
                    <span class="text-4xl font-serif tracking-widest text-white uppercase">TRUFFLES</span>
                </div>
                <p class="text-center text-[11px] font-bold tracking-[0.3em] opacity-40 uppercase">Advanced Aesthetics &
                    Wellness</p>
            </div>

            <!-- Right: Links -->
            <div class="grid grid-cols-2 gap-8">
                <div class="space-y-4">
                    <h4 class="text-[10px] tracking-[0.3em] font-bold opacity-30 mb-6 uppercase">NAVIGATE</h4>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer',
                        'container' => false,
                        'menu_class' => 'space-y-3 text-[11px] font-bold tracking-[0.2em] uppercase',
                    ));
                    ?>
                </div>
                <div class="space-y-4">
                    <h4 class="text-[10px] tracking-[0.3em] font-bold opacity-30 mb-6 uppercase">CONNECT</h4>
                    <ul class="space-y-3 text-[11px] font-bold tracking-[0.2em] uppercase">
                        <li><a href="#" class="hover:text-truffle-gold transition-colors">Book Now</a></li>
                        <li><a href="#" class="hover:text-truffle-gold transition-colors">Gift Cards</a></li>
                        <li><a href="#" class="hover:text-truffle-gold transition-colors">Shop</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="flex flex-col md:row justify-between items-center pt-12 space-y-6 md:space-y-0">
            <div class="site-info text-[10px] font-bold tracking-[0.2em] opacity-30 uppercase">
                &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.
            </div>
            <div class="flex space-x-8 text-[10px] font-bold tracking-[0.2em] opacity-30 uppercase">
                <a href="#" class="hover:opacity-100 transition-opacity">Privacy Policy</a>
                <a href="#" class="hover:opacity-100 transition-opacity">Terms of Service</a>
                <a href="#" class="hover:opacity-100 transition-opacity">Sitemap</a>
            </div>
        </div>
    </div>

    <!-- Floating CTA (Desktop/Mobile) -->
    <a href="#"
        class="fixed bottom-10 right-10 bg-truffle-gold text-white w-40 h-12 flex items-center justify-center text-[10px] font-bold tracking-[0.3em] uppercase z-[90] shadow-2xl hover:bg-truffle-dark transition-all duration-500">
        Book Now
    </a>
</footer>

<?php wp_footer(); ?>
</body>

</html>