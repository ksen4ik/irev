<?php
require_once get_template_directory() . '/inc/assets.php';

add_action('after_setup_theme', function () {
    register_nav_menus([
        'header' => __('Header menu', 'irev'),
    ]);
});

class Irev_Header_Walker extends Walker_Nav_Menu {
    private array $icons;
    private string $current_parent_slug = '';
    private array $dropdowns = [];

    public function __construct(array $icons = [])
    {
        $this->icons = $icons;
    }

    public function start_lvl( &$output, $depth = 0, $args = null ) {}
    public function end_lvl( &$output, $depth = 0, $args = null ) {}

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $title = apply_filters('the_title', $item->title, $item->ID);
        $url   = !empty($item->url) ? $item->url : '#';
        $has_children = in_array('menu-item-has-children', (array)$item->classes, true);

        if ($depth === 0) {
            $slug = sanitize_title($item->post_name ?: $title) . '-' . $item->ID;
            $this->current_parent_slug = $slug;

            $data = $has_children ? ' data-dropdown-trigger="'. esc_attr($slug) . '"' : '';
            $output .= '<div class="header_menu_item"'. $data .'>';
            $output .= '<div class="header_menu_item_inner">';

            if ($has_children) {
                $output .= '<button type="button">'. esc_html($title) .'</button>';

                if (!empty($this->icons['mini'])) {
                    $output .= '<img src="'. esc_url($this->icons['mini']) .'" alt="arrow" class="header_menu_item_arrow_unselected" />';
                }
                if (!empty($this->icons['selected'])) {
                    $output .= '<img src="'. esc_url($this->icons['selected']) .'" alt="arrow" class="header_menu_item_arrow_selected" />';
                }
            } else {
                $output .= '<a href="'. esc_url($url) .'"><span>'. esc_html($title) .'</span></a>';
            }

            $output .= '</div></div>';
        } else {
            $slug = $this->current_parent_slug;
            if (!isset($this->dropdowns[$slug])) {
                $this->dropdowns[$slug] = [];
            }
            $this->dropdowns[$slug][] = [
                'title' => wp_strip_all_tags($title),
                'url' => $url,
            ];
        }
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {}

    public function render_dropdown_container(): string
    {
        if (empty($this->dropdowns)) {
            return '<div class="nav_dropdown_container"></div>';
        }

        $html = '<div class="nav_dropdown_container">';
        foreach ($this->dropdowns as $slug => $items) {
            $html .= '<div class="nav_dropdown" data-dropdown-content="'. esc_attr($slug) .'">';
            foreach ($items as $it) {
                $html .= '<a href="'. esc_url($it['url']) .'">'. esc_html($it['title']) .'</a>';
            }
            $html .= '</div>';
        }
        $html .= '</div>';

        return $html;
    }
}


add_action('after_setup_theme', function () {
    register_nav_menus([
        'footer_nav' => 'Footer navigation',
    ]);
});

class Footer_Columns_Walker extends Walker_Nav_Menu
{

    public function start_lvl(&$output, $depth = 0, $args = null)
    {
        if ($depth === 0) {
            $output .= '<ul class="footer_nav_list_list">';
        } else {
            $output .= '<ul>';
        }
    }

    public function end_lvl(&$output, $depth = 0, $args = null)
    {
        $output .= '</ul>';
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $title = esc_html($item->title);
        $url   = isset($item->url) ? esc_url($item->url) : '';

        if ($depth === 0) {
            $output .= '<div class="footer_nav_list">';
            $output .= '<span class="footer_nav_list_title">' . $title . '</span>';
        } else {
            $output .= '<li>';
            if (!empty($url) && $url !== '#') {
                $output .= '<a href="' . $url . '">';
                $output .= $title;
                $output .= '</a>';
            } else {
                $output .= '<a>' . $title . '</a>';
            }
        }
    }

    public function end_el(&$output, $item, $depth = 0, $args = null)
    {
        if ($depth === 0) {
            $output .= '</div>';
        } else {
            $output .= '</li>';
        }
    }
}



add_filter('upload_mimes', function ($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
});

add_filter('wpcf7_autop_or_not', '__return_false');
add_filter('wpcf7_form_elements', function ($content) {
    $content = preg_replace('/(size|rows|cols)="\d+"/i', '', $content);
    return $content;
});