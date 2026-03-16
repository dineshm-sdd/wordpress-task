<?php
function render_elementor_template_by_slug( $slug ) {

    $template = get_page_by_path( $slug, OBJECT, 'elementor_library' );
    //  $template_id = get_option('top_banner_template');

    if ( $template ) {
        echo \Elementor\Plugin::instance()
            ->frontend
            ->get_builder_content_for_display( $template->ID );
    }

   
    // if ( $template_id ) {
    //     echo \Elementor\Plugin::instance()
    //         ->frontend
    //         ->get_builder_content_for_display( $template_id );
    // }
}