<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Печатаем служебную иконку из закрытого набора геометрических контуров.
 *
 * @param string $name Имя: search, close или arrow.
 * @return void
 */
function tl_theme_icon( $name ) {
    $paths = array(
        'search' => '<circle cx="10" cy="10" r="6"/><path d="m15 15 5 5"/>',
        'close'  => '<path d="m6 6 12 12M6 18 18 6"/>',
        'arrow'  => '<path d="M6 18 18 6M6 6h12v12"/>',
    );
    if ( ! isset( $paths[ $name ] ) ) {
        return;
    }
    // Контуры статичны, входное имя не включается в SVG.
    echo '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Return the selected thumbnail URL, or an empty string for text-only stories.
 *
 * @param int    $post_id Идентификатор записи.
 * @param string $size    Зарегистрированный размер изображения.
 * @return string
 */
function tl_theme_get_post_image( $post_id, $size = 'tl-theme-card' ) {
    if ( ! has_post_thumbnail( $post_id ) ) {
        return '';
    }

    $image = wp_get_attachment_image_url( get_post_thumbnail_id( $post_id ), tl_theme_image_size( $post_id, $size ) );

    return $image ? $image : '';
}

/** Reuse crops created by earlier releases without regenerating the media library. */
function tl_theme_image_size( $post_id, $size ) {
    if ( ! is_string( $size ) || ! str_starts_with( $size, 'tl-theme-' ) ) {
        return $size;
    }
    $sizes  = wp_get_attachment_metadata( get_post_thumbnail_id( $post_id ) )['sizes'] ?? array();
    $legacy = str_replace( 'tl-theme-', 'nbs-', $size );
    return ! isset( $sizes[ $size ] ) && isset( $sizes[ $legacy ] ) ? $legacy : $size;
}

/**
 * Возвращает первый термин заданной таксономии.
 *
 * @param int    $post_id Идентификатор записи.
 * @param string $taxonomy Имя таксономии.
 * @return WP_Term|null
 */
function tl_theme_get_primary_term( $post_id, $taxonomy ) {
    if ( ! taxonomy_exists( $taxonomy ) ) {
        return null;
    }

    $terms = get_the_terms( $post_id, $taxonomy );

    if ( empty( $terms ) || is_wp_error( $terms ) ) {
        return null;
    }

    return reset( $terms );
}

/**
 * Находим первую стандартную рубрику материала.
 *
 * @param int $post_id Идентификатор записи.
 * @return WP_Term|null
 */
function tl_theme_get_section( $post_id ) {
    return tl_theme_get_primary_term( $post_id, 'category' );
}

/**
 * Печатает компактные метаданные карточки без дублирования разметки в шаблонах.
 *
 * @param int $post_id Идентификатор записи.
 */
function tl_theme_card_meta( $post_id ) {
    $section = tl_theme_get_section( $post_id );
    ?>
    <div class="nbs-card-meta">
        <?php if ( $section ) : ?>
            <span class="nbs-kicker"><?php echo esc_html( $section->name ); ?></span>
        <?php endif; ?>
        <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post_id ) ); ?>">
            <?php echo esc_html( get_the_date( get_option( 'date_format' ), $post_id ) . ' · ' . get_the_time( get_option( 'time_format' ), $post_id ) ); ?>
        </time>
    </div>
    <?php
}

/**
 * Возвращает время чтения на основе объёма очищенного текста.
 *
 * @param int $post_id Идентификатор записи.
 * @return int
 */
function tl_theme_reading_minutes( $post_id ) {
    $content = wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) );
    $words   = preg_split( '/\s+/u', trim( $content ), -1, PREG_SPLIT_NO_EMPTY );
    $count   = is_array( $words ) ? count( $words ) : 0;

    return max( 1, (int) ceil( $count / 180 ) );
}

/**
 * Печатает пагинацию с понятными подписями для клавиатуры и скринридера.
 */
function tl_theme_pagination() {
    the_posts_pagination(
        array(
            'mid_size'           => 1,
            'prev_text'          => __( 'Previous', 'quiet-gazette' ),
            'next_text'          => __( 'Next', 'quiet-gazette' ),
            'screen_reader_text' => __( 'Posts navigation', 'quiet-gazette' ),
        )
    );
}

/**
 * Формирует полезное меню даже до ручного назначения меню в панели WordPress.
 */
function tl_theme_primary_menu_fallback() {
    $items = array( home_url( '/' ) => __( 'Home', 'quiet-gazette' ) );

    /* Показываем реальные рубрики сайта до назначения собственного меню. */
    foreach ( get_categories( array( 'number' => 5, 'hide_empty' => true ) ) as $category ) {
        $items[ get_category_link( $category ) ] = $category->name;
    }

    $items[ get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/#latest' ) ] = __( 'Latest', 'quiet-gazette' );
    ?>
    <ul class="nbs-menu">
        <?php foreach ( $items as $url => $label ) : ?>
            <li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
        <?php endforeach; ?>
    </ul>
    <?php
}
