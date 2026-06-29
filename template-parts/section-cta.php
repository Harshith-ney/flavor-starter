<?php
/**
 * Template Part: CTA Banner
 *
 * @package FlavorStarter
 */

$heading     = get_sub_field( 'heading' );
$button_text = get_sub_field( 'button_text' );
$button_link = get_sub_field( 'button_link' );
?>

<section class="section section--cta">
    <div class="container section--cta__inner">
        <?php if ( $heading ) : ?>
            <h2 class="section--cta__heading"><?php echo esc_html( $heading ); ?></h2>
        <?php endif; ?>

        <?php if ( $button_text && $button_link ) : ?>
            <a href="<?php echo esc_url( $button_link ); ?>" class="btn btn--primary">
                <?php echo esc_html( $button_text ); ?>
            </a>
        <?php endif; ?>
    </div>
</section>
