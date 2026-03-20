<?php

$fields = $args ?: [];

$tagline = $fields['tagline'] ?? '';
$section_heading = $fields['section_heading'] ?? '';
$section_bg = $fields['section_bg'] ?? '';
$link = $fields['link'] ?? [];

$section_bg_url = is_array($section_bg) ? $section_bg['url'] : $section_bg;
?>

<section class="schedule-consultation schedule-consultation--default relative bg-cover bg-center bg-fixed" style="background-image:url('<?php echo esc_url($section_bg_url); ?>');">
    <div class="container">

        <?php if ($tagline): ?>
            <p class="eyebrow"><?php echo esc_html($tagline); ?></p>
        <?php endif; ?>

            <?php if (!empty($link['url'])): ?>
                <a href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target'] ?? '_self'); ?>">
            <?php endif; ?>

                <?php echo wp_kses_post($section_heading); ?>

            <?php if (!empty($link['url'])): ?>
                </a>
            <?php endif; ?>

    </div>
</section>