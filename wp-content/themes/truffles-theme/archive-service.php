<?php get_header(); ?>

<main class="services-archive">

    <h1>Our Services</h1>

    <div class="services-grid">

        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

            <div class="service-card">

                <a href="<?php the_permalink(); ?>">

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="card-image">
                            <?php the_post_thumbnail('medium'); ?>
                        </div>
                    <?php endif; ?>

                    <h2><?php the_title(); ?></h2>

                </a>

                <div class="card-excerpt">
                    <?php the_excerpt(); ?>
                </div>

            </div>

        <?php endwhile; else : ?>

            <p>No services found.</p>

        <?php endif; ?>

    </div>

</main>

<?php get_footer(); ?>