<?php
$opts = get_option('anime_theme_options', []);
$footer_logo = $opts['footer_logo_url'] ?? '';
$footer_message = $opts['footer_message'] ?? 'Disfruta de los mejores animes en línea.';
$copyright_text = $opts['footer_copyright_text'] ?? get_bloginfo('name');
?>

<footer class="site-footer">
    <div class="container">
        <div class="footer-simple">
            <div class="footer-logo">
                <?php if (!empty($footer_logo)) : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="Ir a inicio">
                        <img src="<?php echo esc_url($footer_logo); ?>" 
                             alt="<?php bloginfo('name'); ?>" 
                             width="120" 
                             height="40"
                             loading="lazy"
                             decoding="async">
                    </a>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>">
                        <span><?php bloginfo('name'); ?></span>
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="footer-content-inline">
                <?php if (!empty($footer_message)) : ?>
                    <span class="footer-message"><?php echo esc_html($footer_message); ?></span>
                    <span class="separator" aria-hidden="true">•</span>
                <?php endif; ?>
                <span class="footer-copyright">&copy; <?php echo date('Y'); ?> <?php echo esc_html($copyright_text); ?></span>
            </div>
            
            <?php if (has_nav_menu('footer')) : ?>
                <nav class="footer-menu-wrapper" aria-label="Menú legal">
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer',
                        'container' => false,
                        'menu_class' => 'footer-menu-inline',
                        'items_wrap' => '<ul class="%2$s">%3$s</ul>',
                        'depth' => 1,
                        'fallback_cb' => false,
                    ]);
                    ?>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
