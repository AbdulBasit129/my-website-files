<?php
/**
 * The main template file
 *
 * @package UDISE_Plus
 */

get_header();
?>

<main id="primary" class="site-main">

    <?php if ( have_posts() ) : ?>

        <div class="container">
            <div class="blog-section">
                <header class="page-header">
                    <?php
                    if ( is_home() && ! is_front_page() ) :
                        ?>
                        <h1 class="page-title"><?php single_post_title(); ?></h1>
                        <?php
                    elseif ( is_archive() ) :
                        the_archive_title( '<h1 class="page-title">', '</h1>' );
                        the_archive_description( '<div class="archive-description">', '</div>' );
                    elseif ( is_search() ) :
                        ?>
                        <h1 class="page-title">
                            <?php
                            printf(
                                esc_html__( 'Search Results for: %s', 'udiseplus' ),
                                '<span>' . get_search_query() . '</span>'
                            );
                            ?>
                        </h1>
                        <?php
                    else :
                        ?>
                        <h1 class="page-title"><?php esc_html_e( 'Latest News & Updates', 'udiseplus' ); ?></h1>
                        <?php
                    endif;
                    ?>
                </header>

                <div class="posts-grid">
                    <?php
                    while ( have_posts() ) :
                        the_post();
                        get_template_part( 'template-parts/content', get_post_type() );
                    endwhile;
                    ?>
                </div>

                <?php
                the_posts_navigation(
                    array(
                        'prev_text' => esc_html__( 'Older posts', 'udiseplus' ),
                        'next_text' => esc_html__( 'Newer posts', 'udiseplus' ),
                    )
                );
                ?>

            </div>
        </div>

    <?php else : ?>

        <div class="container">
            <section class="no-results not-found">
                <header class="page-header">
                    <h1 class="page-title"><?php esc_html_e( 'Nothing Found', 'udiseplus' ); ?></h1>
                </header>

                <div class="page-content">
                    <?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>

                        <p>
                            <?php
                            printf(
                                wp_kses(
                                    __( 'Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'udiseplus' ),
                                    array(
                                        'a' => array(
                                            'href' => array(),
                                        ),
                                    )
                                ),
                                esc_url( admin_url( 'post-new.php' ) )
                            );
                            ?>
                        </p>

                    <?php elseif ( is_search() ) : ?>

                        <p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with different keywords.', 'udiseplus' ); ?></p>
                        <?php get_search_form(); ?>

                    <?php else : ?>

                        <p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'udiseplus' ); ?></p>
                        <?php get_search_form(); ?>

                    <?php endif; ?>
                </div>
            </section>
        </div>

    <?php endif; ?>

</main>

<?php
get_footer();
