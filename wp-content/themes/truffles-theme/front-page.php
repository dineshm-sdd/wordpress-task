<?php
/**
 * Template Name: Front Page
 * Template Post Type: page
 *
 * Theme: Truffles Aesthetics
 * Description: Main homepage template with dynamic sections.
 *
 * @package Truffles_Aesthetics
 * @author smartData
 * @version 1.0.0
 * @since 1.0
 */
?>


<?php
$banner_heading = truffles_get_field('banner_heading');
$banner_description = truffles_get_field('banner_description');
$shop_url = truffles_get_field('shop_url');
$video = truffles_get_field('video');
$poster_image = truffles_get_field('poster_image');
?>

<?php get_header(); ?>
<?php if ($banner_heading || $banner_description || $shop_url || $video): ?>
    <!-- Hero Section with Background Video Placeholder -->
    <section class="hero min-h-screen flex items-center justify-center relative overflow-hidden bg-black">
        <div class="absolute inset-0 z-0">
            <!-- In a real scenario, this would be a video tag. Using a dark placeholder for now -->
            <div class="w-full h-full bg-[#1A1A1A] opacity-60"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-transparent to-black/40"></div>
        </div>

        <div class="hero-content relative z-10 text-center text-white px-6 max-w-5xl space-y-8">
            <?php if ($banner_description): ?>
                <span
                    class="elegant-text text-xl md:text-3xl block reveal-up active"><?php echo esc_html($banner_description); ?></span>
            <?php endif; ?>
            <?php if ($banner_heading): ?>
                <h1
                    class="text-5xl md:text-8xl lg:text-9xl font-serif tracking-[0.1em] leading-tight reveal-up active delay-300 text-white">
                    <i> <?php echo esc_html($banner_heading); ?> </i>
                </h1>
            <?php endif; ?>

            <?php if ($shop_url): ?>
                <div class="flex justify-center pt-8 reveal-up active delay-500">
                    <div class="animate fade-up delay-6 ">
                        <p><a class="btn" href="<?php echo esc_url($shop_url); ?>" target="_blank">Shop Our Store</a></p>
                    </div>
                </div>
            <?php endif; ?>

        </div>
        <?php if ($video): ?>
            <video autoplay muted loop playsinline preload="none" poster="<?php echo esc_url($poster_image); ?>">
                <source src="<?php echo esc_url($video); ?>" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        <?php endif; ?>
    </section>
<?php endif; ?>


<?php
$fields = theme_front_fields();
get_template_part('template-parts/sections/about', null, $fields);

// get_template_part('template-parts/services/injectables', null, $fields);
?>

