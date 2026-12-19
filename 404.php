<?php
/**
 * The template for displaying 404 pages (not found)
 * 
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 * 
 * @package blog-space
 */

get_header();
?>
<main id="primary" class="blog-space-main">
    <div class="container">
        <div class="content-wrapper">
            <div class="error-404-page__content u-flex-basis-7 u-flex-basis-7@mobile-max">
                <section class="error-404 not-found blog-space-post-article">
                    <header class="page-header">
                        <h1 class="page-title">
                            <?php esc_html_e( 'Oops! That page can’t be found.', 'blog-space' ); ?>
                        </h1>
                    </header><!-- .page-header -->
                    <div class="page-content">
                        <p class="error-404__text">
                            <?php esc_html_e( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'blog-space' ); ?>
                        </p>
                        <?php get_search_form(); ?>
                    </div><!-- .page-content -->
                </section><!-- .error-404 -->
            </div>
            <div class="blog-space-sidebar u-flex-basis-3 u-flex-basis-3@mobile-max">
                <?php the_widget( 'WP_Widget_Recent_Posts' ); ?>
                <div class="widget widget_categories">
                    <h2 class="widget-title">
                        <?php esc_html_e( 'Most used Categories', 'blog-space' ); ?>
                    </h2>
                    <ul>
                        <?php
                            wp_list_categories(
                                array(
                                    'orderby' => 'count',
                                    'order' => 'desc',
                                    'show_count' => 1,
                                    'title_li' => '',
                                    'number' => 10,
                                )
                            ) 
                        ?>
                    </ul><!-- .widget -->
                </div>
                <?php
                    echo '<p>' . esc_html__( 'Try looking in the monthly archives.', 'blog-space' ) . '</p>';
	                    the_widget(
 	                        'WP_Widget_Archives',
 		                            array(
 		                                'dropdown=1',
 		                            ),
 		                            array(
 		                                'before_widget' => '<div class="widget %s">',
 		                                'after_widget'  => '</div>',
 		                                'before_title'  => '<h2 class="widget-title">',
 		                                'after_title'   => '</h2>',
 		                            )
 		                ); 
                    the_widget( 'WP_Widget_Tag_Cloud' );
                ?>
            </div>
        </div>
    </div>
</main><!-- #primary -->
<?php
get_footer();