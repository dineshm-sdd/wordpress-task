<?php
/**
 * The template for displaying all pages
 */

get_header(); ?>

<main id="primary" class="site-main">

<?php
if (have_posts()):
    while (have_posts()): the_post();

        $is_elementor = class_exists('\Elementor\Plugin') 
            && \Elementor\Plugin::$instance->db->is_built_with_elementor(get_the_ID());
?>

    <!-- Top Banner (ONLY for non-Elementor pages & not front page) -->
    <?php if (!is_front_page() && !$is_elementor): ?>
        <?php get_template_part('template-parts/top-banner'); ?>
    <?php endif; ?>

    <?php if ($is_elementor): ?>

        <!-- Elementor Full Content -->
        <?php the_content(); ?>

    <?php else: ?>

        <!-- Custom Theme Layout -->
        <section class="container mx-auto px-6 py-20">
            <header class="page-header mb-12">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold text-truffle-dark">
                    <?php the_title(); ?>
                </h1>
            </header>

            <div class="page-content prose prose-lg max-w-none text-truffle-dark/80">
                <?php the_content(); ?>
            </div>
        </section>

    <?php endif; ?>

<?php
    endwhile;
endif;
?>

</main>

<?php
// Run this OUTSIDE loop but define condition safely
$is_elementor = class_exists('\Elementor\Plugin') 
    && is_singular()
    && \Elementor\Plugin::$instance->db->is_built_with_elementor(get_the_ID());

if (!$is_elementor):

    $fields = theme_front_fields();

    get_template_part(
        'template-parts/sections/schedule-a-contact',
        null,
        [
            'tagline' => $fields['tagline'] ?? '',
            'section_heading' => $fields['section_heading'] ?? '',
            'section_bg' => $fields['section_bg'] ?? '',
            'link' => $fields['link'] ?? [],
        ]
    );

    get_template_part('template-parts/sections/locations');

endif;
?>

<?php get_footer(); ?>