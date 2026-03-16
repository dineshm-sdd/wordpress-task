<?php

$category = get_term_by('name', 'Skin & face', 'category');

if ($category && !is_wp_error($category)) :

$cat_link = get_term_link($category);
?>

<section id="home-face" class="home-face">
    <div class="svg">
         <?php the_custom_logo(); ?>
    </div>

    <div class="container grid">
   <?php

$args = [
    'post_type'      => 'post',
    'posts_per_page' => -1,
    'category__in'   => [$category->term_id],
];

$query = new WP_Query($args);

if ($query->have_posts()) :

    while ($query->have_posts()) : $query->the_post();

        $featured_image = get_field('featured_image');
?>
        <div class="home-face__box animate fade-up delay-1">
            <a href="<?php the_permalink(); ?>">
                <h3>
                    <?php the_title(); ?>
                </h3>
                <?php
                    if ($featured_image) {
                        echo wp_get_attachment_image($featured_image['ID'], 'full');
                    }
                ?>
            </a>
        </div>
    <?php
        endwhile;
            wp_reset_postdata();
        else :
            echo '<p>No posts found.</p>';
        endif;
    ?>

        <div class="home-face__content">
            <h2 class="uppercase animate fade-up delay-2">
                <?php echo esc_html($category->name); ?>
            </h2>
            <p class="eyebrow animate fade-up delay-4">
                <?php echo esc_html(ucwords(str_replace('-', ' ', $category->slug))); ?>
            </p>
            <div class="text animate fade-up delay-6">
                <p>
                    <?php echo esc_html($category->description); ?>
                </p>
            </div>
            <p class="cta animate fade-up delay-8">
                <a href="<?php echo esc_url($cat_link); ?>" class="btn btn--diamond btn--inverted">
                    <span class="box-container">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                    <?php echo esc_html($category->name); ?>
                </a>
            </p>
        </div>
    </div>
</section>

<?php endif; ?>