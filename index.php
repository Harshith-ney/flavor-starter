<?php
/**
 * Template: Index (fallback)
 *
 * @package FlavorStarter
 */

get_header();
?>

<section class="blog-archive">
    <div class="container">
        <h1 class="blog-archive__title">
            <?php
            if ( is_home() && ! is_front_page() ) {
                single_post_title();
            } else {
                esc_html_e( 'Latest Posts', 'flavor-starter' );
            }
            ?>
        </h1>

        <?php if ( have_posts() ) : ?>
            <div class="posts-list">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article <?php post_class( 'post-card' ); ?>>
                        <h2 class="post-card__title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <time class="post-card__date" datetime="<?php echo get_the_date( 'c' ); ?>">
                            <?php echo get_the_date(); ?>
                        </time>
                        <div class="post-card__excerpt">
                            <?php the_excerpt(); ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <?php flavor_pagination(); ?>
        <?php else : ?>
            <p><?php esc_html_e( 'Nothing here yet.', 'flavor-starter' ); ?></p>
        <?php endif; ?>
    </div>
</section>

<?php
get_footer();
