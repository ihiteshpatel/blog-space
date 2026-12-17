<?php
/**
 * The template for displaying archive pages
 * 
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 * 
 * @package blog-space
 */

get_header();
?>
<main id="primary" class="site-main blog-space-main">
    <div class="container">
        <div class="content-wrapper">
            <div class="archive-content__main u-flex-basis-7 u-flex-basis-7@mobile-max">
                <?php if( have_posts() ) { ?>
                    <header class="page-header archive-content__header">
                        <?php
                            the_archive_title( '<h1 class="page-title">', '</h1>' );
                            the_archive_description( '<div class="archive-description">', '</div>' );  
                        ?>
                    </header><!-- .page-header -->
                    <?php
                        while( have_posts() ) {
                            the_post();

                            /*
                            * Include the Post-Type-specific template for the content.
						    * If you want to override this in a child theme, then include a file
						    * called content-___.php (where ___ is the Post Type name) and that will be used instead.
						    */
                            get_template_part( 'template-parts/content', get_post_type() );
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