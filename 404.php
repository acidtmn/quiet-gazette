<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<section class="nbs-not-found nbs-shell">
    <div class="nbs-not-found-code" aria-hidden="true">404</div>
    <div>
        <h1><?php esc_html_e( 'We couldn’t find that page', 'quiet-gazette' ); ?></h1>
        <p><?php esc_html_e( 'Check the address, search the site or return to the latest stories.', 'quiet-gazette' ); ?></p>
        <?php get_search_form(); ?>
        <a class="nbs-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'quiet-gazette' ); ?></a>
    </div>
</section>
<?php get_footer(); ?>
