<?php
/**
 * Template Name: Sitemap
 */
get_header();
?>

<main id="primary" class="site-main">

    <?php while (have_posts()):
        the_post(); ?>

        <section class="container mx-auto px-6 py-20">
            <header class="page-header mb-16 text-center">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold text-truffle-dark mb-4">
                    <?php the_title(); ?>
                </h1>
                <div class="w-24 h-1 bg-truffle-gold mx-auto"></div>
            </header>

            <div class="sitemap-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">

                <!-- Pages Section -->
                <div class="sitemap-category animate fade-up delay-1">
                    <h2 class="text-2xl font-serif font-bold text-truffle-dark border-b border-truffle-gold/30 pb-3 mb-6">
                        Pages</h2>
                    <ul class="space-y-3">
                        <?php
                        wp_list_pages(array(
                            'title_li' => '',
                            'exclude' => get_the_ID(), // Exclude current sitemap page
                            'link_before' => '<span class="hover:text-truffle-gold transition-colors duration-300">',
                            'link_after' => '</span>'
                        ));
                        ?>
                    </ul>
                </div>

                <!-- Services Section -->
                <?php
                $services_query = new WP_Query(array(
                    'post_type' => 'service',
                    'posts_per_page' => -1,
                    'orderby' => 'title',
                    'order' => 'ASC'
                ));

                if ($services_query->have_posts()):
                    ?>
                    <div class="sitemap-category animate fade-up delay-2">
                        <h2 class="text-2xl font-serif font-bold text-truffle-dark border-b border-truffle-gold/30 pb-3 mb-6">
                            Services</h2>
                        <ul class="space-y-3">
                            <?php while ($services_query->have_posts()):
                                $services_query->the_post(); ?>
                                <li>
                                    <a href="<?php the_permalink(); ?>"
                                        class="text-truffle-dark/80 hover:text-truffle-gold transition-colors duration-300">
                                        <?php the_title(); ?>
                                    </a>
                                </li>
                            <?php endwhile;
                            wp_reset_postdata(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Treatment Categories Section -->
                <?php
                $treatment_types = array(
                    'injectables' => 'Injectables',
                    'lasers' => 'Lasers',
                    'skin_face' => 'Skin & Face',
                    'wellness' => 'Wellness'
                );

                foreach ($treatment_types as $post_type => $label):
                    $query = new WP_Query(array(
                        'post_type' => $post_type,
                        'posts_per_page' => -1,
                        'exclude' => [1],
                        'orderby' => 'title',
                        'order' => 'ASC'
                    ));

                    if ($query->have_posts()):
                        ?>
                        <div class="sitemap-category animate fade-up">
                            <h2 class="text-2xl font-serif font-bold text-truffle-dark border-b border-truffle-gold/30 pb-3 mb-6">
                                <?php echo esc_html($label); ?>
                            </h2>
                            <ul class="space-y-3">
                                <?php while ($query->have_posts()):
                                    $query->the_post(); ?>
                                    <li>
                                        <a href="<?php the_permalink(); ?>"
                                            class="text-truffle-dark/80 hover:text-truffle-gold transition-colors duration-300">
                                            <?php the_title(); ?>
                                        </a>
                                    </li>
                                <?php endwhile;
                                wp_reset_postdata(); ?>
                            </ul>
                        </div>
                        <?php
                    endif;
                endforeach;
                ?>

                <!-- Locations Section -->
                <?php
                $locations_query = new WP_Query(array(
                    'post_type' => 'location',
                    'posts_per_page' => -1,
                    'orderby' => 'title',
                    'order' => 'ASC'
                ));

                if ($locations_query->have_posts()):
                    ?>
                    <div class="sitemap-category animate fade-up">
                        <h2 class="text-2xl font-serif font-bold text-truffle-dark border-b border-truffle-gold/30 pb-3 mb-6">
                            Our Locations</h2>
                        <ul class="space-y-3">
                            <?php while ($locations_query->have_posts()):
                                $locations_query->the_post(); ?>
                                <li>
                                    <a href="<?php the_permalink(); ?>"
                                        class="text-truffle-dark/80 hover:text-truffle-gold transition-colors duration-300">
                                        <?php the_title(); ?>
                                    </a>
                                </li>
                            <?php endwhile;
                            wp_reset_postdata(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Blog Categories Section -->
                <?php
                $categories = get_categories(array(
                    'orderby' => 'name',
                    'order' => 'ASC',
                    'hide_empty' => true,
                    'exclude' => [1],
                ));

                if (!empty($categories)):
                    foreach ($categories as $category):
                        $category_posts_query = new WP_Query(array(
                            'post_type' => 'post',
                            'posts_per_page' => -1,
                            'cat' => $category->term_id,
                            'orderby' => 'title',
                            'order' => 'ASC'
                        ));

                        if ($category_posts_query->have_posts()):
                            ?>
                            <div class="sitemap-category animate fade-up">
                                <h2 class="text-2xl font-serif font-bold text-truffle-dark border-b border-truffle-gold/30 pb-3 mb-6">
                                    <?php echo esc_html($category->name); ?>
                                </h2>
                                <ul class="space-y-3">
                                    <?php while ($category_posts_query->have_posts()):
                                        $category_posts_query->the_post(); ?>
                                        <li>
                                            <a href="<?php the_permalink(); ?>"
                                                class="text-truffle-dark/80 hover:text-truffle-gold transition-colors duration-300">
                                                <?php the_title(); ?>
                                            </a>
                                        </li>
                                    <?php endwhile;
                                    wp_reset_postdata(); ?>
                                </ul>
                            </div>
                            <?php
                        endif;
                    endforeach;
                endif;
                ?>

            </div>
        </section>

    <?php endwhile; // End of the loop. ?>

</main>

<?php get_footer(); ?>