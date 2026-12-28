<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$tl_theme_variant   = isset( $args['variant'] ) ? sanitize_html_class( $args['variant'] ) : 'standard';
$tl_theme_post_id   = get_the_ID();
$tl_theme_image_size = tl_theme_image_size( $tl_theme_post_id, 'feature' === $tl_theme_variant ? 'tl-theme-hero' : ( 'related' === $tl_theme_variant ? 'tl-theme-related' : 'tl-theme-card' ) );
?>
<article <?php post_class( 'nbs-card nbs-card--' . $tl_theme_variant ); ?>>
    <?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
        <a class="nbs-card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
            <?php the_post_thumbnail( $tl_theme_image_size, array( 'alt' => '', 'loading' => 'feature' === $tl_theme_variant ? 'eager' : 'lazy', 'fetchpriority' => 'feature' === $tl_theme_variant ? 'high' : 'auto' ) ); ?>
        </a>
    <?php endif; ?>
    <div class="nbs-card-body">
        <?php tl_theme_card_meta( $tl_theme_post_id ); ?>
        <h2 class="nbs-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <?php if ( ! in_array( $tl_theme_variant, array( 'compact', 'related' ), true ) && ! post_password_required() ) : ?>
            <div class="nbs-card-excerpt"><?php the_excerpt(); ?></div>
        <?php endif; ?>
    </div>
</article>
