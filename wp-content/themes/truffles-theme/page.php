<?php
/**
 * The template for displaying all pages
 */

get_header(); ?>

<?php if (!is_front_page()): ?>
    <?php get_template_part('template-parts/top-banner'); ?>
<?php endif; ?>

<main id="primary" class="site-main">

    <?php if (have_posts()):
        the_post(); ?>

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

        <?php
    endif;
    ?>

</main>

<?php get_footer(); ?>