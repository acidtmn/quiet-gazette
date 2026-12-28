<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="nbs-shell nbs-content-layout">
    <section class="nbs-news-stream">
        <?php if ( have_posts() ) : ?>
            <div class="nbs-card-grid nbs-card-grid--two">
                <?php while ( have_posts() ) : ?>
                    <?php the_post(); ?>
                    <?php get_template_part( 'template-parts/cards/card', null, array( 'variant' => 'standard' ) ); ?>
                <?php endwhile; ?>
            </div>
            <?php tl_theme_pagination(); ?>
        <?php else : ?>
            <div class="nbs-empty-inline">
                <?php if ( is_search() ) : ?>
                    <h2><?php esc_html_e( 'No results for this search', 'quiet-gazette' ); ?></h2>
                    <p><?php esc_html_e( 'Check the spelling or try different words.', 'quiet-gazette' ); ?></p>
                <?php else : ?>
                    <h2><?php esc_html_e( 'Nothing here yet', 'quiet-gazette' ); ?></h2>
                    <p><?php esc_html_e( 'Try another section or return to the homepage.', 'quiet-gazette' ); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>
    <?php get_template_part( 'template-parts/components/sidebar' ); ?>
</div>
