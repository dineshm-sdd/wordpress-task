<?php get_header(); ?>

<?php if ( ! is_front_page() ) : ?>
        <?php get_template_part('template-parts/top-banner'); ?>
    <?php endif; ?>

<?php
if ( !is_front_page() ) {

    echo \Elementor\Plugin::instance()
        ->frontend
        ->get_builder_content_for_display(68);

}
?>

<main>
<?php the_content(); ?>
</main>

<?php get_footer(); ?>