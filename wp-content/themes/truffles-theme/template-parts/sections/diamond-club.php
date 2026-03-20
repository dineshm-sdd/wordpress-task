<section class="join-club">
    <div class="container container--lg grid">

        <div class="join-club__left">
            <?php $img = get_field('jc_left_image'); ?>
            <?php if ($img): ?>
                <img src="<?php echo esc_url($img['url']); ?>" alt="">
            <?php endif; ?>
        </div>

        <div class="join-club__right animate fade-down delay-5">
            <?php $img = get_field('jc_right_image'); ?>
            <?php if ($img): ?>
                <img src="<?php echo esc_url($img['url']); ?>" class="right" alt="">
            <?php endif; ?>

            <?php $img = get_field('jc_card_image'); ?>
            <?php if ($img): ?>
                <img src="<?php echo esc_url($img['url']); ?>" class="card" alt="">
            <?php endif; ?>
        </div>

        <div class="join-club__content animate fade-right delay-3">

            <p class="eyebrow animate fade-up delay-2">
                <?php the_field('jc_eyebrow'); ?>
            </p>

            <h2 class="uppercase animate fade-up delay-4">
                <?php the_field('jc_title'); ?>
            </h2>

            <div class="text animate fade-up delay-4">
                <?php the_field('jc_content'); ?>
            </div>

            <?php $link = get_field('jc_button_link'); ?>

            <?php if ($link): ?>
                <p class="cta animate fade-up delay-6">
                    <a href="<?php echo esc_url($link['url']); ?>" class="btn btn--diamond">
                        <span class="box-container">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                           <?php the_field('jc_eyebrow'); ?>
                    </a>
                </p>
            <?php endif; ?>

        </div>

    </div>
</section>