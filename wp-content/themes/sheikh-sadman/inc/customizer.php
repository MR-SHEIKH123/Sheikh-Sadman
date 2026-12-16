<?php
/**
 * Customizer additions for the Sheikh Sadman theme.
 *
 * Adds an editable Profile Photo control (Appearance -> Customize -> Profile
 * Photo) and a helper that templates use to resolve the photo URL, so the
 * image is manageable from wp-admin without editing template files.
 *
 * @package Sheikh_Sadman
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Profile Photo Customizer section, setting and control.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 */
function sheikh_sadman_customize_register( $wp_customize ) {

	$wp_customize->add_section(
		'sheikh_sadman_profile',
		array(
			'title'       => __( 'Profile Photo', 'sheikh-sadman' ),
			'description' => __( 'Upload the photo shown in the hero and About sections. If left empty, the bundled image is used.', 'sheikh-sadman' ),
			'priority'    => 30,
		)
	);

	$wp_customize->add_setting(
		'sheikh_sadman_profile_photo',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'sheikh_sadman_profile_photo',
			array(
				'label'    => __( 'Profile Photo', 'sheikh-sadman' ),
				'section'  => 'sheikh_sadman_profile',
				'settings' => 'sheikh_sadman_profile_photo',
			)
		)
	);
}
add_action( 'customize_register', 'sheikh_sadman_customize_register' );

/**
 * Resolve the profile photo URL.
 *
 * Uses the Customizer setting first, then the bundled fallback image, so
 * templates never depend on a hardcoded filename.
 *
 * @return string Profile photo URL.
 */
function sheikh_sadman_profile_photo_url() {
	$custom = get_theme_mod( 'sheikh_sadman_profile_photo' );
	if ( $custom ) {
		return $custom;
	}
	return get_template_directory_uri() . '/assets/img/sheikh-sadman.jpg';
}
