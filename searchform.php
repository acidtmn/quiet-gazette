<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<form class="nbs-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-live-search-form>
    <label>
        <span class="screen-reader-text"><?php esc_html_e( 'Search this site', 'quiet-gazette' ); ?></span>
        <input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Enter a word or phrase…', 'quiet-gazette' ); ?>" autocomplete="off" data-live-search-input>
    </label>
    <button type="submit"><?php esc_html_e( 'Search', 'quiet-gazette' ); ?></button>
</form>
