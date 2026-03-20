<?php get_header(); ?>

<main class="service-single">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <section class="service-hero">
            <h1><?php the_title(); ?></h1>

            <?php if (has_post_thumbnail()) : ?>
                <div class="service-image">
                    <?php the_post_thumbnail('large'); ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="service-content">
            <?php the_content(); ?>
        </section>

        <?php
        // Example: ACF fields (optional)
        $price = truffles_get_field('price');
        $duration = truffles_get_field('duration');
        ?>

        <?php if ($price || $duration) : ?>
            <section class="service-meta">
                <?php if ($price) : ?>
                    <p><strong>Price:</strong> <?php echo esc_html($price); ?></p>
                <?php endif; ?>

                <?php if ($duration) : ?>
                    <p><strong>Duration:</strong> <?php echo esc_html($duration); ?></p>
                <?php endif; ?>
            </section>
        <?php endif; ?>

    <?php endwhile; endif; ?>

</main>

<?php get_footer(); ?>