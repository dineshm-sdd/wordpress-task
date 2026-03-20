<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap"
        rel="stylesheet">
    <?php wp_head(); ?>
</head>

<?php
$facebook = get_theme_mod('facebook_url');
$instagram = get_theme_mod('instagram_url');
$pinterest = get_theme_mod('pinterest_url');
$phone = get_theme_mod('phone_number');
?>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="header">
        <div class="header__container container container--full-width-padding">
            <div class="header__container__links animate fade-up delay-2 in-view">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'header_left',
                    'container' => false,
                    'menu_class' => '',
                    'menu_id' => 'menu-header-menu',
                ));
                ?>
            </div>

            <div class="header__container__logo animate fade-up delay-4 in-view">
                <div class="symbol">
                    <?php
                    if (has_custom_logo()) {
                        the_custom_logo();
                    } else {
                        ?>
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                            <?php bloginfo('name'); ?>
                        </a>
                        <?php
                    }
                    ?>
                </div>
            </div>

            <div class="header__container__info animate fade-up delay-6 in-view">

                <?php
                wp_nav_menu(array(
                    'theme_location' => 'header_left',
                    'container' => false,
                    'menu_class' => '',
                    'menu_id' => 'menu-header-menu-1',
                ));
                ?>

                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="phone">Contact Us</a>
                <?php if ($phone): ?>
                    <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>"
                        class="btn btn--inverted btn--outline mr-4"><?php echo esc_html($phone); ?></a>
                <?php endif; ?>
                <button type="button" aria-controls="main-navigation" aria-label="Toggle navigation menu"
                    class="menu-toggle">
                    <strong>Menu</strong>
                    <svg aria-hidden="true" viewBox="0 0 100 80" width="30" height="30">
                        <rect width="100" height="7"></rect>
                        <rect y="30" width="100" height="7"></rect>
                        <rect y="60" width="100" height="7"></rect>
                    </svg> </button>
            </div>
        </div>
    </header>


    <div id="main-navigation" class="main-navigation is-desktop"
        style=" --lc-bg-color: #464c4e; --rc-bg-color: #ffffff;">
        <div class="main-navigation__left-column">
            <div class="svg">
                <?php the_custom_logo(); ?>
            </div>
            <ul class="main-navigation__nav">

                <?php
                $terms = get_terms(array(
                    'taxonomy' => 'category',
                    'hide_empty' => true,
                    'exclude' => [1],
                    'orderby' => 'term_id',
                    'order' => 'ASC'
                ));

                if (!empty($terms) && !is_wp_error($terms)):

                    foreach ($terms as $term):

                        $term_link = get_term_link($term);
                        ?>
                        <li class="featured has-submenu">
                            <a href="<?php echo esc_url($term_link); ?>">
                                <?php echo esc_html($term->name); ?>
                            </a>

                            <div class="submenu-container">
                                <div class="submenu submenu--first-level">
                                    <ul>

                                        <?php
                                        $query = new WP_Query(array(
                                            'post_type' => 'post',
                                            'posts_per_page' => -1,
                                            'post_status' => 'publish',
                                            'cat' => $term->term_id,
                                            'orderby' => 'menu_order',
                                            'order' => 'ASC'
                                        ));

                                        if ($query->have_posts()):
                                            while ($query->have_posts()):
                                                $query->the_post();
                                                ?>
                                                <li>
                                                    <a href="<?php the_permalink(); ?>">
                                                        <?php the_title(); ?>
                                                    </a>
                                                </li>
                                                <?php
                                            endwhile;
                                            wp_reset_postdata();
                                        else:
                                            ?>
                                            <li>No posts found</li>
                                        <?php endif; ?>

                                    </ul>
                                </div>
                            </div>
                        </li>

                        <?php
                    endforeach;

                endif;
                ?>

                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'items_wrap' => '%3$s',
                    'walker' => new Truffles_Walker_Nav_Menu()
                ));
                ?>

            </ul>
        </div> <!-- .main-navigation__left-column -->

        <aside class="main-navigation__right-column">
            <div class="main-navigation__right-column__logo">
                <div class="symbol">
                    <?php the_custom_logo(); ?>
                </div>
            </div>
            <nav class="main-navigation__right-column__social social" aria-label="Social media links">
                <ul>
                    <?php if ($pinterest): ?>
                        <li>
                            <a href="<?php echo esc_url($pinterest); ?>" target="_blank" rel="noopener noreferrer">
                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512">
                                    <path
                                        d="M496 256c0 137-111 248-248 248-25.6 0-50.2-3.9-73.4-11.1 10.1-16.5 25.2-43.5 30.8-65 3-11.6 15.4-59 15.4-59 8.1 15.4 31.7 28.5 56.8 28.5 74.8 0 128.7-68.8 128.7-154.3 0-81.9-66.9-143.2-152.9-143.2-107 0-163.9 71.8-163.9 150.1 0 36.4 19.4 81.7 50.3 96.1 4.7 2.2 7.2 1.2 8.3-3.3 .8-3.4 5-20.3 6.9-28.1 .6-2.5 .3-4.7-1.7-7.1-10.1-12.5-18.3-35.3-18.3-56.6 0-54.7 41.4-107.6 112-107.6 60.9 0 103.6 41.5 103.6 100.9 0 67.1-33.9 113.6-78 113.6-24.3 0-42.6-20.1-36.7-44.8 7-29.5 20.5-61.3 20.5-82.6 0-19-10.2-34.9-31.4-34.9-24.9 0-44.9 25.7-44.9 60.2 0 22 7.4 36.8 7.4 36.8s-24.5 103.8-29 123.2c-5 21.4-3 51.6-.9 71.2C65.4 450.9 0 361.1 0 256 0 119 111 8 248 8s248 111 248 248z">
                                    </path>
                                </svg> <span class="sr-only">pinterest</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if ($facebook): ?>
                        <li>
                            <a href="<?php echo esc_url($facebook); ?>" target="_blank" rel="noopener noreferrer">
                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="currentColor">
                                    <path
                                        d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z">
                                    </path>
                                </svg> <span class="sr-only">facebook</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if ($instagram): ?>
                        <li>
                            <a href="<?php echo esc_url($instagram); ?>" target="_blank" rel="noopener noreferrer">
                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="currentColor">
                                    <path
                                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z">
                                    </path>
                                </svg> <span class="sr-only">instagram</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <div class="main-navigation__right-column__location">
                <p class="phone-link">
                    <?php if ($phone): ?>
                        <a
                            href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a>
                    <?php endif; ?>
                </p>
            </div>
            <div class="main-navigation__right-column__cta flex flex-col">
                <a class="btn" href="<?php echo esc_url(home_url('/contact/')); ?>">Schedule a Consultation</a>
                <a class="btn btn--outline" href="<?php echo esc_url(home_url('/locations/')); ?>">Our Locations</a>
            </div>
        </aside><!-- .main-navigation__right-column -->
    </div>


    <main id="primary" class="site-main">