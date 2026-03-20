<section id="locations" class="locations">
    <div class="container container--full grid">

        <?php
        $query = new WP_Query([
            'post_type' => 'location',
            'posts_per_page' => -1
        ]);

        $delay = 0;

        if ($query->have_posts()):
            while ($query->have_posts()): $query->the_post();
                $delay += 2;
        ?>

            <div class="locations__box animate fade-up delay-<?php echo $delay; ?>">
                
                <h2><?php the_title(); ?></h2>

                <p>
                    <a href="<?php the_field('map_link'); ?>" target="_blank">
                        <?php echo nl2br(get_field('address')); ?>
                    </a>
                </p>

            </div>

        <?php endwhile; wp_reset_postdata(); endif; ?>

    </div>
</section>