<?php
/**
 * ACF Field Group Definitions
 *
 * Registers field groups programmatically using acf_add_local_field_group().
 * This approach keeps ACF config in version control without relying on DB exports.
 *
 * Field groups:
 * 1. Homepage Hero — flexible hero section on front page.
 * 2. Homepage Sections — repeater-based content blocks.
 * 3. Project Details — metadata fields for the Project CPT.
 *
 * @package FlavorStarter
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register ACF field groups once ACF is loaded.
 */
function flavor_register_acf_fields() {

    // Bail if ACF isn't active.
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    /**
     * ---- Field Group 1: Homepage Hero ----
     * Shown on the page assigned as the static front page.
     */
    acf_add_local_field_group( array(
        'key'      => 'group_homepage_hero',
        'title'    => 'Homepage Hero',
        'fields'   => array(
            array(
                'key'          => 'field_hero_heading',
                'label'        => 'Hero Heading',
                'name'         => 'hero_heading',
                'type'         => 'text',
                'required'     => 1,
                'placeholder'  => 'Welcome to Our Site',
            ),
            array(
                'key'          => 'field_hero_subheading',
                'label'        => 'Hero Subheading',
                'name'         => 'hero_subheading',
                'type'         => 'textarea',
                'rows'         => 3,
                'placeholder'  => 'A brief description of what we do.',
            ),
            array(
                'key'          => 'field_hero_image',
                'label'        => 'Hero Background Image',
                'name'         => 'hero_image',
                'type'         => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
            ),
            array(
                'key'          => 'field_hero_cta_text',
                'label'        => 'CTA Button Text',
                'name'         => 'hero_cta_text',
                'type'         => 'text',
                'placeholder'  => 'Learn More',
            ),
            array(
                'key'          => 'field_hero_cta_url',
                'label'        => 'CTA Button URL',
                'name'         => 'hero_cta_url',
                'type'         => 'url',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'page_type',
                    'operator' => '==',
                    'value'    => 'front_page',
                ),
            ),
        ),
        'position' => 'acf_after_title',
    ) );

    /**
     * ---- Field Group 2: Homepage Content Blocks ----
     * Flexible content field allowing editors to compose the page.
     */
    acf_add_local_field_group( array(
        'key'    => 'group_homepage_sections',
        'title'  => 'Homepage Sections',
        'fields' => array(
            array(
                'key'        => 'field_page_sections',
                'label'      => 'Content Sections',
                'name'       => 'page_sections',
                'type'       => 'flexible_content',
                'layouts'    => array(
                    // Layout: Feature Cards
                    array(
                        'key'        => 'layout_features',
                        'name'       => 'features',
                        'label'      => 'Feature Cards',
                        'sub_fields' => array(
                            array(
                                'key'   => 'field_features_heading',
                                'label' => 'Section Heading',
                                'name'  => 'section_heading',
                                'type'  => 'text',
                            ),
                            array(
                                'key'        => 'field_feature_cards',
                                'label'      => 'Cards',
                                'name'       => 'cards',
                                'type'       => 'repeater',
                                'min'        => 1,
                                'max'        => 6,
                                'layout'     => 'block',
                                'sub_fields' => array(
                                    array(
                                        'key'   => 'field_card_icon',
                                        'label' => 'Icon Class',
                                        'name'  => 'icon',
                                        'type'  => 'text',
                                        'instructions' => 'Dashicon or SVG class name.',
                                    ),
                                    array(
                                        'key'   => 'field_card_title',
                                        'label' => 'Title',
                                        'name'  => 'title',
                                        'type'  => 'text',
                                    ),
                                    array(
                                        'key'   => 'field_card_desc',
                                        'label' => 'Description',
                                        'name'  => 'description',
                                        'type'  => 'textarea',
                                        'rows'  => 3,
                                    ),
                                ),
                            ),
                        ),
                    ),
                    // Layout: Testimonials
                    array(
                        'key'        => 'layout_testimonials',
                        'name'       => 'testimonials',
                        'label'      => 'Testimonials',
                        'sub_fields' => array(
                            array(
                                'key'   => 'field_testimonials_heading',
                                'label' => 'Section Heading',
                                'name'  => 'section_heading',
                                'type'  => 'text',
                            ),
                            array(
                                'key'        => 'field_testimonial_items',
                                'label'      => 'Testimonials',
                                'name'       => 'items',
                                'type'       => 'repeater',
                                'min'        => 1,
                                'max'        => 8,
                                'sub_fields' => array(
                                    array(
                                        'key'   => 'field_testimonial_quote',
                                        'label' => 'Quote',
                                        'name'  => 'quote',
                                        'type'  => 'textarea',
                                        'rows'  => 4,
                                    ),
                                    array(
                                        'key'   => 'field_testimonial_author',
                                        'label' => 'Author Name',
                                        'name'  => 'author_name',
                                        'type'  => 'text',
                                    ),
                                    array(
                                        'key'   => 'field_testimonial_role',
                                        'label' => 'Author Role',
                                        'name'  => 'author_role',
                                        'type'  => 'text',
                                    ),
                                    array(
                                        'key'           => 'field_testimonial_avatar',
                                        'label'         => 'Avatar',
                                        'name'          => 'avatar',
                                        'type'          => 'image',
                                        'return_format' => 'array',
                                        'preview_size'  => 'thumbnail',
                                    ),
                                ),
                            ),
                        ),
                    ),
                    // Layout: CTA Banner
                    array(
                        'key'        => 'layout_cta_banner',
                        'name'       => 'cta_banner',
                        'label'      => 'CTA Banner',
                        'sub_fields' => array(
                            array(
                                'key'   => 'field_cta_heading',
                                'label' => 'Heading',
                                'name'  => 'heading',
                                'type'  => 'text',
                            ),
                            array(
                                'key'   => 'field_cta_text',
                                'label' => 'Button Text',
                                'name'  => 'button_text',
                                'type'  => 'text',
                            ),
                            array(
                                'key'   => 'field_cta_link',
                                'label' => 'Button Link',
                                'name'  => 'button_link',
                                'type'  => 'url',
                            ),
                        ),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'page_type',
                    'operator' => '==',
                    'value'    => 'front_page',
                ),
            ),
        ),
    ) );

    /**
     * ---- Field Group 3: Project Details ----
     * Additional metadata for the custom Project post type.
     */
    acf_add_local_field_group( array(
        'key'    => 'group_project_details',
        'title'  => 'Project Details',
        'fields' => array(
            array(
                'key'   => 'field_project_url',
                'label' => 'Live URL',
                'name'  => 'project_url',
                'type'  => 'url',
            ),
            array(
                'key'   => 'field_project_repo',
                'label' => 'Repository URL',
                'name'  => 'project_repo',
                'type'  => 'url',
            ),
            array(
                'key'           => 'field_project_tech',
                'label'         => 'Technologies Used',
                'name'          => 'technologies',
                'type'          => 'text',
                'instructions'  => 'Comma-separated list: e.g. React, Node.js, PostgreSQL',
            ),
            array(
                'key'     => 'field_project_status',
                'label'   => 'Status',
                'name'    => 'project_status',
                'type'    => 'select',
                'choices' => array(
                    'in-progress' => 'In Progress',
                    'completed'   => 'Completed',
                    'archived'    => 'Archived',
                ),
                'default_value' => 'in-progress',
            ),
            array(
                'key'           => 'field_project_gallery',
                'label'         => 'Screenshot Gallery',
                'name'          => 'project_gallery',
                'type'          => 'gallery',
                'return_format' => 'array',
                'preview_size'  => 'medium',
                'min'           => 0,
                'max'           => 10,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'project',
                ),
            ),
        ),
        'position' => 'normal',
    ) );
}
add_action( 'acf/init', 'flavor_register_acf_fields' );
