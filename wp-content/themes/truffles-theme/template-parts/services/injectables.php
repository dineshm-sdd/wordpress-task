<?php 
$category_slug = 'injectables'; // change if needed
$category = get_category_by_slug($category_slug);

if ($category) :

$cat_link = get_category_link($category->term_id);
?>


<section id="home-non-surgical" class="home-non-surgical">
    <div class="svg">
        <?php echo $svg_icon; ?>
    </div>
    <div class="container container--xl grid">
        <div class="home-non-surgical__left">
                            <p class="eyebrow animate fade-up delay-2"><?php echo esc_html($category->category_slug ); ?></p>
                                        <h2 class="uppercase animate fade-up delay-4"><?php echo esc_html($category->name); ?></h2>
                    </div>
        <div class="home-non-surgical__right">
                            <div class="text animate fade-up delay-6">
                    <p><?php echo esc_html($category->description); ?></p>
                </div>
                                        <p class="cta animate fade-up delay-8">
                                            <a href="<?php echo esc_url($cat_link); ?>" class="btn btn--diamond btn--inverted">
                        <span class="box-container">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                      <?php echo esc_html($category->name); ?>                  </a></p>
                    </div>
    </div>
    <div class="container container--md">
        <div class="home-non-surgical__bottom grid">
            <?php
                $args = [
                    'post_type' => 'post',
                    'posts_per_page' => 3,
                    'cat' => $category->term_id
                ];
                $query = new WP_Query($args);
                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                    ?>

                    <div class="home-non-surgical__box animate fade-up delay-1">
                        <a href="<?php the_permalink(); ?>">
                            <h3> <?php the_title(); ?></h3>
                            <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium'); ?>
                            <?php endif; ?>     
                        </a>
                    </div>
                    <?php                
                        endwhile;
                        wp_reset_postdata();
                    endif;
                ?>
                                    
        </div>
    </div>
</section>
<?php endif; ?>