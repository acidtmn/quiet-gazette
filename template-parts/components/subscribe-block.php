<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$tl_theme_channels = tl_theme_get_channels();
if ( ! get_theme_mod( 'tl_theme_show_channels', true ) || ! $tl_theme_channels ) {
    return;
}
?>
<section class="nbs-subscribe nbs-shell" id="quiet-gazette-channels" tabindex="-1" aria-labelledby="nbs-subscribe-title">
    <div class="nbs-subscribe-copy">
        <h2 id="nbs-subscribe-title"><?php esc_html_e( 'Follow the journal', 'quiet-gazette' ); ?></h2>
        <p><?php echo 1 === count( $tl_theme_channels ) && 'RSS' === $tl_theme_channels[0]['label'] ? esc_html__( 'Add the feed URL to your RSS reader.', 'quiet-gazette' ) : esc_html__( 'Choose how to receive new stories.', 'quiet-gazette' ); ?></p>
        <?php get_template_part( 'template-parts/components/channel-options' ); ?>
    </div>
</section>
