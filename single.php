<?php
/**
 * The template for displaying all single posts
 * 
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 * 
 * @package blog-space
 */

get_header();
?>
<main id="primary" class="site-main blog-space-main">
    <div class="container">
        <div class="content-wrapper">
            <div class="single-post__content u-flex-basis-7 u-flex-basis-7@mobile-max">
                <?php
                    while( have_posts() ) {
                        the_post();
                        get_template_part( 'template-parts/content', get_post_type() );
                        the_post_navigation(
                            array(
                                /* translators: %title: post title */
                                'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous: ', 'blog-space' ) . '</span><span class="nav-title">%title</span>',
                                /* translators: %title: post title */
                                'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next: ', 'blog-space' ) . '</span><span class="nav-title">%title</span>',
                            )
                        );
                        // If comments are open or we have at least one comment, load up the comment template.
                        if( comments_open() || get_comments_number() ) {
                            comments_template();
                        }
                    }
                ?>
            </div>
            <div class="blog-space-sidebar u-flex-basis-3 u-flex-basis-3@mobile-max">
                <?php get_sidebar(); ?>
            </div>
        </div>
    </div>
</main>
<?php get_footer(); ?>