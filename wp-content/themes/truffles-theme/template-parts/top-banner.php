<?php
$eyebrow = truffles_get_field('hero_eyebrow');
$title = truffles_get_field('hero_title') ?: get_the_title();
$bg = truffles_get_field('hero_bg');
$bg_mobile = truffles_get_field('hero_bg_mobile');
$video = truffles_get_field('hero_video');
?>

<?php if ($bg): ?>

    <section class="hero hero--overlay hero--animation hero--sub hero--image bg-fixed" style="
        --bg-image: url(<?php echo esc_url($bg); ?>);
        --bg-image-mobile: url(<?php echo esc_url($bg_mobile ?: $bg); ?>);
        --overlay-opacity: 0.3;
    ">

        <div class="hero__container container">
            <div class="hero__container__content">

                <?php if ($eyebrow): ?>
                    <p class="hero__eyebrow eyebrow animate fade-up">
                        <?php echo esc_html($eyebrow); ?>
                    </p>
                <?php endif; ?>

                <h1 class="hero__title uppercase animate fade-up delay-2">
                    <?php echo esc_html($title); ?>
                </h1>

            </div>
        </div>

        <?php if ($video): ?>
            <video autoplay loop muted playsinline preload>
                <source src="<?php echo esc_url($video['url']); ?>" type="<?php echo esc_attr($video['mime_type']); ?>">
            </video>
        <?php endif; ?>

    </section>

<?php endif; ?>