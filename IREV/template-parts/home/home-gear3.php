<?php

/**
 * Template Part: Home Gear3
 */

$gear3 = get_field('home_gear3_clients');
?>

<section class="home_gear3">
    <header class="home_gear_header">
        <span><?php the_field('home_gear3_header_text'); ?></span>
        <img
            src="<?php echo esc_url(get_theme_file_uri('src/icons/gear3.svg')); ?>" />
    </header>
    <div class="home_gear3_container">
        <h2><?php the_field('home_gear3_info_title'); ?></h2>
        <img class="home_gear3_background" src="<?php echo esc_url(get_theme_file_uri('src/icons/gear3back.svg')); ?>" />
        <div class="home_gear3_clients">
            <div class="home_gear3_clients_avatar">
                <?php
                if ($gear3) {
                    $i = 1;

                    foreach ($gear3 as $g3_1) {
                ?>
                        <div class="avatar-item">
                            <button data-trigger="client<?php echo $i; ?>">
                                <img src="<?php echo $g3_1['image_avatar']; ?>" alt="<?php echo $g3_1['name']; ?>" />
                            </button>
                            <div class="tooltip"><?php echo $g3_1['name']; ?></div>
                        </div>
                <?php

                        $i++;
                    }
                }
                ?>
            </div>
        </div>

        <div class="home_gear3_reviews">
            <?php
            if ($gear3) {
                $k = 1;

                foreach ($gear3 as $g3_2) {
                    ?>
                    <div class="home_gear3_reviews_review" data-client="client<?php echo $k; ?>">
                        <span><?php echo $g3_2['text']; ?></span>
                        <div class="client">
                            <img src="<?php echo $g3_2['image_avatar']; ?>" alt="<?php echo $g3_2['name']; ?>" />
                            <div class="client_info">
                                <span class="client_name"><?php echo $g3_2['name']; ?></span>
                                <span class="client_additional"><?php echo $g3_2['company']; ?></span>
                            </div>
                        </div>
                    </div>
                    <?php

                    $k++;
                }
            }
            ?>
        </div>
    </div>

    <div class="home_gear3_lower_container">
        <h2>PROVEN ON THE TRACK</h2>
        <img class="back" src="<?php echo esc_url(get_theme_file_uri('src/icons/gear3back2.svg')); ?>" />
        <div class="dashed_vertical"></div>
        <div class="dashed_horizontal"></div>
        <div class="lower_wrapper">
            <div class="home_gear3_lower_left">
                <div class="dashed_vertical"></div>
                <div class="label">
                    <img src="<?php echo esc_url(get_theme_file_uri('src/icons/playpartnersicon.svg')); ?>" />
                    <div>PLAY PARTNERS</div>
                </div>
                <span>Bigger, faster, stronger – solutions for a modern business</span>
                <div class="cases_wraper">
                    <div class="case">
                        <div class="dashed_vertical"></div>
                        <div class="case_label">
                            <img src="<?php echo esc_url(get_theme_file_uri('src/icons/ftds.svg')); ?>" />
                            <span>FTDS</span>
                        </div>
                        <span>
                            x3.5 increase in FTDs in 6 months
                        </span>
                    </div>

                    <div class="case">
                        <div class="dashed_vertical"></div>
                        <div class="case_label">
                            <img src="<?php echo esc_url(get_theme_file_uri('src/icons/CR.svg')); ?>" />
                            <span>CR</span>
                        </div>
                        <span>
                            x6 times CR increased
                        </span>
                    </div>

                    <div class="case">
                        <div class="dashed_vertical"></div>
                        <div class="case_label">
                            <img src="<?php echo esc_url(get_theme_file_uri('src/icons/geos.svg')); ?>" />
                            <span>geos</span>
                        </div>
                        <span>
                            150% increased in GEOS
                        </span>
                    </div>
                </div>
                <button>read full case</button>
            </div>
            <div class="home_gear3_lower_right">
                <div class="dashed_vertical"></div>
                <div class="label">
                    <img src="<?php echo esc_url(get_theme_file_uri('src/icons/playpartnersicon.svg')); ?>" />
                    <div>PLAY PARTNERS</div>
                </div>
                <span>IGaming partnership launched in heaven</span>
            </div>
        </div>

        <div class="right_bottom">
            <div class="right_cases_wrapper">
                <div class="case">
                    <div class="dashed_vertical"></div>
                    <div class="case_label">
                        <span>750 %</span>
                    </div>
                    <span>
                        reduction in onboarding time
                    </span>
                </div>

                <div class="case">
                    <div class="dashed_vertical"></div>
                    <div class="case_label">
                        <span>$ 1-3 MLN</span>
                    </div>
                    <span>
                        discrepancy losses prevented
                    </span>
                </div>

                <div class="case">
                    <div class="dashed_vertical"></div>
                    <div class="case_label">
                        <span>20 +</span>
                    </div>
                    <span>
                        operators covered
                    </span>
                </div>
            </div>
            <button>read full case</button>
        </div>

    </div>
</section>