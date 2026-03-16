<?php
/**
 * Template Name: Custom Page
 */

get_header(); ?>

<main id="primary" class="site-main">

    <?php
    while ( have_posts() ) :
        the_post();
        ?>

        <section class="container mx-auto px-6 py-20">
            <header class="page-header mb-12 text-center">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold text-truffle-dark">
                    <?php the_title(); ?>
                </h1>
            </header>

            <div class="page-content prose prose-lg max-w-none text-truffle-dark/80 mx-auto">
                <?php the_content(); ?>
            </div>
        </section>

    <?php
    endwhile; // End of the loop.
    ?>

</main>

<?php get_footer(); ?>