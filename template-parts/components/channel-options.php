<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$tl_theme_channels = tl_theme_get_channels();
if ( ! $tl_theme_channels ) {
    return;
}
$tl_theme_modifier = isset( $args['modifier'] ) ? sanitize_html_class( $args['modifier'] ) : '';
?>
<div class="<?php echo esc_attr( trim( 'nbs-subscribe-options ' . $tl_theme_modifier ) ); ?>">
    <?php foreach ( $tl_theme_channels as $tl_theme_channel ) : ?>
        <a href="<?php echo esc_url( $tl_theme_channel['url'] ); ?>"<?php if ( 'RSS' === $tl_theme_channel['label'] ) : ?> rel="alternate" type="application/rss+xml"<?php endif; ?>>
            <?php echo esc_html( $tl_theme_channel['label'] ); ?>
        </a>
    <?php endforeach; ?>
</div>
