<?php
/**
 * Template: Front Page
 *
 * Renders the static front page with ACF hero section
 * and flexible content blocks.
 *
 * @package FlavorStarter
 */

get_header();
?>

<?php // ---------- Hero Section (ACF fields) ---------- ?>
<?php if ( get_field( 'hero_heading' ) ) : ?>
    <?php get_template_part( 'template-parts/hero' ); ?>
<?php endif; ?>

<?php // ---------- Flexible Content Sections ---------- ?>
<?php if ( have_rows( 'page_sections' ) ) : ?>
    <?php while ( have_rows( 'page_sections' ) ) : the_row(); ?>

        <?php if ( get_row_layout() === 'features' ) : ?>
            <?php get_template_part( 'template-parts/section', 'features' ); ?>

        <?php elseif ( get_row_layout() === 'testimonials' ) : ?>
            <?php get_template_part( 'template-parts/section', 'testimonials' ); ?>

        <?php elseif ( get_row_layout() === 'cta_banner' ) : ?>
            <?php get_template_part( 'template-parts/section', 'cta' ); ?>

        <?php endif; ?>

    <?php endwhile; ?>
<?php endif; ?>

<?php // ---------- Latest Projects (WP_Query) ---------- ?>
<section class="section section--projects">
    <div class="container">
        <h2 class="section__title"><?php esc_html_e( 'Recent Projects', 'flavor-starter' ); ?></h2>

        <?php
        $projects = new WP_Query( array(
            'post_type'      => 'project',
            'posts_per_page' => 3,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ) );

        if ( $projects->have_posts() ) :
        ?>
            <div class="projects-grid">
                <?php while ( $projects->have_posts() ) : $projects->the_post(); ?>
                    <?php get_template_part( 'template-parts/card', 'project' ); ?>
                <?php endwhile; ?>
            </div>

            <div class="section__cta">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>" class="btn btn--outline">
                    <?php esc_html_e( 'View All Projects', 'flavor-starter' ); ?>
                </a>
            </div>
        <?php else : ?>
            <p><?php esc_html_e( 'No projects yet. Add some in the dashboard!', 'flavor-starter' ); ?></p>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>
    </div>
</section>

<?php
get_footer();
