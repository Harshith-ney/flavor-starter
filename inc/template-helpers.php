<?php
/**
 * Template Helper Functions
 *
 * Reusable functions for rendering ACF content, pagination,
 * and other common template patterns.
 *
 * @package FlavorStarter
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Render a responsive image from an ACF image array.
 *
 * @param array  $image ACF image field array.
 * @param string $size  WordPress image size.
 * @param string $class Optional CSS class.
 * @return void
 */
function flavor_acf_image( $image, $size = 'large', $class = '' ) {
    if ( empty( $image ) ) {
        return;
    }
    $src    = $image['sizes'][ $size ] ?? $image['url'];
    $alt    = esc_attr( $image['alt'] ?: $image['title'] );
    $cls    = $class ? ' class="' . esc_attr( $class ) . '"' : '';
    $width  = $image['sizes'][ $size . '-width' ] ?? $image['width'];
    $height = $image['sizes'][ $size . '-height' ] ?? $image['height'];

    printf(
        '<img src="%s" alt="%s" width="%s" height="%s" loading="lazy"%s>',
        esc_url( $src ),
        $alt,
        esc_attr( $width ),
        esc_attr( $height ),
        $cls
    );
}

/**
 * Return tech stack as an array from a comma-separated ACF text field.
 *
 * @param int|false $post_id Optional post ID.
 * @return array
 */
function flavor_get_tech_stack( $post_id = false ) {
    $raw = get_field( 'technologies', $post_id );
    if ( empty( $raw ) ) {
        return array();
    }
    return array_map( 'trim', explode( ',', $raw ) );
}

/**
 * Render a status badge for a project.
 *
 * @param string $status The project_status field value.
 * @return string HTML badge markup.
 */
function flavor_project_badge( $status ) {
    $labels = array(
        'in-progress' => 'In Progress',
        'completed'   => 'Completed',
        'archived'    => 'Archived',
    );
    $label = $labels[ $status ] ?? ucfirst( $status );
    return sprintf(
        '<span class="badge badge--%s">%s</span>',
        esc_attr( $status ),
        esc_html( $label )
    );
}

/**
 * Output numeric pagination.
 *
 * @return void
 */
function flavor_pagination() {
    $pagination = paginate_links( array(
        'type'      => 'array',
        'prev_text' => '&laquo; Previous',
        'next_text' => 'Next &raquo;',
    ) );

    if ( $pagination ) {
        echo '<nav class="pagination" aria-label="Page navigation"><ul>';
        foreach ( $pagination as $page ) {
            echo '<li>' . $page . '</li>';
        }
        echo '</ul></nav>';
    }
}