<section id="home-non-surgical-6a495a66" class="home-non-surgical">
    <div class="svg"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="640" height="640" xml:space="preserve"><path d="M160.5 160 .5 320 159 478.6c87.2 87.2 159.2 158.9 160 159.4 1.2.6 39.3-36.9 161.4-158.7l159.9-159.5-159.9-159.9L320.5 0l-160 160zm309.5 3.7c0 1.3-93.8 94.3-95.2 94.3-.6 0-12.1-8-13.8-9.6-.2-.3 18.7-19.6 42-42.9l42.5-42.5-62-62c-34.1-34.1-62.3-62-62.6-62s-28.5 27.8-62.6 61.9l-62.1 61.8 42.4 42.4c23.3 23.3 42.4 42.6 42.3 42.9 0 .3-3.3 2.8-7.3 5.6l-7.4 5.1-47.8-47.8-47.9-47.9 75-75 75-75 74.7 74.7c41.2 41.2 74.8 75.3 74.8 76zM341.7 72.2c11.2 11.2 20.3 20.6 20.3 21 0 .5-1.5.8-3.2.8-4.2 0-10.6 3-13.6 6.3-6.5 7-1.8 20.7 7 20.7 3.6 0 8.3-2.4 9.2-4.5 1.7-4.6-.8-10.2-4.9-11-1.1-.2-2.2-.4-2.5-.4-1.7-.4 3.1-2.1 5.7-2.1 5.5 0 12.3 8.7 12.3 15.9 0 3.7-2.7 9.6-6.1 13.1-8.9 9.2-22.7 12.4-34.4 7.9-12.1-4.5-24.7-20.9-27.5-35.8-2.4-12.8-.7-25.8 4.9-36.9 2.7-5.3 10.4-15.2 11.9-15.2.4 0 9.8 9.1 20.9 20.2zm-46.9 11.5c-3 18.3 3.8 39.3 17.3 53.6 3.8 3.9 6.7 7.2 6.6 7.2-3.7 1.4-11 5.2-11.9 6.2-2 2.5-3.3 1.3-5-4.5-5.2-17.7-22.8-26.2-41.9-20.2-11.4 3.6-19.5 11.3-24 22.9-2.9 7.3-3.2 24.3-.5 34 .9 3.5 1.4 6.6 1.1 6.9s-6.6-5.4-14-12.9L209 163.5l42.2-42.6c23.3-23.4 42.8-42.6 43.4-42.7.8-.2.8 1.5.2 5.5zM407 137.5l25.5 25.5-26.7 26.7c-14.7 14.7-26.9 26.5-27.2 26.3-.2-.3 0-3 .6-6 1.6-8.5-.2-24.1-3.7-33.2-.5-1.3.2-1.9 3.2-2.7 2.1-.6 5.2-2.4 6.8-4.1 3.9-4.1 4.7-12.8 1.5-17.8-4.9-7.9-17.9-8.3-23.9-.7-2.1 2.8-4.2 2.5-7-.8-1-1.2-.1-2 5.1-4.4 7-3.3 13.6-9.4 16.4-15.1 1.1-2.2 2-6.7 2.2-11.5.2-4.2.7-7.7 1.1-7.7.3 0 12.1 11.5 26.1 25.5zm-126.5-3c4.5 1.8 9.3 6.3 11.6 10.8 2.4 4.5 3.5 12.8 2.5 18.2-.9 4.5-6.9 10.8-12.1 12.5-3.8 1.2-12.5.6-12.5-1 0-.4 1.6-1.7 3.5-2.9 6.2-3.6 8.2-11.9 4.5-19-4.9-9.6-20.8-9.4-25.4.3-3.3 7-.9 18.3 5.3 24.5 7.2 7.2 20.9 9.5 30.6 5.2 2.6-1.2 4.9-2.1 5.1-2.1s1.3 2.2 2.4 4.9c5.9 13.5 21.7 17.9 31.5 8.7 5.7-5.4 5.9-12.9.6-18.8-3.3-3.7-8.2-4.3-12.5-1.5-4.8 3.2-4.7 10.8.2 12.9 3.7 1.6 3.8 1.8 2.2 2.8-5.9 3.7-16-6.1-16-15.5 0-7.5 6.8-15.7 16.8-20.3 4.1-1.9 7-2.4 12.7-2.4 9.8 0 16.7 3.1 24.4 11.1 19.8 20.6 20.2 54.3.9 75.5l-5.3 5.8-6.9-2.1c-3.7-1.1-7.6-2.1-8.6-2.1-1.5 0-1.8-.9-1.6-6.3.1-5.1-.3-6.8-2.3-9.6-4.2-5.8-12-7.7-18.8-4.4-5.3 2.5-7.4 6.6-7.1 13.7l.3 5.8-8.5 2.5-8.5 2.5-8.3-8.9c-18.7-19.8-30.6-36.4-35.9-50.1-2.4-5.9-2.7-8.1-2.8-18.7 0-11.1.2-12.4 2.7-17.1 7.1-13.5 22.6-20 35.3-14.9zM268.8 156c2.6 2.5 2.8 5.7.5 8.2-2 2.2-5.1 2.3-7.5.1-2.4-2.1-2.3-5.8.2-8.3s4.1-2.5 6.8 0zm109.7.5c3 2.9 3.1 3.5.4 6.9-2.5 3.2-6.2 3.4-8.3.4-2.3-3.2-2-5.4 1-7.7 3.4-2.7 4-2.6 6.9.4zm-166.3 61.2 47.7 47.8-4.4 5.8c-2.5 3.2-4.9 6.6-5.5 7.5-.7 1.4-8.2-5.6-43.5-40.8L164 195.5l-62 62-62 62 62.2 62.3 62.3 62.2 42.5-42.5c23.4-23.4 42.7-42 42.9-41.4s2.6 4.1 5.4 7.7l5 6.7-47.9 47.2c-26.3 26-48.1 47.3-48.4 47.3-1 0-149-148.5-149-149.5S163 170 164 170c.3 0 22 21.5 48.2 47.7zM552.5 245l75 75-75 75-75 75-47.9-47.9c-47.9-47.9-47.9-48-46.3-50.3 1-1.3 3.4-4.7 5.4-7.6l3.7-5.3 42.5 42.5 42.6 42.6 62.3-62.3 62.2-62.2-61.8-61.8C506.3 223.8 478 196 477.5 196s-20.1 19-43.4 42.2c-24.2 24.2-42.5 41.8-42.8 41-.3-.6-2.5-3.9-4.9-7.2s-4.4-6.3-4.4-6.7c0-.9 94.2-95.3 95-95.3.3 0 34.3 33.7 75.5 75zm-32.1 5.9 43 43-9-.6c-20.9-1.3-38.8 5.2-52.6 19.1l-5.6 5.8-2.1-4.7c-1.1-2.5-3-5.9-4.1-7.5l-2.1-3 2.6-1c1.4-.5 3.1-1 3.6-1 2.5 0 10.9-5.3 14.2-8.9 4.7-5.2 6.3-8.4 7.6-15.3 1.2-6.6 0-16-2.9-22.5-4.4-10-16.2-18.8-28.5-21.3-8.7-1.8-23.1-.3-34 3.6-1.1.4 4.5-5.9 12.5-14 8-8 14.5-14.6 14.5-14.6l42.9 42.9zm-330.2-16.2c14.2 14.2 25.8 26 25.8 26.3s-6.4.5-14.3.6c-11.9 0-15.1.4-19.9 2.1-6 2.3-6.8 2.1-6.8-1.1 0-3.9-3.6-8.3-8.4-10.1-5.9-2.3-10.7-1.4-15.3 2.9-3.1 2.8-3.7 4-4.1 8.9-.3 4.5 0 6.2 1.7 9.1 1.2 1.9 3.1 3.8 4.1 4.1 1.1.4 2 1.2 2 1.8-.1 1.3-3.5 5.7-4.4 5.7-.3 0-1.9-2.7-3.6-6-6.5-12.9-14.6-18.5-26.7-18.5-4 0-7.3-.2-7.3-.5 0-.6 50.3-51 51-51 .3 0 12.1 11.6 26.2 25.7zm134.3-5.7c3.5 3.9-.6 9.9-5.9 8.6-1.5-.4-3.2-1.7-3.8-3.1-2.6-5.7 5.5-10.2 9.7-5.5zm165.7 14.8c6.1 3 11.9 8.7 14.7 14.4 8.6 17.8-2.8 35.8-22.7 35.8-10.5 0-18.2-7.5-18.2-17.6 0-4.3 1.3-8.7 2.2-7.4.2.3 1.1 1.8 2 3.5 2.5 4.4 7.3 6.7 13.1 6.2 8.8-.8 14.5-7.8 13.2-16.2-1.2-8.6-8.1-13.3-17.6-12.2-13.8 1.7-22.8 13.4-21.6 28.3.3 3.9 1.3 7.7 2.6 9.9 2.5 4.2 2.2 5.1-1.9 6-10.5 2.3-17.8 16-13.9 26.2 1.6 4.3 6.9 9.2 10.7 9.9 9.9 1.9 18.3-7 14-14.9-3.5-6.6-11.4-6.2-14.3.6l-1.3 3.2-1.1-2.8c-2.3-6 4.7-13.9 13.5-15.3 7.9-1.2 16.6 4.7 22.2 15.1 2.3 4.3 2.7 6.2 2.7 13.5 0 10.9-2.9 17.4-11.3 25.2-17.3 16-42.1 19.4-63.1 8.8-8.4-4.2-18.4-12.7-17.6-14.8.4-1 1.7-5 2.8-9l2.1-7.4 3.6.6c5.3.8 10.4-1 13.9-5 2.7-3 3.1-4.2 3.1-9.4 0-4.8-.5-6.4-2.5-8.8-3.4-4-7.5-5.5-13.5-5l-5 .5-1.1-4.1c-.5-2.3-1.6-6-2.4-8.3l-1.4-4.2 10.2-9.7c22.7-21.5 38.9-32.5 54.7-36.9 8.3-2.3 23.1-1.6 29.2 1.3zm-150.7 5.8c14.1 3.7 29.4 14.3 38.8 26.7 6.4 8.3 8.7 12.7 11.9 22.3 2 5.9 2.3 8.8 2.3 20.9-.1 12.5-.4 14.9-2.8 22-3.8 11.5-9.1 19.9-18.2 29-13.9 13.9-28.4 20.4-47.5 21.2-17.8.8-33.1-4.1-47.8-15.2-28.8-21.8-36.5-64.4-17.1-94.6 11.5-17.7 28.7-29.6 48.4-33.5 8.5-1.6 23.5-1.1 32 1.2zM485 262.2c1.6 3 .9 5.2-2.2 7.1-2.2 1.5-6.3.1-7.5-2.6-2.9-6.4 6.2-10.6 9.7-4.5zm-319.6 0c2.3 3.2 2 5.4-1 7.7-3.4 2.7-4 2.6-6.9-.4-3-2.9-3.1-4.9-.5-7.5 2.7-2.7 6.5-2.6 8.4.2zm-35 10.2c11.9 9.1 15.7 25 9.2 39.1C133 325.9 111.8 338 93 338c-7.4 0-17.6-2.7-24.9-6.5S53 321.6 53 319.8c0-1 40.6-41.8 41.6-41.8.2 0 .4 1.7.4 3.7.1 5.4 3.3 11.9 7.2 14.3 2.1 1.3 5.1 2 8.2 2 4.2 0 5.3-.5 8.3-3.5 3.2-3.2 3.5-4 3-7.7-.7-5.5-3.6-8.2-8.4-8.1-4 .1-7.8 3.5-6.9 6 .3.7.1 1.3-.5 1.3-.5 0-1.4-1.2-1.9-2.6-1.5-3.7 1.3-8.8 6.4-12 5.8-3.5 14.7-3.1 20 1zm89-.5c7.6 2.7 13.8 6.3 20.4 11.9 4.3 3.6 5.2 4.9 4.7 6.6-.3 1.2-1.4 5.2-2.4 9.1l-1.9 7-5.6-.3c-6.7-.5-11.5 2-14 7.2-5.2 11 2.8 22.5 14.9 21.2l5.1-.6 1.9 7.3c1.1 3.9 2.1 7.7 2.3 8.3.4 1.4-23.4 23.4-33.5 31-31.4 23.7-63 24-74.4.9-2.8-5.8-3.1-7.1-2.7-13.9.3-6.3.8-8.1 3.3-11.7 1.7-2.4 5.3-5.5 8.5-7.3 4.6-2.6 6.5-3 12.5-3 9.2 0 13.4 2.4 17.1 9.9 2.2 4.5 2.5 6.3 2 10-.9 5.7-1.8 6.2-4 2.1-2.5-4.6-6.4-6.6-13.1-6.6-5.3 0-6 .3-9.6 3.9-3.6 3.5-3.9 4.3-3.9 9.2 0 6.6 1.5 9.6 5.9 12.6 7.2 4.9 21.7 1.7 27.6-6.1 5.9-7.7 7.3-19.6 3.4-28.7-1.2-2.7-2-5.1-1.8-5.3.2-.1 2.5-1.3 5.1-2.5 8.9-4.2 12.8-10.1 12.8-19.4 0-9.1-6.2-16-14.5-16s-13.7 6.3-11.6 13.4c1.4 4.6 3.8 6.1 8.9 5.7 3.1-.2 4-.9 5.2-3.5 1.9-4.1 2.7-4.1 3.5-.3 2 9-12.4 17-22.8 12.6-4.1-1.7-10.2-8-12.7-13.2-7.8-16-2.2-32.9 14.5-44.4 13.8-9.5 33.7-12.4 48.9-7.1zM561 303.1c6.7 1.5 18 7.4 23.4 12.2l4.7 4.2-20.9 20.8-20.9 20.9-1.1-5.8c-.7-3.1-2.3-7.2-3.7-9-4.7-6.1-14.2-7-19.7-1.8-3.8 3.7-4 10.3-.3 13.9 3.8 3.9 10.9 2.7 12.1-2 .7-2.8 1.9-3.2 2.8-.9 1.6 4.2-1.6 9.9-7.3 12.9-10.8 5.5-22.4 0-28.7-13.8-6.1-13.5-2.6-28 9.4-38.7 6.1-5.5 15-10.3 22.8-12.5 5.9-1.6 21.2-1.8 27.4-.4zm-149.1 12.5c2.6 3.3 2.6 4.2-.1 7.1s-4.5 2.9-7.5.1c-2.9-2.7-2.9-4.5-.1-7.5s5.2-2.9 7.7.3zm-174.6 1.2c2.2 1.9 2.2 5 0 7.4-4.6 5.1-12.3-2-8-7.4 2.3-3 4.5-3 8 0zm-90.4 8.4c.7 1.8 2.3 5 3.6 7 1.4 2.1 2.5 4 2.5 4.2 0 .3-2.4 1.1-5.2 2-15.8 4.6-23.7 16.5-22.6 34 .6 9.4 4.7 17.5 12.2 24.4 8.7 7.9 14.3 9.7 30.1 9.6 9.1-.1 14.5-.6 18-1.7 2.7-.9 5.1-1.4 5.4-1.1s-5.7 6.6-13.2 14.2L164 431.5 121.5 389C98.1 365.6 79 346.3 79 346s4.9-.4 11-.2c19.9.7 34-4.3 47.2-16.8 4-3.8 7.6-6.9 8-7 .3 0 1.1 1.5 1.7 3.2zm347 34.2c2.8 6.8 8 12.8 13.9 16.3 3.8 2.2 6.3 2.9 13 3.3l8.2.5-26 26-26 26-26-26c-14.3-14.3-26-26.3-26-26.6s5.7-.5 12.8-.5c10.6.1 13.9-.3 20.1-2.2 4-1.3 7.4-2.2 7.5-2s.8 2.3 1.6 4.8c4.5 13.4 24.9 11.5 27.6-2.6.9-4.6-2-12-5.4-14.1-1.5-.9-2.9-1.8-3-1.9-.5-.3 4.1-6.4 4.8-6.4.3 0 1.6 2.4 2.9 5.4zM484 370c2.7 2.7 2.5 5.5-.6 7.9-3.4 2.7-4 2.6-6.9-.4-3-2.9-3.1-3.5-.4-6.9 2.4-3.1 5.2-3.3 7.9-.6zm-319 1c2.7 2.7 2.5 5.2-.5 8-2.1 2-2.8 2.2-5 1.2-1.4-.7-3-2.3-3.7-3.7-1-2.2-.8-2.9 1.2-5 2.8-3 5.3-3.2 8-.5zm106.7 13.6c2.7 2 5.8 4.1 7.1 4.7 1.2.6 2.2 1.3 2.2 1.6s-19.1 19.7-42.5 43.1L196 476.5l62.2 62.2 62.3 62.3 62.2-62.2 62.1-62.1-41.6-42.4c-22.9-23.2-41.8-42.6-41.9-43-.2-.5 1.9-2.3 4.5-4 2.6-1.8 5.7-4 7-5 2.3-1.6 2.4-1.6 50.3 46.3l47.9 47.9-75 75-75 75-74.8-74.5c-41.2-41-74.9-74.9-75-75.5-.2-1.1 93.8-95.5 95-95.5.4 0 2.9 1.6 5.5 3.6zm35.5 20.9c-.8 9.5 4.7 15.5 14.1 15.5 6.3 0 10.2-2.4 12.8-7.8 1.6-3.3 2-5.3 1.4-8.7-.4-3.3-.3-4.6.7-4.9.7-.2 4.4-1.3 8.3-2.4l7-2.2 6.3 6.8c20.4 21.7 28.7 32.4 34.7 44.7 5.2 10.9 6.9 17.5 6.9 28 0 13-5.8 23.1-16.6 29-7.3 4-17.2 4.2-23.8.5-8.9-5-14-15.9-12.4-26.6 1.5-10 12.1-16.9 21.9-14.2 3.6.9 3.8 1.2 2.1 2.2-7.6 4.5-10.6 10.5-8.7 17.3 3.2 11.4 17.3 14.6 25.1 5.6 3.1-3.5 3.2-3.9 2.8-10.8-.4-9.6-4-15.5-11.8-19.9-4.9-2.8-6.4-3.1-13.5-3.1-7.3 0-10.6.8-16.6 4.2-.3.2-1.2-1.5-1.9-3.7-1.7-5.1-6.9-11.3-11.4-13.4-6.4-3-16-1.4-21.3 3.6-5.3 4.9-4.8 14.5.8 19.2 7.4 6.2 18-.6 14.3-9.2-.8-1.9-2.2-3.4-3.8-3.8-3.7-.9-2.2-2.4 2.4-2.4 3.1 0 4.4.6 7 3.6 3.8 4.4 5 7.3 5 12.2-.1 8.1-5.1 14.7-15.4 20-4.2 2.1-6.5 2.6-13.1 2.6-6.7.1-9-.3-13.8-2.6-15-7.1-26.6-27.4-26.7-46.9 0-7.5 3.3-19.9 7.1-26.5 1.7-3 5.2-7.8 7.9-10.7l4.9-5.4 8.9 2.5 8.8 2.5-.4 5.2zM325 403c3.2 3.2 2.5 6.6-1.7 8.9-1.7.8-2.9.9-4.3.1-2.5-1.3-4.3-4.7-3.4-6.3 2.9-5 6.1-6 9.4-2.7zm-62.4 22.6c-.4 1.4-.7 7.2-.7 12.7 0 9.3 1.6 18.1 4.5 24.8.6 1.3-.1 1.8-3.2 2.3-4.8.7-9.9 5.6-10.8 10.3-2.9 15.2 14.7 23.9 25.4 12.6l3.3-3.6 2.5 2.3c1.3 1.3 2.4 2.6 2.4 2.9s-2.6 1.8-5.8 3.3c-7.8 3.7-12.2 7.6-15.7 13.9-2.6 4.7-3 6.4-3 13.1 0 4.3-.2 7.8-.5 7.8s-12.2-11.7-26.5-26l-26-26.1 26.5-26.2c14.6-14.5 26.9-26.4 27.4-26.5.4-.1.5 1 .2 2.4zM419.5 463c7.1 7.1 12.7 13.1 12.4 13.2-.3.2-19.6 19.3-42.9 42.5L346.5 561v-14.3c-.1-12.2-.4-15.1-2.4-20.7-3.1-8.8-8.2-17-15.4-24.6-3.3-3.6-5.8-6.6-5.6-6.7.2-.2 2.8-1.4 5.7-2.7s5.8-3 6.4-3.7c1.8-2.2 2.6-1.5 4.3 4.3 2.7 9.5 7.1 15 15 19.2 4.5 2.4 6.1 2.7 15.5 2.7 9.5 0 11.1-.3 16.2-2.8 7.9-3.9 14.3-10.4 18-18.4 2.7-5.7 3.2-8.1 3.6-16.7.3-7.1-.1-12.1-1.2-16.9-1.8-7.6-2-9.7-.8-9.7.4 0 6.6 5.8 13.7 13zm-149.7 11.6c4.1 2.8 1.8 10.4-3.1 10.4-4.2 0-7.2-5.3-4.9-8.6.7-1.1 4.2-3.3 5.2-3.4.3 0 1.6.7 2.8 1.6zm109.7.9c3.1 3.1 3.1 4.6 0 7.5-2.1 2-3 2.2-5.2 1.4-1.7-.5-3.2-2.1-3.8-3.8-.8-2.5-.6-3.1 1.8-5.2 3.5-3 4.2-3 7.2.1zM311.8 500c5.6 2.5 14.4 11 18.6 17.9 7.3 12 10 26.9 7.3 39.7-1.9 8.7-7.1 19.4-12.5 25.4l-4.1 4.5-20.5-20.5c-11.3-11.3-20.6-20.8-20.6-21.2 0-.5 1.6-.8 3.5-.8 8.3 0 14.5-5.2 15.3-12.8.8-9.2-5.2-15.3-13.1-13.1-4.4 1.2-5.9 3-6 7.3-.1 3.9 2.5 7.6 5.5 7.6 2.9 0 2.1 1.8-1.2 2.5-6.7 1.5-14-6.7-14-15.8 0-10.3 8.7-19.4 21.7-22.7 5.1-1.2 14.9-.3 20.1 2z"></path><path d="M281.5 283.2v5.3l16.5.5 16.5.5.3 42.2.2 42.3h13v-85h33v-11h-79.5v5.2z"></path></svg></div>
    <div class="container container--xl grid">
        <div class="home-non-surgical__left">
                            <p class="eyebrow animate fade-up delay-2 in-view">Instantly enhance your beauty</p>
                                        <h2 class="uppercase animate fade-up delay-4 in-view">Injectables</h2>
                    </div>
        <div class="home-non-surgical__right">
                            <div class="text animate fade-up delay-6 in-view">
                    <p>Our injectables at Truffles provide subtle and immediate enhancements that elevate your natural beauty. From BOTOX to dermal fillers, our skilled team uses advanced techniques to deliver safe, effective treatments customized to your unique goals. Achieve refreshed, radiant results with our expertly administered injectable options. With us, you’ll seamlessly return to your day’s routine after your procedure, looking your best.</p>
                </div>
                                        <p class="cta animate fade-up delay-8 in-view"><a href="/injectables/" class="btn btn--diamond btn--inverted">
                        <span class="box-container">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                        Injectables                    </a></p>
                    </div>
    </div>
    <div class="container container--md">
        <div class="home-non-surgical__bottom grid">
                                                <div class="home-non-surgical__box animate fade-up delay-1 in-view">
                                                <a href="/injectables/botox-wrinkle-relaxers/">
                                                                                        <h3>Botox / Dysport / Daxxify</h3>
                                                                                        <img decoding="async" width="500" height="458" src="https://www.trufflesaesthetics.com/wp-content/uploads/2024/10/dermal-fillers-home1.webp" class="" alt="dermal fillers- home1" srcset="https://www.trufflesaesthetics.com/wp-content/uploads/2024/10/dermal-fillers-home1.webp 500w, https://www.trufflesaesthetics.com/wp-content/uploads/2024/10/dermal-fillers-home1-300x275.webp 300w, https://www.trufflesaesthetics.com/wp-content/uploads/2024/10/dermal-fillers-home1-460x421.webp 460w, https://www.trufflesaesthetics.com/wp-content/uploads/2024/10/dermal-fillers-home1-100x92.webp 100w" sizes="(max-width: 500px) 100vw, 500px">                                                                                </a>
                                        </div>
                                    <div class="home-non-surgical__box animate fade-up delay-2 in-view">
                                                <a href="/injectables/dermal-fillers/">
                                                                                        <h3>Dermal Fillers<br>(Allergan, Revance, Galderma)</h3>
                                                                                        <img loading="lazy" decoding="async" width="500" height="458" src="https://www.trufflesaesthetics.com/wp-content/uploads/2024/10/botox-home.webp" class="" alt="botox- home" srcset="https://www.trufflesaesthetics.com/wp-content/uploads/2024/10/botox-home.webp 500w, https://www.trufflesaesthetics.com/wp-content/uploads/2024/10/botox-home-300x275.webp 300w, https://www.trufflesaesthetics.com/wp-content/uploads/2024/10/botox-home-460x421.webp 460w, https://www.trufflesaesthetics.com/wp-content/uploads/2024/10/botox-home-100x92.webp 100w" sizes="auto, (max-width: 500px) 100vw, 500px">                                                                                </a>
                                        </div>
                                    <div class="home-non-surgical__box animate fade-up delay-3 in-view">
                                                <a href="/injectables/lip-fillers/">
                                                                                        <h3>Lip Fillers</h3>
                                                                                        <img loading="lazy" decoding="async" width="500" height="458" src="https://www.trufflesaesthetics.com/wp-content/uploads/2024/09/injectables-lip-fillers.webp" class="" alt="injectables-lip-fillers" srcset="https://www.trufflesaesthetics.com/wp-content/uploads/2024/09/injectables-lip-fillers.webp 500w, https://www.trufflesaesthetics.com/wp-content/uploads/2024/09/injectables-lip-fillers-300x275.webp 300w, https://www.trufflesaesthetics.com/wp-content/uploads/2024/09/injectables-lip-fillers-460x421.webp 460w, https://www.trufflesaesthetics.com/wp-content/uploads/2024/09/injectables-lip-fillers-100x92.webp 100w" sizes="auto, (max-width: 500px) 100vw, 500px">                                                                                </a>
                                        </div>
                                    </div>
    </div>
</section>

<!-- Section 3: Consultation -->
<section class="py-32 bg-truffle-light relative overflow-hidden">
    <div class="container mx-auto px-6 text-center space-y-12">
        <div class="max-w-3xl mx-auto space-y-8 reveal-up">
            <span class="elegant-text text-2xl text-truffle-gold">Begin Your Transformation</span>
            <h2 class="text-5xl md:text-8xl font-serif uppercase tracking-wider">Plan Your Visit</h2>
            <p class="text-truffle-dark/60 text-lg">Speak with our expert practitioners to create your bespoke aesthetic
                plan today.</p>
            <div class="pt-10 flex flex-col md:flex-row justify-center items-center gap-8">
                <a href="#"
                    class="bg-truffle-gold text-white px-12 py-5 text-[11px] font-bold tracking-[0.3em] hover:bg-truffle-dark transition-all duration-500 uppercase shadow-xl">Book
                    Consultation</a>
                <a href="tel:+"
                    class="text-truffle-dark text-[11px] font-bold tracking-[0.3em] uppercase hover:text-truffle-gold transition-colors">Call
                    678.366.4444</a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>