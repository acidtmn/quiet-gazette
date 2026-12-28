<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Добавляет первой ссылкой переход к основному содержимому для клавиатурной навигации.
 */
function tl_theme_skip_link() {
    ?>
    <a class="nbs-skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'quiet-gazette' ); ?></a>
    <?php
}
add_action( 'wp_body_open', 'tl_theme_skip_link' );

/**
 * Помечает ссылки на внешний источник, не изменяя пользовательский HTML записи.
 *
 * @param array  $attributes Атрибуты ссылки.
 * @param string $item_output Готовая разметка пункта.
 * @param object $item Объект пункта меню.
 * @return array
 */
function tl_theme_menu_link_attributes( $attributes, $item_output, $item ) {
    unset( $item_output, $item );

    if ( isset( $attributes['target'] ) && '_blank' === $attributes['target'] ) {
        $relations = isset( $attributes['rel'] ) ? wp_parse_list( $attributes['rel'] ) : array();
        $attributes['rel'] = implode( ' ', array_unique( array_merge( $relations, array( 'noopener', 'noreferrer' ) ) ) );
    }

    return $attributes;
}
add_filter( 'nav_menu_link_attributes', 'tl_theme_menu_link_attributes', 10, 3 );

/**
 * Делаем прокручиваемую таблицу доступной с клавиатуры, в том числе без JavaScript.
 *
 * @param string $content Разметка записи после обработки блоков.
 * @return string
 */
function tl_theme_table_keyboard_access( $content ) {
    $processor = new WP_HTML_Tag_Processor( $content );
    while ( $processor->next_tag( array( 'tag_name' => 'FIGURE', 'class_name' => 'wp-block-table' ) ) ) {
        if ( null === $processor->get_attribute( 'tabindex' ) ) {
            $processor->set_attribute( 'tabindex', '0' );
        }
        if ( null === $processor->get_attribute( 'aria-label' ) ) {
            $processor->set_attribute( 'aria-label', __( 'Table', 'quiet-gazette' ) );
        }
        if ( null === $processor->get_attribute( 'role' ) ) {
            $processor->set_attribute( 'role', 'region' );
        }
    }
    return $processor->get_updated_html();
}
add_filter( 'the_content', 'tl_theme_table_keyboard_access', 20 );
