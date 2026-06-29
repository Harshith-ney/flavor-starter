<?php
/**
 * Template Part: Project Card
 * Displays a project in grid/archive views with ACF metadata.
 *
 * @package FlavorStarter
 */

$status     = get_field( 'project_status' );
$tech_stack = flavor_get_tech_stack();
?>

<article <?php post_class( 'project-card' ); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <a href="<?php the_permalink(); ?>" class="project-card__thumb">
            <?php the_post_thumbnail( 'medium_large', array(
                'class'   => 'project-card__img',
                'loading' => 'lazy',
            ) ); ?>
        </a>
    <?php endif; ?>

    <div class="project-card__body">
        <?php if ( $status ) : ?>
            <?php echo flavor_project_badge( $status ); ?>
        <?php endif; ?>

        <h3 class="project-card__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <?php if ( has_excerpt() ) : ?>
            <p class="project-card__excerpt"><?php echo get_the_excerpt(); ?></p>
        <?php endif; ?>

        <?php if ( ! empty( $tech_stack ) ) : ?>
            <ul class="project-card__tech" aria-label="Technologies used">
                <?php foreach ( $tech_stack as $tech ) : ?>
                    <li class="tech-tag"><?php echo esc_html( $tech ); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</article>
