<?php
/**
 * Template: Single Project
 *
 * Displays individual project with ACF custom fields:
 * live URL, repo link, tech stack, status badge, screenshot gallery.
 *
 * @package FlavorStarter
 */

get_header();

$project_url = get_field( 'project_url' );
$repo_url    = get_field( 'project_repo' );
$status      = get_field( 'project_status' );
$tech_stack  = flavor_get_tech_stack();
$gallery     = get_field( 'project_gallery' );
?>

<article <?php post_class( 'single-project' ); ?>>
    <div class="container">
        <header class="single-project__header">
            <h1 class="single-project__title"><?php the_title(); ?></h1>

            <div class="single-project__meta">
                <?php if ( $status ) : ?>
                    <?php echo flavor_project_badge( $status ); ?>
                <?php endif; ?>

                <?php if ( $project_url ) : ?>
                    <a href="<?php echo esc_url( $project_url ); ?>" class="btn btn--sm" target="_blank" rel="noopener">
                        <?php esc_html_e( 'Live Site', 'flavor-starter' ); ?> &rarr;
                    </a>
                <?php endif; ?>

                <?php if ( $repo_url ) : ?>
                    <a href="<?php echo esc_url( $repo_url ); ?>" class="btn btn--sm btn--outline" target="_blank" rel="noopener">
                        <?php esc_html_e( 'GitHub', 'flavor-starter' ); ?>
                    </a>
                <?php endif; ?>
            </div>
        </header>

        <?php if ( has_post_thumbnail() ) : ?>
            <figure class="single-project__hero">
                <?php the_post_thumbnail( 'large', array( 'class' => 'single-project__featured-img' ) ); ?>
            </figure>
        <?php endif; ?>

        <div class="single-project__content entry-content">
            <?php the_content(); ?>
        </div>

        <?php if ( ! empty( $tech_stack ) ) : ?>
            <div class="single-project__tech">
                <h2><?php esc_html_e( 'Technologies', 'flavor-starter' ); ?></h2>
                <ul class="tech-list" aria-label="Technologies used">
                    <?php foreach ( $tech_stack as $tech ) : ?>
                        <li class="tech-tag"><?php echo esc_html( $tech ); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ( $gallery ) : ?>
            <div class="single-project__gallery">
                <h2><?php esc_html_e( 'Screenshots', 'flavor-starter' ); ?></h2>
                <div class="gallery-grid">
                    <?php foreach ( $gallery as $img ) : ?>
                        <figure class="gallery-grid__item">
                            <?php flavor_acf_image( $img, 'medium_large', 'gallery-grid__img' ); ?>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <nav class="single-project__nav" aria-label="Project navigation">
            <?php
            $prev = get_previous_post();
            $next = get_next_post();
            ?>
            <?php if ( $prev ) : ?>
                <a href="<?php echo get_permalink( $prev ); ?>" class="nav-link nav-link--prev">
                    &larr; <?php echo esc_html( $prev->post_title ); ?>
                </a>
            <?php endif; ?>
            <?php if ( $next ) : ?>
                <a href="<?php echo get_permalink( $next ); ?>" class="nav-link nav-link--next">
                    <?php echo esc_html( $next->post_title ); ?> &rarr;
                </a>
            <?php endif; ?>
        </nav>
    </div>
</article>

<?php
get_footer();
