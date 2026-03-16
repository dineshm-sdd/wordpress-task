

<?php
$category = get_term_by('name', 'Health & Wellness', 'category');
if ($category && !is_wp_error($category)) :
$cat_link = get_term_link($category);
$image = get_field('featured_image', 'category_' . $category->term_id);
?>

<section id="home-breast" class="home-breast">
    <div class="container container--lg grid">
        <div class="home-breast__left text-center">
            <p class="eyebrow animate fade-up delay-2"><?php echo esc_html(ucwords(str_replace('-', ' ', $category->slug))); ?></p>
            <h2 class="uppercase animate fade-up delay-4"><?php echo esc_html($category->name); ?></h2>
        </div>
        <div class="home-breast__right">
            <div class="text animate fade-up delay-6">
                <p>
                    <?php echo esc_html($category->description); ?>
                </p>
            </div>
            <p class="cta animate fade-up delay-8">
                <a href="<?php echo esc_url($cat_link); ?>" class="btn btn--diamond">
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
    
    <div class="container container--lg">
        <div class="home-breast__bottom">
            <?php
                    if ($image): ?>
                        <div class="image animate fade-up delay-2">
                                <?php echo wp_get_attachment_image($image['ID'], 'full'); ?>
                        </div>
                <?php endif; ?>
            <div class="procedures animate fade-up delay-4">
                <ul class="procedures-list">
                    <?php
                     $args = [
                    'post_type'      => 'post',
                    'posts_per_page' => -1,
                    'category__in'   => [$category->term_id],
                ];

                $query = new WP_Query($args);
                     if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post();          
                ?>
                    <li id="menu-item-3171" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3171">
                        <a href="<?php the_permalink(); ?>">
                           <?php the_title(); ?>
                        </a>
                    </li>
                    <?php
                        endwhile;
                            wp_reset_postdata();
                        else :
                            echo '<p>No posts found.</p>';
                        endif;
                    ?>
                </ul>       
            </div>
             
        </div>
    </div>
     
</section>
<?php endif; ?>