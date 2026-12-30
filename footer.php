<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
</main>
<footer class="nbs-site-footer">
    <div class="nbs-shell nbs-footer-grid">
        <div class="nbs-footer-brand">
            <strong><?php bloginfo( 'name' ); ?></strong>
            <p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
        </div>
        <nav aria-label="<?php esc_attr_e( 'Footer navigation', 'quiet-gazette' ); ?>">
            <?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'nbs-footer-menu', 'fallback_cb' => false ) ); ?>
        </nav>
        <?php
        // Keep one list per page, including when the main feed section is hidden.
        $tl_theme_has_channel_list = get_theme_mod( 'tl_theme_show_channels', true ) && did_action( 'get_template_part_template-parts/components/subscribe-block' );
        if ( ! $tl_theme_has_channel_list && tl_theme_get_channels() ) :
            ?>
            <nav class="nbs-footer-subscribe" id="quiet-gazette-channels" tabindex="-1" aria-label="<?php esc_attr_e( 'Publication channels', 'quiet-gazette' ); ?>">
                <?php get_template_part( 'template-parts/components/channel-options', null, array( 'modifier' => 'nbs-subscribe-options--footer' ) ); ?>
            </nav>
        <?php endif; ?>
    </div>
    <div class="nbs-shell nbs-footer-bottom">
        <span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
        <?php if ( get_theme_mod( 'tl_theme_show_credit', true ) ) : ?>
            <span><?php esc_html_e( 'Quiet Gazette theme', 'quiet-gazette' ); ?> · <a href="<?php echo esc_url( wp_get_theme( get_template() )->get( 'AuthorURI' ) ); ?>" rel="author"><?php esc_html_e( 'Kirill Aleksandrov', 'quiet-gazette' ); ?></a></span>
        <?php endif; ?>
    </div>
</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
