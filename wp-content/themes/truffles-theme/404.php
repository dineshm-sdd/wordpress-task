<?php get_header(); ?>

<div class="container section" style="text-align: center; padding: 150px 20px;">
    <h1 style="font-size: 72px; color: var(--color-primary);">404</h1>
    <h2 class="elegant-text">Page Not Found</h2>
    <p style="margin: 30px 0;">The page you are looking for might have been removed, had its name changed, or is
        temporarily unavailable.</p>
    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">Return Home</a>
</div>

<?php get_footer(); ?>