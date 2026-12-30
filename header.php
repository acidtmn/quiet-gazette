<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$tl_theme_channels = tl_theme_get_channels();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="tl-publication">
<header class="nbs-site-header">
    <div class="nbs-topbar">
        <div class="nbs-shell nbs-topbar-inner">
            <time datetime="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( wp_date( get_option( 'date_format' ) ) ); ?></time>
            <div class="nbs-topbar-actions">
                <?php if ( count( $tl_theme_channels ) > 2 ) : ?>
                    <a href="#quiet-gazette-channels"><?php esc_html_e( 'All channels', 'quiet-gazette' ); ?></a>
                <?php else : ?>
                    <?php foreach ( $tl_theme_channels as $tl_theme_channel ) : ?>
                        <a href="<?php echo esc_url( $tl_theme_channel['url'] ); ?>"><?php echo esc_html( $tl_theme_channel['label'] ); ?></a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="nbs-navigation">
        <div class="nbs-shell nbs-navigation-inner">
            <a class="nbs-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                <?php if ( has_custom_logo() ) : ?>
                    <?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'custom-logo', 'alt' => get_bloginfo( 'name' ) ) ); ?>
                <?php else : ?>
                    <span class="tl-brand-mark" aria-hidden="true"></span>
                    <span class="tl-brand-title"><?php bloginfo( 'name' ); ?></span>
                <?php endif; ?>
            </a>
            <button class="nbs-menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="nbs-primary-menu">
                <span><?php esc_html_e( 'Menu', 'quiet-gazette' ); ?></span><i aria-hidden="true"></i>
            </button>
            <nav class="nbs-primary-nav" id="nbs-primary-menu" aria-label="<?php esc_attr_e( 'Main navigation', 'quiet-gazette' ); ?>" data-menu>
                <?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'nbs-menu', 'fallback_cb' => 'tl_theme_primary_menu_fallback' ) ); ?>
            </nav>
            <button class="nbs-icon-button nbs-search-toggle" type="button" data-search-toggle aria-expanded="false" aria-controls="nbs-header-search" aria-label="<?php esc_attr_e( 'Open search', 'quiet-gazette' ); ?>"><?php tl_theme_icon( 'search' ); ?></button>
            <?php if ( $tl_theme_channels ) : ?>
                <button class="nbs-button nbs-header-subscribe" type="button" data-subscribe-toggle aria-expanded="false" aria-controls="nbs-subscribe-panel"><?php esc_html_e( 'Subscribe', 'quiet-gazette' ); ?></button>
            <?php endif; ?>
        </div>
        <noscript><div class="nbs-shell tl-no-script-search"><?php get_search_form(); ?></div></noscript>
        <div class="nbs-header-search" id="nbs-header-search" data-search-panel hidden>
            <div class="nbs-search-dialog" role="dialog" aria-modal="true" aria-labelledby="nbs-search-title">
                <div class="nbs-search-dialog-head">
                    <div><h2 id="nbs-search-title"><?php esc_html_e( 'Search the journal', 'quiet-gazette' ); ?></h2></div>
                    <button class="nbs-search-close" type="button" data-search-close aria-label="<?php esc_attr_e( 'Close search', 'quiet-gazette' ); ?>"><?php tl_theme_icon( 'close' ); ?></button>
                </div>
                <?php get_search_form(); ?>
                <div class="nbs-live-search-results" data-live-search-results aria-live="polite"></div>
            </div>
        </div>
        <?php if ( $tl_theme_channels ) : ?>
            <div class="nbs-subscribe-modal" id="nbs-subscribe-panel" data-subscribe-panel hidden>
                <div class="nbs-subscribe-dialog" role="dialog" aria-modal="true" aria-labelledby="nbs-subscribe-modal-title">
                    <button class="nbs-subscribe-close" type="button" data-subscribe-close aria-label="<?php esc_attr_e( 'Close subscription options', 'quiet-gazette' ); ?>"><?php tl_theme_icon( 'close' ); ?></button>
                    <h2 id="nbs-subscribe-modal-title"><?php esc_html_e( 'Ways to subscribe', 'quiet-gazette' ); ?></h2>
                    <p><?php echo 1 === count( $tl_theme_channels ) && 'RSS' === $tl_theme_channels[0]['label'] ? esc_html__( 'Add the feed URL to your RSS reader.', 'quiet-gazette' ) : esc_html__( 'Choose where to read new stories.', 'quiet-gazette' ); ?></p>
                    <?php get_template_part( 'template-parts/components/channel-options' ); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php if ( has_header_image() ) : ?>
        <div class="nbs-shell tl-header-image">
            <?php the_header_image_tag(); ?>
        </div>
    <?php endif; ?>
</header>
<?php if ( get_theme_mod( 'tl_theme_show_ticker', true ) ) { get_template_part( 'template-parts/components/ticker' ); } ?>
<main id="content" class="nbs-site-content" tabindex="-1">
