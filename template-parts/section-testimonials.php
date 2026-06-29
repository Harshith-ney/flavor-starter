<?php
/**
 * Template Part: Testimonials Section
 *
 * @package FlavorStarter
 */

$heading = get_sub_field( 'section_heading' );
?>

<section class="section section--testimonials">
    <div class="container">
        <?php if ( $heading ) : ?>
            <h2 class="section__title"><?php echo esc_html( $heading ); ?></h2>
        <?php endif; ?>

        <?php if ( have_rows( 'items' ) ) : ?>
            <div class="testimonials-grid">
                <?php while ( have_rows( 'items' ) ) : the_row(); ?>
                    <blockquote class="testimonial">
                        <p class="testimonial__quote">
                            <?php echo esc_html( get_sub_field( 'quote' ) ); ?>
                        </p>
                        <footer class="testimonial__footer">
                            <?php $avatar = get_sub_field( 'avatar' ); ?>
                            <?php if ( $avatar ) : ?>
                                <?php flavor_acf_image( $avatar, 'thumbnail', 'testimonial__avatar' ); ?>
                            <?php endif; ?>
                            <cite class="testimonial__author">
                                <strong><?php echo esc_html( get_sub_field( 'author_name' ) ); ?></strong>
                                <?php $role = get_sub_field( 'author_role' ); ?>
                                <?php if ( $role ) : ?>
                                    <span class="testimonial__role"><?php echo esc_html( $role ); ?></span>
                                <?php endif; ?>
                            </cite>
                        </footer>
                    </blockquote>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
