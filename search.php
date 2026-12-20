<?php
/**
 * The template for displaying search results pages
 * 
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 * 
 * @package blog-space
 */

get_header();
?>
<main id="primary" class="site-main blog-space-main">
    <div class="container">
        <div class="content-wrapper">
            <div class="search-content__main u-flex-basis-7 u-flex-basis-7@mobile-max">
                <?php if( have_posts() ) { ?>
                    <header class="page-header search-content__header">
                        <h1 class="page-title">
                            <?php
                                /* translators: %s: search query. */
                                printf( esc_html__( 'Search Results for %s', 'blog-space'), '<span>' . esc_html( get_search_query() ) . '</span>' ); 
                            ?>
                        </h1>
                    </header><!-- .page-header -->
                    <?php 
                    while( have_posts() ) {
                        the_post();

                        /*
                        * Run the loop for the search to output the results.
					    * If you want to overload this in a child theme then include a file
					    * called content-search.php and that will be used instead.
					    */
                        get_template_part( 'template-parts/content', 'search' );
                    } 
                    the_posts_navigation();
                } else {
                    get_template_part( 'template-parts/content', 'none' );
                }
                ?>
            </div>
            <div class="blog-space-sidebar u-flex-basis-3 u-flex-basis-3@mobile-max">
                <?php get_sidebar(); ?>
            </div>
        </div>
    </div>
</main><!-- #main -->
<?php
get_footer();