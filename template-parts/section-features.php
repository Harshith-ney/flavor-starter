<?php
/**
 * Template Part: Features Section
 * Uses ACF repeater field for dynamic card rendering.
 *
 * @package FlavorStarter
 */

$heading = get_sub_field( 'section_heading' );
?>

<section class="section section--features">
    <div class="container">
        <?php if ( $heading ) : ?>
            <h2 class="section__title"><?php echo esc_html( $heading ); ?></h2>
        <?php endif; ?>

        <?php if ( have_rows( 'cards' ) ) : ?>
            <div class="features-grid">
                <?php while ( have_rows( 'cards' ) ) : the_row(); ?>
                    <article class="feature-card">
                        <?php $icon = get_sub_field( 'icon' ); ?>
                        <?php if ( $icon ) : ?>
                            <div class="feature-card__icon">
                                <span class="<?php echo esc_attr( $icon ); ?>" aria-hidden="true"></span>
                            </div>
                        <?php endif; ?>

                        <h3 class="feature-card__title">
                            <?php echo esc_html( get_sub_field( 'title' ) ); ?>
                        </h3>
                        <p class="feature-card__desc">
                            <?php echo esc_html( get_sub_field( 'description' ) ); ?>
                        </p>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
