<?php
/**
 * The main template file
 *
 * @package blog-space
 */
get_header();
?>
<main id="primary" class="blog-space-main site-main">
    <div class="container">
        <div class="content-wrapper">
            <div class="primary-content u-flex-basis-7 u-flex-basis-7@mobile-max">
                <?php
                    if( have_posts() ) {
                        if( is_home() && ! is_front_page() ) {
                            ?>
                            <header>
                                <h1 class="page-title screen-reader-text"><?php echo esc_html( single_post_title( '', false ) ); ?></h1>
                            </header>
                            <?php
                        }
                        while( have_posts() ) {
                            the_post();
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