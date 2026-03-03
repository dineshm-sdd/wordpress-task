
<?php

class Truffles_Walker_Nav_Menu extends Walker_Nav_Menu {

    // Start Submenu
    function start_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '<div class="submenu-container">';
        $output .= '<div class="submenu submenu--first-level">';
        $output .= '<ul>';
    }

    // End Submenu
    function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '</ul></div></div>';
    }

    // Start Menu Item
    function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {

        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);

        $class_names = ' class="' . implode(' ', $classes);
        if($has_children){
            $class_names .= ' has-submenu';
        }
        $class_names .= '"';

        $output .= '<li' . $class_names . '>';

        $attributes  = ! empty( $item->url ) ? ' href="' . esc_attr( $item->url ) . '"' : '';
        $attributes .= $item->target ? ' target="'.esc_attr($item->target).'"' : '';
        $attributes .= $item->xfn ? ' rel="'.esc_attr($item->xfn).'"' : '';

        $item_output  = '<a'. $attributes .'>';
        $item_output .= esc_html( $item->title );
        $item_output .= '</a>';

        $output .= $item_output;
    }

    function end_el( &$output, $item, $depth = 0, $args = null ) {
        $output .= '</li>';
    }
}

?>