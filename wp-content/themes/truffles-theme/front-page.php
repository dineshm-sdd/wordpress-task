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
$banner_heading = theme_get_field('banner_heading');
$banner_description = theme_get_field('banner_description');
$shop_url = theme_get_field('shop_url');
$video = theme_get_field('video');
$poster_image = theme_get_field('poster_image');
?>

<?php get_header(); ?>
<?php if ($banner_heading || $banner_description || $shop_url || $video): ?>
    <!-- Hero Section with Background Video Placeholder -->
    <section class="hero min-h-screen flex items-center justify-center relative overflow-hidden bg-black bg-fixed">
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

get_template_part('template-parts/services/injectables');
get_template_part('template-parts/services/lasers');
get_template_part('template-parts/services/skin-face', null, $fields);
get_template_part('template-parts/services/wellness', null, $fields);
get_template_part('template-parts/sections/company-info');
?>
<?php if (get_field('show_join_club')): ?>
    <?php get_template_part('template-parts/sections/diamond-club'); ?>
<?php endif; ?>
<?php
 get_template_part(
    'template-parts/sections/schedule-a-contact',
    null,
    [
        'tagline' => $fields['tagline'] ?? '',
        'section_heading' => $fields['section_heading'] ?? '',
        'section_bg' => $fields['section_bg'] ?? '',
        'link' => $fields['link'] ?? [],
    ]
);

get_template_part('template-parts/sections/locations'); 
?>


<?php get_footer(); ?>