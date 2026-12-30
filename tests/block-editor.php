<?php
/**
 * Run with wp eval-file tests/block-editor.php on a local installation.
 * All tests are read-only and require the installed theme, not repository files.
 */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || 'local' !== wp_get_environment_type() || 'quiet-gazette' !== get_stylesheet() ) {
    exit( 1 );
}

foreach ( array( 'wp-block-styles', 'align-wide', 'editor-styles', 'custom-header', 'custom-background', 'responsive-embeds' ) as $feature ) {
    if ( ! current_theme_supports( $feature ) ) {
        WP_CLI::error( 'Missing theme support for ' . $feature );
    }
}
if ( ! is_registered_sidebar( 'quiet-gazette-news' ) ) {
    WP_CLI::error( 'No news sidebar.' );
}

$patterns = WP_Block_Patterns_Registry::get_instance();
$styles   = WP_Block_Styles_Registry::get_instance();
foreach ( array( 'paragraph' => 'lead', 'group' => 'brief', 'table' => 'schedule', 'quote' => 'voice' ) as $type => $style ) {
    if ( ! $styles->is_registered( 'core/' . $type, 'quiet-gazette-' . $style ) ) {
        WP_CLI::error( 'Missing style for ' . $type );
    }
}
foreach ( array( 'news-brief' => 'core/group', 'interview' => 'core/quote', 'timetable' => 'core/table' ) as $name => $type ) {
    $pattern = $patterns->get_registered( 'quiet-gazette/' . $name );
    if ( empty( $pattern['content'] ) || ! has_block( $type, $pattern['content'] ) ) {
        WP_CLI::error( 'Missing expected block in ' . $name );
    }
    $rendered = apply_filters( 'the_content', $pattern['content'] );
    if ( ! str_contains( $rendered, 'is-style-quiet-gazette-' ) || str_contains( $rendered, '<!-- wp:' ) ) {
        WP_CLI::error( 'Pattern rendering failed for ' . $name );
    }
    if ( 'core/table' === $type && ! str_contains( $rendered, 'tabindex="0"' ) ) {
        WP_CLI::error( 'Table cannot receive keyboard focus.' );
    }
}
WP_CLI::success( 'Block supports, widget area, four styles and three rendered patterns verified.' );
