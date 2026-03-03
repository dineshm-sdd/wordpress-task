<aside id="secondary" class="widget-area"
    style="padding: 20px; background: var(--color-light); border: 1px solid #eee;">
    <?php if (is_active_sidebar('main-sidebar')): ?>
        <?php dynamic_sidebar('main-sidebar'); ?>
    <?php else: ?>
        <!-- Default widgets if sidebar is empty -->
        <section class="widget">
            <h3 class="widget-title" style="font-size: 16px; margin-bottom: 15px;">Search</h3>
            <?php get_search_form(); ?>
        </section>

        <section class="widget" style="margin-top: 30px;">
            <h3 class="widget-title" style="font-size: 16px; margin-bottom: 15px;">Archives</h3>
            <ul>
                <?php wp_get_archives(array('type' => 'monthly')); ?>
            </ul>
        </section>
    <?php endif; ?>
</aside>