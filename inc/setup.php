<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Регистрирует возможности темы, меню и размеры изображений.
 */
function tl_theme_setup() {
    /* Use the site locale and WordPress language packs. */
    load_theme_textdomain( 'quiet-gazette', get_template_directory() . '/languages' );

    /* WordPress самостоятельно управляет служебными тегами и заголовком страницы. */
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support(
        'custom-header',
        array(
            'width'       => 1240,
            'height'      => 240,
            'flex-height' => true,
            'header-text' => false,
        )
    );
    add_theme_support( 'custom-background', array( 'default-color' => 'fbfaf7' ) );
    add_theme_support( 'html5', array( 'comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 160,
            'width'       => 360,
            'flex-height' => true,
            'flex-width'  => true,
        )
    );

    /* Редактор использует ту же типографическую основу, что и публичная часть сайта. */
    add_editor_style( array( 'assets/css/editor-style.css', 'assets/css/blocks.css' ) );

    /* Два меню не смешивают основную навигацию с юридическими ссылками в подвале. */
    register_nav_menus(
        array(
            'primary' => __( 'Primary menu', 'quiet-gazette' ),
            'footer'  => __( 'Footer menu', 'quiet-gazette' ),
        )
    );

    /* Отдельные размеры не заставляют браузер загружать исходники высокого разрешения в карточках. */
    add_image_size( 'tl-theme-hero', 1120, 720, true );
    add_image_size( 'tl-theme-card', 720, 440, true );
    add_image_size( 'tl-theme-related', 480, 300, true );
}
add_action( 'after_setup_theme', 'tl_theme_setup' );

/** Keep the built-in lists available even when the editor adds blocks. */
function tl_theme_widgets_init() {
    register_sidebar(
        array(
            'name'          => __( 'News sidebar', 'quiet-gazette' ),
            'id'            => 'quiet-gazette-news',
            'description'   => __( 'Below the story list and sections on news, archive and article pages.', 'quiet-gazette' ),
            'before_widget' => '<div id="%1$s" class="nbs-sidebar-panel tl-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h2 class="tl-widget-title">',
            'after_title'   => '</h2>',
        )
    );
}
add_action( 'widgets_init', 'tl_theme_widgets_init' );

/**
 * Делает автоматические анонсы достаточно короткими для плотной новостной сетки.
 *
 * @param int $length Исходная длина анонса.
 * @return int
 */
function tl_theme_excerpt_length( $length ) {
    if ( is_admin() ) {
        return $length;
    }

    return 24;
}
add_filter( 'excerpt_length', 'tl_theme_excerpt_length', 20 );

/**
 * Использует аккуратное многоточие без технической ссылки WordPress.
 *
 * @param string $more Исходное окончание анонса.
 * @return string
 */
function tl_theme_excerpt_more( $more ) {
    if ( is_admin() ) {
        return $more;
    }

    return '…';
}
add_filter( 'excerpt_more', 'tl_theme_excerpt_more' );
