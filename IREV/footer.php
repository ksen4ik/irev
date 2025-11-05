<?php wp_footer(); ?>
<footer>
    <div class="footer_wrapper">
        <section class="footer_nav">
            <?php
            wp_nav_menu([
                'theme_location' => 'footer_nav',
                'container' => 'section',
                'container_class' => 'footer_nav',
                'items_wrap' => '%3$s',
                'depth' => 2,
                'fallback_cb' => '__return_empty_string',
                'walker' => new Footer_Columns_Walker(),
            ]);
            ?>
        </section>
        <div class="footer_lower">
            <span class="footer_lower_copyrighting">
                Copyrighting © 2025 IREV. All rights reserved.
            </span>
            <div>
                <?php
                if (get_field('linkedin', 'options')) {
                    echo '<a href="' . get_field('linkedin', 'options') . '">LINKEDIN, </a>';
                }
                if (get_field('facebook', 'options')) {
                    echo '<a href="' . get_field('facebook', 'options') . '">FACEBOOK, </a>';
                }
                if (get_field('instagram', 'options')) {
                    echo '<a href="' . get_field('instagram', 'options') . '">INSTAGRAM, </a>';
                }
                if (get_field('x', 'options')) {
                    echo '<a href="' . get_field('x', 'options') . '">X</a>';
                }
                ?>
            </div>
        </div>
        <img class="footer_logo" src="<?php echo esc_url(get_theme_file_uri('src/icons/IREV.svg')); ?>"
        alt="irev" />
    </div>
</footer>
</body>
</html>