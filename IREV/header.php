<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <header class="header">
        <div class="header_wrapper">
            <div>
                <img class="header_logo" src="<?php echo esc_url(get_theme_file_uri('src/icons/logo.svg')); ?>"
                    alt="irev logo" />
            </div>
            <nav class="header_nav">
                <?php
                $walker = new Irev_Header_Walker([
                    'mini'     => get_theme_file_uri('src/icons/miniArrow.svg'),
                    'selected' => get_theme_file_uri('src/icons/arrowSelected.svg'),
                ]);

                wp_nav_menu([
                    'theme_location' => 'header',
                    'container' => false,
                    'items_wrap' => '<div class="header_menu">%3$s</div>',
                    'depth' => 2,
                    'walker' => $walker,
                    'fallback_cb' => '__return_false',
                ]);

                echo $walker->render_dropdown_container();
                ?>
            </nav>
            <button class="header_signIn">
                Sign In
            </button>
            <button class="header_hamburger">
                <img src="<?php echo esc_url(get_theme_file_uri('src/icons/hamburgerIcon.svg')); ?>"
                    alt="hamburger" />
            </button>
        </div>
    </header>