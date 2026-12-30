<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Use local styles for the canvas, including when WordPress isolates it in an iframe. */
function tl_theme_block_editor_settings( $settings, $context ) {
    if ( isset( $context->post ) ) {
        $settings['styles'][] = array( 'css' => 'body{' . tl_theme_accent_properties() . '}' );
    }
    return $settings;
}
add_filter( 'block_editor_settings_all', 'tl_theme_block_editor_settings', 10, 2 );

/** All layouts remain ordinary editable core blocks after a theme switch. */
function tl_theme_register_blocks() {
    $styles = array(
        'core/paragraph' => array( 'quiet-gazette-lead', __( 'Story lead', 'quiet-gazette' ) ),
        'core/quote'     => array( 'quiet-gazette-voice', __( 'Interview', 'quiet-gazette' ) ),
        'core/group'     => array( 'quiet-gazette-brief', __( 'News brief', 'quiet-gazette' ) ),
        'core/table'     => array( 'quiet-gazette-schedule', __( 'Timetable', 'quiet-gazette' ) ),
    );
    foreach ( $styles as $block => $style ) {
        register_block_style( $block, array( 'name' => $style[0], 'label' => $style[1] ) );
    }

    register_block_pattern_category( 'quiet-gazette', array( 'label' => __( 'Quiet Gazette', 'quiet-gazette' ) ) );

    register_block_pattern(
        'quiet-gazette/news-brief',
        array(
            'title'      => __( 'News in brief', 'quiet-gazette' ),
            'categories' => array( 'quiet-gazette' ),
            'content'    => '<!-- wp:group {"className":"is-style-quiet-gazette-brief","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-quiet-gazette-brief"><!-- wp:heading -->
<h2 class="wp-block-heading">' . esc_html__( 'The market moves to the quay', 'quiet-gazette' ) . '</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>' . esc_html__( 'On Saturday the fruit stalls will open beside the ferry terminal at eight. The bakers will stay in the covered hall.', 'quiet-gazette' ) . '</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->',
        )
    );

    register_block_pattern(
        'quiet-gazette/interview',
        array(
            'title'      => __( 'Interview with a source', 'quiet-gazette' ),
            'categories' => array( 'quiet-gazette' ),
            'content'    => '<!-- wp:paragraph {"className":"is-style-quiet-gazette-lead"} -->
<p class="is-style-quiet-gazette-lead">' . esc_html__( 'At dawn, the first person on the pier is the keeper of the harbour clock.', 'quiet-gazette' ) . '</p>
<!-- /wp:paragraph -->

<!-- wp:quote {"className":"is-style-quiet-gazette-voice"} -->
<blockquote class="wp-block-quote is-style-quiet-gazette-voice"><!-- wp:paragraph -->
<p>' . esc_html__( 'I used to set my watch by the first boat. Now the crew sets theirs by the clock.', 'quiet-gazette' ) . '</p>
<!-- /wp:paragraph --><cite>' . esc_html__( 'Ada Bell, clock keeper', 'quiet-gazette' ) . '</cite></blockquote>
<!-- /wp:quote -->',
        )
    );

    register_block_pattern(
        'quiet-gazette/timetable',
        array(
            'title'      => __( 'Community timetable', 'quiet-gazette' ),
            'categories' => array( 'quiet-gazette' ),
            'content'    => '<!-- wp:heading -->
<h2 class="wp-block-heading">' . esc_html__( 'Saturday on the waterfront', 'quiet-gazette' ) . '</h2>
<!-- /wp:heading -->

<!-- wp:table {"className":"is-style-quiet-gazette-schedule"} -->
<figure class="wp-block-table is-style-quiet-gazette-schedule"><table class="has-fixed-layout"><thead><tr><th>' . esc_html__( 'Time', 'quiet-gazette' ) . '</th><th>' . esc_html__( 'Event', 'quiet-gazette' ) . '</th></tr></thead><tbody><tr><td>09:00</td><td>' . esc_html__( 'Walking tour of the old port', 'quiet-gazette' ) . '</td></tr><tr><td>11:30</td><td>' . esc_html__( 'Boatbuilding workshop', 'quiet-gazette' ) . '</td></tr></tbody></table></figure>
<!-- /wp:table -->',
        )
    );
}
add_action( 'init', 'tl_theme_register_blocks' );
