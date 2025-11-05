<?php

/**
 * Template Part: Home Represent
 */
?>

<section class="home_represent">
    <div class="home_represent_upperWrapper">
        <div class="home_represent_counter">
            <span class="home_represent_counter_timer"><?php the_field('home_represent_counter_timer'); ?></span>
            <img
                class="home_represent_counter_red"
                src="<?php echo esc_url(get_theme_file_uri('src/icons/dot.svg')); ?>" />
            <img
                class="home_represent_counter_yellow"
                src="<?php echo esc_url(get_theme_file_uri('src/icons/yellowDot.svg')); ?>" />
            <img
                class="home_represent_counter_green"
                src="<?php echo esc_url(get_theme_file_uri('src/icons/greenDot.svg')); ?>" />
            <span class="home_represent_counter_go">
                let`s Go!
            </span>
        </div>
        <div class="home_represent_general">
            <h1 class="home_represent_general_slogan">
                <?php the_field('home_represent_general_slogan'); ?>
            </h1>
            <div class="home_represent_form_container">
                <form class="home_represent_form">
                    <input
                        type="email"
                        placeholder="Enter e-mail"
                        class="home_represent_form_container_input" />
                    <button
                        class="home_represent_form_container_button"
                        type="submit">
                        test-drive
                    </button>
                </form>
                <span>
                    [Only 5 slots left this month]
                </span>
            </div>
        </div>
    </div>
    <div class="home_represent_rate">
        <div class="home_represent_rate_avatars">
            <img
                src="<?php echo esc_url(get_theme_file_uri('src/icons/avatar1.svg')); ?>" />
            <img
                src="<?php echo esc_url(get_theme_file_uri('src/icons/avatar2.svg')); ?>" />
            <img
                src="<?php echo esc_url(get_theme_file_uri('src/icons/avatar3.svg')); ?>" />
            <img
                src="<?php echo esc_url(get_theme_file_uri('src/icons/avatar4.svg')); ?>" />
            <img
                src="<?php echo esc_url(get_theme_file_uri('src/icons/avatar5.svg')); ?>" />
            <img
                src="<?php echo esc_url(get_theme_file_uri('src/icons/avatar6.svg')); ?>" />
        </div>
        <img
            class="home_represent_rate_rating"
            src="<?php echo esc_url(get_theme_file_uri('src/icons/stars.svg')); ?>" />
        <span>
            <?php the_field('home_represent_rate_avatars_text'); ?>
        </span>
    </div>
    <div class="home_represent_lowerWrapper">
        <span class="home_represent_lowerWrapper_text">
            <?php the_field('home_represent_lowerWrapper_text'); ?>
        </span>
        <div class="home_represent_lowerWrapper_video">
            <div class="video_cont">
                <video width="100%">
                    <source src="<?php the_field('video_player'); ?>" type="video/mp4">
                </video>
                <img src="<?php echo esc_url(get_theme_file_uri('src/icons/playbutton.svg')); ?>" alt="play" />
            </div>
            <div class="video_player">
                <span><?php the_field('video_player_timer'); ?></span>
                <button><img src="<?php echo esc_url(get_theme_file_uri('src/icons/play.svg')); ?>" /></button>
            </div>
        </div>
    </div>
    <img
        class="home_represent_backgroundImg"
        src="<?php echo esc_url(get_theme_file_uri('src/icons/gradientGlobes.svg')); ?>"
        alt="backgroundimage" />
</section>