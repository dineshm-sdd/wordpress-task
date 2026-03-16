</main><!-- #primary -->
<?php
$facebook  = get_theme_mod('facebook_url');
$instagram = get_theme_mod('instagram_url');
$pinterest = get_theme_mod('pinterest_url');
$phone     = get_theme_mod('phone_number');
?>
<footer id="footer" class="footer">
    <div class="footer__top">
        <div class="container container--full-width-padding">
            <div class="footer__top__first-row">
                <div class="ctc-info animate fade-up delay-2">
                    <ul class="footer__container__bottom__social social">
                        <?php if ($facebook): ?>
                            <li>
                                <a href="<?php echo esc_url($facebook); ?>" target="_blank" rel="noopener nofollow" title="facebook">
                                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"></path></svg>
                                    <span class="sr-only">facebook</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if ($instagram): ?>
                                <li>
                                    <a href="<?php echo esc_url($instagram); ?>" target="_blank" rel="noopener nofollow" title="instagram">
                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"></path></svg>                                            <span class="sr-only">instagram</span>
                                    </a>
                                </li>
                        <?php endif; ?>
                    </ul>
                        
                        <?php if ($phone): ?>
                            <p class="phone">
                                <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>">
                                    <?php echo esc_html($phone); ?>
                                </a>
                            </p>
                        <?php endif; ?>	

                        <p class="phone-ext">
                            <span>
                                <a href="https://www.trufflesaesthetics.com/locations/fayetteville/">
                                    Fayetteville
                                </a>
                                 - Ext 1
                                </span>
                            <span>
                                <a href="https://www.trufflesaesthetics.com/locations/alpharetta/">
                                    Alpharetta
                                </a> 
                                - Ext 4
                            </span>
                            <span>
                                <a href="https://www.trufflesaesthetics.com/locations/buckhead/">
                                    Buckhead
                                </a> 
                                - Ext 2
                            </span>
                            <span>
                                <a href="https://www.trufflesaesthetics.com/locations/mcdonough/">
                                    McDonough
                                </a> 
                                - Ext 3
                            </span>
                            <span>
                                <a href="https://www.trufflesaesthetics.com/locations/newnan/">
                                    Newnan
                                </a>
                                - Ext 5
                            </span>
                        </p>
                </div>
                
                <div class="logo animate fade-up delay-4">
                    <div class="symbol">
                        <?php the_custom_logo(); ?>    
                    </div>
                    <div class="text text-white uppercase text-md font-bold">
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                             <?php bloginfo('name'); ?>
                        </a>
                    </div>
                </div>

                <div class="menu">
                    <ul id="menu-footer-menu" class="animate fade-up delay-6">    
                    <?php
                        $sections = array(
                            'injectables' => 'Injectables',
                            'lasers'      => 'Lasers',
                            'skin_face'   => 'Skin & Face',
                            'wellness'    => 'Wellness',
                        );

                        foreach ($sections as $post_type => $label) :
                            $archive_link = get_post_type_archive_link($post_type);
                        ?>
                            <li id="menu-item-2962" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-2962">
                                <a href="<?php echo esc_url($archive_link); ?>">
                                    <?php echo esc_html($label); ?>
                                </a>
                            </li>

                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div class="footer__top__second-row">
                <div class="copyright animate fade-up delay-2">
                    <?php echo date('Y'); ?> © <?php bloginfo('name'); ?>
                </div>
                <div class="links animate fade-up delay-4">

                    <?php
                        wp_nav_menu([
                            'theme_location' => 'footer',
                            'container'      => false,
                            'menu_class'     => '',
                            'items_wrap'     => '%3$s',
                        ]);
                    ?>
                    
                </div>
                <div class="credits animate fade-up delay-6">
                    <a href="/sitemap/">
                        Sitemap
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer__bottom">
        <div class="container container--md animate fade-up delay-3">
            <p>
                <strong>Accessibility:</strong>
                 If you are vision-impaired or have some other impairment covered by the Americans with Disabilities Act or a similar law, and you wish to discuss potential accommodations related to using this website, please contact our Accessibility Manager at
                 <?php if ($phone): ?>
                	<a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>">
                        <?php echo esc_html($phone); ?>
                    </a>
				<?php endif; ?>
            </p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>