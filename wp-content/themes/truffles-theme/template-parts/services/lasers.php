<?php

$category = get_term_by('name', 'Lasers', 'category');

if ($category && !is_wp_error($category)) :

$cat_link = get_term_link($category);
?>

<section id="home-body" class="home-body">
    <div class="container container--full grid">
        <div class="home-body__left animate fade-up delay-2">
                            <h2 class="uppercase"><?php echo esc_html($category->name); ?></h2>
                    </div>
        <div class="home-body__menu animate fade-up delay-4">
            <?php

        $query = new WP_Query([
            'post_type' => 'post',
            'posts_per_page' => 3,
            'category__in' => [$category->term_id]
        ]);

        if ($query->have_posts()) :
            while ($query->have_posts()) : $query->the_post();
        ?>    
            <div class="procedures">
                
                <ul class="procedures-list">
                
                <li id="menu-item-7706" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-7706"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
<!-- <li id="menu-item-3166" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3166"><a href="https://www.trufflesaesthetics.com/lasers/ipl-photofacial/">IPL Photofacial</a></li>
<li id="menu-item-3167" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3167"><a href="https://www.trufflesaesthetics.com/lasers/laser-hair-removal/">Laser Hair Removal</a></li>
<li id="menu-item-3168" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3168"><a href="https://www.trufflesaesthetics.com/lasers/laser-skin-resurfacing/">Laser Skin Resurfacing</a></li>
<li id="menu-item-3169" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3169"><a href="https://www.trufflesaesthetics.com/lasers/spider-veins-yag/">Spider Veins / YAG</a></li>
<li id="menu-item-3170" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3170"><a href="https://www.trufflesaesthetics.com/lasers/tattoo-removal/">Tattoo Removal</a></li> -->


</ul>
</div>
                            <div class="image animate fade-up">
                    
                        <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('medium'); ?>
                <?php endif; ?>
                            </div>
                            <?php
endwhile;
wp_reset_postdata();
else :
echo '<p>No posts found.</p>';
endif;
?>
                    </div>
        <div class="home-body__right">
                            <p class="eyebrow animate fade-up delay-6"> <?php echo esc_html(ucwords(str_replace('-', ' ', $category->slug))); ?></p>
                                        <div class="text animate fade-up delay-8">
                    <p><?php echo esc_html($category->description); ?></p>
                </div>
                <p class="cta animate fade-up delay-10">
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
</section>

<?php endif; ?>