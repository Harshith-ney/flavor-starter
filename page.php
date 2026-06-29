<?php
/**
 * Template: Page
 *
 * @package FlavorStarter
 */

get_header();
?>

<article <?php post_class( 'page-content' ); ?>>
    <div class="container">
        <?php while ( have_posts() ) : the_post(); ?>
            <header class="page-content__header">
                <h1><?php the_title(); ?></h1>
            </header>
            <div class="page-content__body entry-content">
                <?php the_content(); ?>
            </div>
        <?php endwhile; ?>
    </div>
</article>

<?php
get_footer();
