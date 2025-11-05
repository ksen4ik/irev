<?php

/**
 * Template Part: Home Gear1
 */
?>

<section class="home_gear1">
    <header class="home_gear_header">
        <span><?php the_field('home_gear1_header_text'); ?></span>
        <img src="<?php echo esc_url(get_theme_file_uri('src/icons/gear1.svg')); ?>" />
    </header>
    <div class="home_gear1_wrapper">
        <?php
        $gear1 = get_field('home_gear1_info_container');

        if ($gear1) {
            $index = 1;

            foreach ($gear1 as $g1) {
                ?>
                <div class="home_gear1_info_container" data-section="<?php echo $index; ?>">
                    <span class="home_gear1_info_label"><?php echo $g1['home_gear1_info_label']; ?></span>
                    <div class="home_gear1_info_text_container">
                        <h2><?php echo $g1['home_gear1_info_title']; ?></h2>
                        <span class="home_gear1_info_text_container_text">
                            <?php echo $g1['home_gear1_info_text_container_text']; ?>
                        </span>
                    </div>
                </div>
                <?php

                $index++;
            }
        }
        ?>
    </div>
</section>