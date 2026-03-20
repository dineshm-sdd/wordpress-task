<?php get_header(); ?>

<?php if (have_posts()): while (have_posts()):
    the_post(); 
    $is_elementor = class_exists('\Elementor\Plugin') 
            && \Elementor\Plugin::$instance->db->is_built_with_elementor(get_the_ID());
?>

<?php if ($is_elementor): ?>

        <!-- Elementor Full Content -->
        <?php the_content(); ?>

    <?php else: ?>
        
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <section class="post-hero pt-40 pb-24 bg-truffle-black text-white text-center relative overflow-hidden">
            <div class="container mx-auto px-6 relative z-10">
                <span class="elegant-text text-xl text-truffle-gold block mb-4 reveal-up active">
                    <?php echo get_the_date(); ?>
                </span>
                <h1 class="text-4xl md:text-7xl font-serif italic mb-6 reveal-up active uppercase">
                    <?php the_title(); ?>
                </h1>
                <div
                    class="post-meta text-[10px] font-bold tracking-[0.3em] text-white/40 uppercase reveal-up active delay-300">
                    BY <?php the_author(); ?> <span class="mx-3">|</span> <?php the_category(', '); ?>
                </div>
            </div>
            <!-- Watermark -->
            <div
                class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 opacity-[0.03] pointer-events-none z-0">
                <span
                    class="text-[20vw] font-serif font-bold uppercase leading-none"><?php echo substr(get_the_title(), 0, 1); ?></span>
            </div>
        </section>

        <div class="container mx-auto px-6 py-24">
            <div class="max-w-4xl mx-auto reveal-up">
                <?php if (has_post_thumbnail()): ?>
                    <div class="aspect-video mb-16 overflow-hidden">
                        <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover']); ?>
                    </div>
                <?php endif; ?>

                <div class="prose prose-lg lg:prose-xl prose-stone">
                    <?php the_content(); ?>
                </div>

                <div class="mt-16 pt-8 border-t border-truffle-dark/10">
                    <?php the_tags('<span class="text-[10px] font-bold tracking-[0.3em] text-truffle-gold uppercase mr-4">TAGS:</span> ', ', ', ''); ?>
                </div>
            </div>
        </div>
    </article>
    <?php endif; ?>
<?php
        
endwhile; 
endif;
?>


<?php
// Run this OUTSIDE loop but define condition safely
$is_elementor = class_exists('\Elementor\Plugin') 
    && is_singular()
    && \Elementor\Plugin::$instance->db->is_built_with_elementor(get_the_ID());

if (!$is_elementor):

    $fields = theme_front_fields();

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

endif;
?>

<?php get_footer(); ?>