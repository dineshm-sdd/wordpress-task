<?php get_header(); ?>

<div class="container section">
    <div class="archive-header" style="margin-bottom: 40px; text-align: center;">
        <h1 class="page-title">Blog</h1>
        <span class="elegant-text">Latest news and updates</span>
    </div>

    <div class="grid grid-3">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?> style="background: var(--color-light); padding: 30px; border: 1px solid #eee;">
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumbnail" style="margin-bottom: 20px;">
                        <?php the_post_thumbnail('medium'); ?>
                    </div>
                <?php endif; ?>
                
                <h2 class="post-title" style="font-size: 18px; margin-bottom: 10px;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div class="post-excerpt" style="font-size: 14px; margin-bottom: 20px;">
                    <?php the_excerpt(); ?>
                </div>
                <a href="<?php the_permalink(); ?>" class="btn-link" style="color: var(--color-primary); font-weight: 700; font-size: 12px; letter-spacing: 1px;">READ MORE</a>
            </article>
        <?php endwhile; else : ?>
            <p><?php esc_html_e( 'Sorry, no posts matched your criteria.' ); ?></p>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>
