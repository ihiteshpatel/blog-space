<?php
/**
 * Template part for displaying posts
 * 
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 * 
 * @package blog-space
 */

$template_tags_class = new Blogspace_Template_Tags();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div class="blog-space-post-article">
        <header class="entry-header">
            <?php 
                if( is_singular() ) {
                    the_title( '<h1 class="entry-title">', '</h1>' );
                } else {
                    the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>');
                }

                if( 'post' === get_post_type() ) {
                ?>
                    <div class="entry-meta">
                        <?php $template_tags_class->posted_on(); ?>
                        <?php $template_tags_class->posted_by(); ?>
                    </div>
                <?php
                }
            ?>
        </header><!-- .entry-header -->
        <?php $template_tags_class->post_thumbnail(); ?>
        <div class="entry-content">
            <?php
                the_content(
                    sprintf(
                        wp_kses(
                            /* translators: %s: Name of current post. Only visible to screen readers */
                            __( 'Continue reading %s <span class="meta-nav">→</span>', 'blog-space' ),
                            array(
                                'span' => array(
                                    'class' => array(),
                                ),
                            )
                            ),
                                wp_kses_post( get_the_title() )
                        )
                    );
                    wp_link_pages(
                            array(
                                'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'blog-space' ),
                                'after'  => '</div>',
                            )
                    )
                  ?>
        </div><!-- .entry-content -->
        <footer class="entry-footer">
            <?php $template_tags_class->entry_footer(); ?>
        </footer><!-- .entry-footer -->
    </div>
</article><!-- #post-<?php the_ID(); ?> -->