<?php 
$bg = get_the_post_thumbnail_url(get_the_ID(), 'full') ?: '';
?>

<section 
class="home_company_info relative bg-cover bg-center bg-fixed"
style="background-image:url('<?php echo esc_url($bg); ?>');">

    <div class="absolute inset-0 bg-black/30 backdrop-blur-sm"></div>

    <div class="container grid relative z-10">
        <div class="text-center mx-auto flex items-center justify-center py-40 flex-col">

            <div class="logo animate fade-up">
                <?php the_custom_logo(); ?>
            </div>

            <h2 class="uppercase animate fade-up delay-2 text-white">
                <?php bloginfo('name'); ?>
            </h2>

             <p class="eyebrow animate fade-up delay-2 text-white">
                <?php bloginfo('description'); ?>
            </p>

        </div>
    </div>

</section>