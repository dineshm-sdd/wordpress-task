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