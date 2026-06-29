</main><!-- /.site-main -->

<footer class="site-footer" role="contentinfo">
    <div class="container site-footer__inner">
        <nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer Navigation', 'flavor-starter' ); ?>">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => 'footer-nav__list',
                'fallback_cb'    => false,
                'depth'          => 1,
            ) );
            ?>
        </nav>

        <p class="site-footer__copy">
            &copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>.
            <?php esc_html_e( 'All rights reserved.', 'flavor-starter' ); ?>
        </p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
