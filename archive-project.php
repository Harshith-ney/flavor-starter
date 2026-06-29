<?php
/**
 * Template: Project Archive
 *
 * @package FlavorStarter
 */

get_header();
?>

<section class="archive-projects">
    <div class="container">
        <header class="archive-projects__header">
            <h1 class="archive-projects__title">
                <?php esc_html_e( 'All Projects', 'flavor-starter' ); ?>
            </h1>
        </header>

        <?php if ( have_posts() ) : ?>
            <div class="projects-grid">
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php get_template_part( 'template-parts/card', 'project' ); ?>
                <?php endwhile; ?>
            </div>

            <?php flavor_pagination(); ?>
        <?php else : ?>
            <p><?php esc_html_e( 'No projects found.', 'flavor-starter' ); ?></p>
        <?php endif; ?>
    </div>
</section>

<?php
get_footer();
