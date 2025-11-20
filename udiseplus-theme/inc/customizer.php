<?php
/**
 * UDISE Plus Theme Customizer
 *
 * @package UDISE_Plus
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function udiseplus_customize_register( $wp_customize ) {
    $wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
    $wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
    $wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

    if ( isset( $wp_customize->selective_refresh ) ) {
        $wp_customize->selective_refresh->add_partial(
            'blogname',
            array(
                'selector'        => '.site-title a',
                'render_callback' => 'udiseplus_customize_partial_blogname',
            )
        );
        $wp_customize->selective_refresh->add_partial(
            'blogdescription',
            array(
                'selector'        => '.site-description',
                'render_callback' => 'udiseplus_customize_partial_blogdescription',
            )
        );
    }

    // Hero Section
    $wp_customize->add_section(
        'udiseplus_hero_section',
        array(
            'title'    => esc_html__( 'Hero Section', 'udiseplus' ),
            'priority' => 30,
        )
    );

    $wp_customize->add_setting(
        'hero_title',
        array(
            'default'           => 'UDISE+ 2025-26',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'hero_title',
        array(
            'label'   => esc_html__( 'Hero Title', 'udiseplus' ),
            'section' => 'udiseplus_hero_section',
            'type'    => 'text',
        )
    );

    $wp_customize->add_setting(
        'hero_subtitle',
        array(
            'default'           => 'Empowering Education through Data-Driven Insights',
            'sanitize_callback' => 'wp_kses_post',
        )
    );

    $wp_customize->add_control(
        'hero_subtitle',
        array(
            'label'   => esc_html__( 'Hero Subtitle', 'udiseplus' ),
            'section' => 'udiseplus_hero_section',
            'type'    => 'textarea',
        )
    );

    $wp_customize->add_setting(
        'hero_image',
        array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'hero_image',
            array(
                'label'   => esc_html__( 'Hero Image', 'udiseplus' ),
                'section' => 'udiseplus_hero_section',
            )
        )
    );

    // Contact Information
    $wp_customize->add_section(
        'udiseplus_contact_section',
        array(
            'title'    => esc_html__( 'Contact Information', 'udiseplus' ),
            'priority' => 120,
        )
    );

    $wp_customize->add_setting(
        'contact_email',
        array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_email',
        )
    );

    $wp_customize->add_control(
        'contact_email',
        array(
            'label'   => esc_html__( 'Email Address', 'udiseplus' ),
            'section' => 'udiseplus_contact_section',
            'type'    => 'email',
        )
    );

    $wp_customize->add_setting(
        'contact_phone',
        array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'contact_phone',
        array(
            'label'   => esc_html__( 'Phone Number', 'udiseplus' ),
            'section' => 'udiseplus_contact_section',
            'type'    => 'text',
        )
    );

    $wp_customize->add_setting(
        'contact_address',
        array(
            'default'           => '',
            'sanitize_callback' => 'wp_kses_post',
        )
    );

    $wp_customize->add_control(
        'contact_address',
        array(
            'label'   => esc_html__( 'Address', 'udiseplus' ),
            'section' => 'udiseplus_contact_section',
            'type'    => 'textarea',
        )
    );

    // Social Media
    $wp_customize->add_section(
        'udiseplus_social_section',
        array(
            'title'    => esc_html__( 'Social Media', 'udiseplus' ),
            'priority' => 130,
        )
    );

    $social_networks = array(
        'facebook'  => 'Facebook',
        'twitter'   => 'Twitter',
        'linkedin'  => 'LinkedIn',
        'instagram' => 'Instagram',
    );

    foreach ( $social_networks as $key => $label ) {
        $wp_customize->add_setting(
            $key . '_url',
            array(
                'default'           => '',
                'sanitize_callback' => 'esc_url_raw',
            )
        );

        $wp_customize->add_control(
            $key . '_url',
            array(
                'label'   => $label . ' ' . esc_html__( 'URL', 'udiseplus' ),
                'section' => 'udiseplus_social_section',
                'type'    => 'url',
            )
        );
    }
}
add_action( 'customize_register', 'udiseplus_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function udiseplus_customize_partial_blogname() {
    bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function udiseplus_customize_partial_blogdescription() {
    bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function udiseplus_customize_preview_js() {
    wp_enqueue_script( 'udiseplus-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), UDISEPLUS_VERSION, true );
}
add_action( 'customize_preview_init', 'udiseplus_customize_preview_js' );
