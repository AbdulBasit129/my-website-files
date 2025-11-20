<?php
/**
 * The template for displaying all single posts
 *
 * @package UDISE_Plus
 */

get_header();
?>

<main id="primary" class="site-main single-post-template">

    <div class="container">
        <div class="single-post-wrapper">
            <?php
            while ( have_posts() ) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>

                        <div class="entry-meta">
                            <span class="posted-on">
                                <?php
                                echo esc_html( get_the_date() );
                                ?>
                            </span>
                            <span class="byline">
                                <?php
                                esc_html_e( 'by', 'udiseplus' );
                                echo ' ';
                                the_author_posts_link();
                                ?>
                            </span>
                            <?php if ( has_category() ) : ?>
                                <span class="cat-links">
                                    <?php the_category( ', ' ); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </header>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-thumbnail">
                            <?php the_post_thumbnail( 'large' ); ?>
                        </div>
                    <?php endif; ?>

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

                    <?php if ( has_tag() ) : ?>
                        <footer class="entry-footer">
                            <?php the_tags( '<span class="tags-links">', ', ', '</span>' ); ?>
                        </footer>
                    <?php endif; ?>
                </article>

                <?php
                the_post_navigation(
                    array(
                        'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'udiseplus' ) . '</span> <span class="nav-title">%title</span>',
                        'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'udiseplus' ) . '</span> <span class="nav-title">%title</span>',
                    )
                );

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
