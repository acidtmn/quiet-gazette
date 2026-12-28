<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<header class="nbs-shell nbs-page-heading nbs-search-heading">
    <h1>
        <?php
        printf(
            /* translators: %s - текст поискового запроса. */
            esc_html__( 'Search results for “%s”', 'quiet-gazette' ),
            esc_html( get_search_query() )
        );
        ?>
    </h1>
    <?php get_search_form(); ?>
</header>
<?php
get_template_part( 'template-parts/content/archive-loop' );
get_footer();
