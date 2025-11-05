<?php

/**
 * Template Part: Home Gear5
 */
?>

<section class="home_gear5">
    <header class="home_gear_header">
        <span><?php the_field('home_gear5_header_text'); ?></span>
        <img
            src="<?php echo esc_url(get_theme_file_uri('src/icons/gear5.svg')); ?>" />
    </header>
    <div class="home_gear5_container">
        <h2><?php the_field('home_gear5_info_title'); ?></h2>
        <div class="home_gear5_cards_container">
            <?php
            $gear5 = get_field('home_gear5_cards');

            if ($gear5) {
                $ind = 0;

                foreach ($gear5 as $g5) {
                    $gear5_sub = $g5['home_gear5_cards_sub'];

            ?>
                    <div class="cards_card" data-card-index="<?php echo $ind; ?>">
                        <img src="<?php echo $g5['image']; ?>" alt="<?php echo $g5['name']; ?>" />
                        <div class="card_label">
                            <div class="card_label_wrapper">
                                <img src="<?php echo esc_url(get_theme_file_uri('src/icons/gear5partnerplatform.svg')); ?>" />
                                <div><?php echo $g5['name']; ?></div>
                            </div>
                            <span><?php echo $g5['decsription']; ?></span>
                        </div>
                        <ul>
                            <?php
                            if ($gear5_sub) {
                                foreach ($gear5_sub as $g) {
                            ?>
                                    <li>
                                        <span class="label_list_main"><?php echo $g['item_name']; ?></span>
                                        <span class="label_list_additional"><?php echo $g['item_description']; ?></span>
                                    </li>
                            <?php
                                }
                            }
                            ?>
                        </ul>
                        <button>learn more</button>
                    </div>
            <?php

                    $ind++;
                }
            }
            ?>
        </div>
    </div>

    <div class="home_gear5_lower_container">
        <img
            src="<?php the_field('frequently_image'); ?>" />
        <h2><?php the_field('frequently_title'); ?></h2>
        <div class="home_gear5_accordion">
            <?php
            $accordion = get_field('accordion');

            if ($accordion) {
                foreach ($accordion as $item) {
            ?>
                    <div class="accordion_item">
                        <span><?= $item['accordion_name']; ?></span>
                        <span class="text_opened"><?= $item['accordion_description']; ?></span>
                        <button>
                            <img
                                class="open"
                                src="<?php echo esc_url(get_theme_file_uri('src/icons/accordionopen.svg')); ?>" />
                            <img
                                class="close"
                                src="<?php echo esc_url(get_theme_file_uri('src/icons/close.svg')); ?>" />
                        </button>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
</section>