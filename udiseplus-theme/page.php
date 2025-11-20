<?php
/**
 * The template for displaying all pages
 *
 * @package UDISE_Plus
 */

get_header();
?>

<main id="primary" class="site-main page-template">

    <div class="page-header-section">
        <div class="container">
            <?php the_title( '<h1 class="page-title">', '</h1>' ); ?>
            <?php if ( has_excerpt() ) : ?>
                <div class="page-excerpt"><?php the_excerpt(); ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <div class="page-content-wrapper">
            <?php
            while ( have_posts() ) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <div class="entry-content">
                        <?php
                        the_content();

                        wp_link_pages(
                            array(
                                'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'udiseplus' ),
                                'after'  => '</div>',
                            )
                        );
                        ?>
                    </div>
                </article>

                <?php
                // If comments are open or we have at least one comment, load up the comment template.
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;
                ?>
                <?php
            endwhile;
            ?>
        </div>
    </div>

</main>

<?php
get_footer();
