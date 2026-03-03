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

<?php get_header(); ?>

<!-- Hero Section with Background Video Placeholder -->
<section class="hero min-h-screen flex items-center justify-center relative overflow-hidden bg-black">
    <div class="absolute inset-0 z-0">
        <!-- In a real scenario, this would be a video tag. Using a dark placeholder for now -->
        <div class="w-full h-full bg-[#1A1A1A] opacity-60"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-transparent to-black/40"></div>
    </div>

    <div class="hero-content relative z-10 text-center text-white px-6 max-w-5xl space-y-8">
        <span class="elegant-text text-xl md:text-3xl block reveal-up active">Advanced Aesthetics & Wellness</span>
        <h1
            class="text-5xl md:text-8xl lg:text-9xl font-serif tracking-[0.1em] leading-tight reveal-up active delay-300">
            YOUR BEAUTY<br><i class="italic">Deserves the Best</i>
        </h1>
        <div class="flex justify-center pt-8 reveal-up active delay-500">
            <a href="#services"
                class="group flex items-center space-x-4 border-b border-truffle-gold pb-2 hover:border-white transition-all duration-300">
                <span class="text-[10px] font-bold tracking-[0.4em] uppercase">Explore Treatments</span>
                <span class="w-8 h-[1px] bg-truffle-gold group-hover:w-12 transition-all duration-300"></span>
            </a>
        </div>
    </div>
</section>


<section id="procedure-cost-eede955a" class="procedure-cost home">
    <div class="container container--full w-100 d-flex position-relative">
        <div class="procedure-cost__left">
            <div class="title">
                <p class="eyebrow animate fade-up delay-2 in-view text-xl">About Truffles Aesthetics</p>
                <h2 class="uppercase animate fade-up delay-4 in-view text-[50px]">Experience transformative, non-surgical facial rejuvenation.</h2>
            </div>
            <figure class="w-full h-auto object-contain ">
                <img src="https://www.trufflesaesthetics.com/wp-content/uploads/2025/03/MrktMade_Truffles-7.jpg" class="animate fade-left delay-6 in-view img-responsive img-fluid w-auto h-auto" alt="MrktMade_Truffles-7">
            </figure>                        
                        
        </div>

        <div class="procedure-cost__mid">
            <div class="content animate fade-up delay-6 in-view">
                <p>At Truffles Aesthetics, we place your beauty and confidence at the forefront of everything we do. Our mission is to craft a personalized treatment plan that aligns seamlessly with your aesthetic goals, ensuring you look and feel your absolute best.</p>
                <p>Our dedicated team has meticulously curated the most advanced non-surgical treatments available, offering a catalog of safe, highly effective options designed for comprehensive facial rejuvenation. Here, innovation and the future of our industry meet expertise to deliver results that celebrate your unique beauty.</p>
                <hr>
                <p>
                    <img decoding="async" class="aligncenter" style="width: 100%; max-width: 250px; padding-top: 25px;" src="/wp-content/uploads/2025/07/HerScan-Logo.webp"><br>
                    Truffles Aesthetics is proud to partner with HerScan to provide advanced ultrasound breast screenings for our patients. Stay connected through our email newsletter and social media to be the first to know about our upcoming screening dates.
                </p>
            </div>
            <p class="animate fade-up delay-8 in-view">
                <a href="/about/" class="btn btn--diamond">
                    <span class="box-container">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                    About the Practice                    
                </a>
            </p>
        </div>
        
        <div class="procedure-cost__right">
          <img decoding="async" width="450" height="562" src="https://www.trufflesaesthetics.com/wp-content/uploads/2024/09/about-background.webp" class="animate fade-right delay-8 in-view" alt="about-background" srcset="https://www.trufflesaesthetics.com/wp-content/uploads/2024/09/about-background.webp 450w, https://www.trufflesaesthetics.com/wp-content/uploads/2024/09/about-background-240x300.webp 240w, https://www.trufflesaesthetics.com/wp-content/uploads/2024/09/about-background-100x125.webp 100w" sizes="(max-width: 450px) 100vw, 450px">
        </div>
    </div>
</section>

<!-- Section 2: Scored / Services (Dark Section) -->
<section id="services" class="py-32 bg-truffle-black text-white relative">
    <div class="container mx-auto px-6">
        <div class="flex flex-col lg:flex-row justify-between items-end mb-24 gap-8">
            <div class="space-y-4 reveal-up">
                <h4 class="text-[10px] tracking-[0.4em] font-bold text-truffle-gold uppercase">Treatments</h4>
                <h2 class="text-4xl md:text-7xl font-serif text-white uppercase italic">Curated Excellence</h2>
            </div>
            <div class="reveal-up">
                <p class="text-[11px] font-bold tracking-[0.2em] opacity-40 uppercase max-w-xs">Explore our
                    comprehensive range of clinical and wellness procedures.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-1 transform lg:translate-y-12">

<?php
$services = new WP_Query(array(
    'post_type' => 'service',
    'posts_per_page' => 4,
    'order' => 'ASC'
));

if ($services->have_posts()) :
    while ($services->have_posts()) : $services->the_post();
?>

    <div class="group relative aspect-[3/4] overflow-hidden reveal-up">

        <div class="absolute inset-0 bg-gradient-to-t from-truffle-black via-transparent to-transparent z-10 opacity-60 group-hover:opacity-80 transition-opacity"></div>

        <?php if (has_post_thumbnail()) : ?>
            <img
                src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>"
                alt="<?php the_title(); ?>"
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
        <?php endif; ?>

        <div class="absolute inset-0 z-20 p-10 flex flex-col justify-end">

            <h3 class="text-2xl font-serif text-white mb-4 group-hover:-translate-y-2 transition-transform duration-500 uppercase italic">
                <?php the_title(); ?>
            </h3>

            <a href="<?php the_permalink(); ?>"
               class="text-[9px] font-bold tracking-[0.4em] uppercase text-truffle-gold opacity-0 group-hover:opacity-100 transition-all duration-500 -translate-y-4 group-hover:translate-y-0">
               Learn More
            </a>

        </div>
    </div>

<?php
    endwhile;
    wp_reset_postdata();
endif;
?>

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