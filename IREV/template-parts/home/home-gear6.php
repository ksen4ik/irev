<?php

/**
 * Template Part: Home Gear6
 */
?>

<section class="home_gear6">
    <header class="home_gear_header">
        <span><?php the_field('home_gear6_header_text'); ?></span>
        <img
            src="<?php echo esc_url(get_theme_file_uri('src/icons/gear6.svg')); ?>" />
    </header>
    <div class="home_gear6_container">
        <h2><?php the_field('home_gear6_info_title'); ?></h2>
        <button class="open_modal">RAVE UP</button>
        <img
            src="<?php echo esc_url(get_theme_file_uri('src/icons/gear6back.svg')); ?>" />
    </div>
</section>