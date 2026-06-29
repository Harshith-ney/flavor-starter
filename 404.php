<?php
/**
 * Template: 404 Not Found
 *
 * @package FlavorStarter
 */

get_header();
?>

<section class="error-404">
    <div class="container error-404__inner">
        <h1><?php esc_html_e( '404 — Page Not Found', 'flavor-starter' ); ?></h1>
        <p><?php esc_html_e( 'The page you're looking for doesn't exist or has been moved.', 'flavor-starter' ); ?></p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
            <?php esc_html_e( 'Back to Home', 'flavor-starter' ); ?>
        </a>
    </div>
</section>

<?php
get_footer();
