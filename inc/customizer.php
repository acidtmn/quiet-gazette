<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Добавляем настройки оформления без изменения содержимого сайта.
 *
 * @param WP_Customize_Manager $wp_customize Менеджер настроек WordPress.
 * @return void
 */
function tl_theme_customize_register( $wp_customize ) {
    $wp_customize->add_section( 'tl_theme_options', array(
        'title' => __( 'Quiet Gazette', 'quiet-gazette' ),
        'priority' => 35,
    ) );

    $wp_customize->add_section( 'tl_theme_social', array(
        'title'       => __( 'Social profiles', 'quiet-gazette' ),
        'description' => __( 'Enter the public URL of each profile or channel. Leave unused fields empty.', 'quiet-gazette' ),
        'priority'    => 36,
    ) );
    foreach ( tl_theme_social_profiles() as $key => $label ) {
        $id = 'tl_theme_' . $key . '_url';
        $wp_customize->add_setting( $id, array(
            'default'           => '',
            'sanitize_callback' => 'tl_theme_sanitize_channel_url',
            'validate_callback' => 'tl_theme_validate_channel_url',
        ) );
        $wp_customize->add_control( $id, array(
            'section'     => 'tl_theme_social',
            'type'        => 'url',
            /* translators: %s: social network name. */
            'label'       => sprintf( __( '%s URL', 'quiet-gazette' ), $label ),
            'input_attrs' => array( 'placeholder' => 'https://', 'dir' => 'ltr' ),
        ) );
    }

    /* Общие параметры описывают контролы и правила очистки каждого значения. */
    $controls = array(
        'show_rss' => array( 'label' => __( 'Show the RSS feed', 'quiet-gazette' ), 'type' => 'checkbox', 'default' => true, 'sanitize' => 'rest_sanitize_boolean' ),
        'show_channels' => array( 'label' => __( 'Show subscription options on the homepage', 'quiet-gazette' ), 'type' => 'checkbox', 'default' => true, 'sanitize' => 'rest_sanitize_boolean' ),
        'show_ticker' => array( 'label' => __( 'Show the news ticker', 'quiet-gazette' ), 'type' => 'checkbox', 'default' => true, 'sanitize' => 'rest_sanitize_boolean' ),
        'show_hero' => array( 'label' => __( 'Show the lead stories on the homepage', 'quiet-gazette' ), 'type' => 'checkbox', 'default' => true, 'sanitize' => 'rest_sanitize_boolean' ),
        'posts_count' => array( 'label' => __( 'Stories per homepage', 'quiet-gazette' ), 'type' => 'number', 'default' => 12, 'sanitize' => 'tl_theme_sanitize_count', 'input_attrs' => array( 'min' => 6, 'max' => 24 ) ),
        'show_credit' => array( 'label' => __( 'Show the theme credit in the footer', 'quiet-gazette' ), 'type' => 'checkbox', 'default' => true, 'sanitize' => 'rest_sanitize_boolean' ),
    );

    foreach ( $controls as $key => $control ) {
        $id = 'tl_theme_' . $key;
        $wp_customize->add_setting( $id, array( 'default' => $control['default'], 'sanitize_callback' => $control['sanitize'] ) );
        $wp_customize->add_control( $id, array(
            'section' => 'tl_theme_options',
            'label' => $control['label'],
            'type' => $control['type'],
            'input_attrs' => $control['input_attrs'] ?? array(),
        ) );
    }

    /* Выбор рубрики использует существующие материалы, не создавая новые разделы. */
    $categories = array( 0 => __( 'All categories', 'quiet-gazette' ) );
    foreach ( get_categories( array( 'hide_empty' => false ) ) as $category ) {
        $categories[ $category->term_id ] = $category->name;
    }
    $wp_customize->add_setting( 'tl_theme_hero_category', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_control( 'tl_theme_hero_category', array(
        'section' => 'tl_theme_options',
        'label' => __( 'Lead stories category', 'quiet-gazette' ),
        'type' => 'select',
        'choices' => $categories,
    ) );

    $wp_customize->add_setting( 'tl_theme_accent', array( 'default' => '#19a9e5', 'sanitize_callback' => 'sanitize_hex_color' ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'tl_theme_accent', array(
        'label' => __( 'Accent color', 'quiet-gazette' ),
        'section' => 'colors',
    ) ) );
}
add_action( 'customize_register', 'tl_theme_customize_register' );
