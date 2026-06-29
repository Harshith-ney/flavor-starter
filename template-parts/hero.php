<?php
/**
 * Template Part: Hero Section
 *
 * @package FlavorStarter
 */

$heading    = get_field( 'hero_heading' );
$subheading = get_field( 'hero_subheading' );
$image      = get_field( 'hero_image' );
$cta_text   = get_field( 'hero_cta_text' );
$cta_url    = get_field( 'hero_cta_url' );

$bg_style = '';
if ( $image ) {
    $bg_style = ' style="background-image: url(' . esc_url( $image['url'] ) . ');"';
}
?>

<section class="hero"<?php echo $bg_style; ?>>
    <div class="container hero__inner">
        <?php if ( $heading ) : ?>
            <h1 class="hero__title"><?php echo esc_html( $heading ); ?></h1>
        <?php endif; ?>

        <?php if ( $subheading ) : ?>
            <p class="hero__subtitle"><?php echo esc_html( $subheading ); ?></p>
        <?php endif; ?>

        <?php if ( $cta_text && $cta_url ) : ?>
            <a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--primary hero__cta">
                <?php echo esc_html( $cta_text ); ?>
            </a>
        <?php endif; ?>
    </div>
</section>
