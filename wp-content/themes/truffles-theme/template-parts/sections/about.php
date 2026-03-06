<?php

$fields = $args ?: [];

$about_eyebrow = $fields['about_eyebrow'] ?? truffles_get_field('about_eyebrow') ?: '';
$heading = $fields['about_heading'] ?? truffles_get_field('about_heading') ?: '';
$left_image = $fields['about_left_image'] ?? truffles_get_field('about_left_image') ?: '';
$desc = $fields['about_description'] ?? truffles_get_field('about_description') ?: '';
$desc2 = $fields['about_description_2'] ?? truffles_get_field('about_description_2') ?: '';
$logo = $fields['herscan_logo'] ?? truffles_get_field('herscan_logo') ?: '';
$btn_text = $fields['button_text'] ?? truffles_get_field('button_text') ?: '';
$btn_link = $fields['about_button_link'] ?? truffles_get_field('about_button_link') ?: '';

// Fallback for button text if using ACF Link field
if (!$btn_text && is_array($btn_link) && !empty($btn_link['title'])) {
    $btn_text = $btn_link['title'];
}
$right_image = $fields['about_right_image'] ?? truffles_get_field('about_right_image') ?: '';

// Helper to get image URL whether ACF returns array or string
$get_img_url = function ($img) {
    if (is_array($img))
        return $img['url'] ?? '';
    return is_string($img) ? $img : '';
};

$get_img_alt = function ($img) {
    if (is_array($img))
        return $img['alt'] ?? '';
    return '';
};
?>

<section id="procedure-cost" class="procedure-cost home">
    <div class="container container--full">
        <div class="procedure-cost__left">
            <div class="title">
                <?php if (!empty($about_eyebrow)): ?>
                    <p class="eyebrow animate fade-up delay-2"><?php echo esc_html($about_eyebrow); ?></p>
                <?php endif; ?>

                <?php if ($heading): ?>
                    <h2 class="uppercase animate fade-up delay-4">
                        <?php echo esc_html($heading); ?>
                    </h2>
                <?php endif; ?>
            </div>

            <?php
            $left_img_url = $get_img_url($left_image);
            if ($left_img_url):
                ?>
                <img src="<?php echo esc_url($left_img_url); ?>" alt="<?php echo esc_attr($get_img_alt($left_image)); ?>"
                    class="animate fade-left delay-6 ">
            <?php endif; ?>

        </div>


        <div class="procedure-cost__mid">

            <div class="content animate fade-up delay-6">
                <?php if ($desc): ?>
                    <?php echo wp_kses_post($desc); ?>
                <?php endif; ?>

                <?php
                $logo_url = $get_img_url($logo);
                if ($logo_url):
                    ?>
                    <hr>
                    <p>
                        <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($get_img_alt($logo)); ?>"
                            style="width:100%;max-width:250px;padding-top:25px;">
                    </p>
                <?php endif; ?>

                <?php if ($desc2): ?>
                    <?php echo wp_kses_post($desc2); ?>
                <?php endif; ?>
            </div>

            <?php
            $link_url = is_array($btn_link) ? ($btn_link['url'] ?? '') : (is_string($btn_link) ? $btn_link : '');
            if ($link_url && $btn_text):
                ?>
                <p class="animate fade-up delay-8">
                    <a href="<?php echo esc_url($link_url); ?>" class="btn btn--diamond hover:bg-[transparent]">
                        <span class="box-container">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                        <?php echo esc_html($btn_text); ?>
                    </a>
                </p>
            <?php endif; ?>
        </div>

        <div class="procedure-cost__right">
            <?php
            $right_img_url = $get_img_url($right_image);
            if ($right_img_url):
                ?>
                <img src="<?php echo esc_url($right_img_url); ?>" alt="<?php echo esc_attr($get_img_alt($right_image)); ?>">
            <?php endif; ?>
        </div>
    </div>
</section>