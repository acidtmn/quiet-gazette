<?php
/**
 * Run with wp eval-file tests/social-profiles.php on a local site.
 * No network requests or changes to the database.
 */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || 'local' !== wp_get_environment_type() || 'quiet-gazette' !== get_stylesheet() ) {
    exit( 1 );
}

$profiles = tl_theme_social_profiles();
if ( count( $profiles ) !== 16 || count( array_unique( $profiles ) ) !== count( $profiles ) ) {
    WP_CLI::error( 'Unexpected number of profile fields.' );
}

foreach ( array( '', 'not a URL', '/local', 'https://', 'https://name@example.test', 'file:///tmp/', 'https://example.test/bad input', array() ) as $bad ) {
    if ( '' !== tl_theme_sanitize_channel_url( $bad ) ) {
        WP_CLI::error( 'Invalid profile address accepted.' );
    }
}
foreach ( array( 'https://example.test/@news', 'http://localhost:8181/news', 'https://example.test/items?a=1&b=2' ) as $url ) {
    if ( $url !== tl_theme_sanitize_channel_url( $url ) ) {
        WP_CLI::error( 'Invalid sanitization of profile address.' );
    }
}
if ( ! tl_theme_validate_channel_url( new WP_Error(), 'example.test' )->has_errors() ||
    tl_theme_validate_channel_url( new WP_Error(), '' )->has_errors() ) {
    WP_CLI::error( 'Unexpected Customizer validation result.' );
}
$mods = array( 'tl_theme_show_rss' => false );
add_filter( 'pre_option_theme_mods_quiet-gazette', static function () use ( &$mods ) {
    return $mods;
} );
if ( tl_theme_get_channels() ) {
    WP_CLI::error( 'Unexpected default social profile.' );
}
foreach ( $profiles as $key => $label ) {
    $mods[ 'tl_theme_' . $key . '_url' ] = 'https://example.test/' . $key;
}
$mods['tl_theme_show_rss'] = true;
if ( array_column( tl_theme_get_channels(), 'label' ) !== array_merge( array_values( $profiles ), array( 'RSS' ) ) ) {
    WP_CLI::error( 'Unexpected channel order or missing channel.' );
}
WP_CLI::success( 'All 16 profiles, empty fields, validation and RSS passed.' );
