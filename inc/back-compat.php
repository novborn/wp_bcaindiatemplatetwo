<?php
/**
 * BCA India Template Two back compat functionality
 *
 * Prevents BCA India Template Two from running on WordPress versions prior to 4.4,
 * since this theme is not meant to be backward compatible beyond that and
 * relies on many newer functions and markup changes introduced in 4.4.
 *
 * @package WordPress
 * @subpackage BCA_India_Template_Two
 * @since BCA India Template Two 1.0
 */

/**
 * Prevent switching to BCA India Template Two on old versions of WordPress.
 *
 * Switches to the default theme.
 *
 * @since BCA India Template Two 1.0
 */
function bcaindiatemplatetwo_switch_theme() {
	switch_theme( WP_DEFAULT_THEME, WP_DEFAULT_THEME );

	unset( $_GET['activated'] );

	add_action( 'admin_notices', 'bcaindiatemplatetwo_upgrade_notice' );
}
add_action( 'after_switch_theme', 'bcaindiatemplatetwo_switch_theme' );

/**
 * Adds a message for unsuccessful theme switch.
 *
 * Prints an update nag after an unsuccessful attempt to switch to
 * BCA India Template Two on WordPress versions prior to 4.4.
 *
 * @since BCA India Template Two 1.0
 *
 * @global string $wp_version WordPress version.
 */
function bcaindiatemplatetwo_upgrade_notice() {
	printf(
		'<div class="error"><p>%s</p></div>',
		sprintf(
			/* translators: %s: The current WordPress version. */
			__( 'BCA India Template Two requires at least WordPress version 4.4. You are running version %s. Please upgrade and try again.', 'bcaindiatemplatetwo' ),
			$GLOBALS['wp_version']
		)
	);
}

/**
 * Prevents the Customizer from being loaded on WordPress versions prior to 4.4.
 *
 * @since BCA India Template Two 1.0
 *
 * @global string $wp_version WordPress version.
 */
function bcaindiatemplatetwo_customize() {
	wp_die(
		sprintf(
			/* translators: %s: The current WordPress version. */
			__( 'BCA India Template Two requires at least WordPress version 4.4. You are running version %s. Please upgrade and try again.', 'bcaindiatemplatetwo' ),
			$GLOBALS['wp_version']
		),
		'',
		array(
			'back_link' => true,
		)
	);
}
add_action( 'load-customize.php', 'bcaindiatemplatetwo_customize' );

/**
 * Prevents the Theme Preview from being loaded on WordPress versions prior to 4.4.
 *
 * @since BCA India Template Two 1.0
 *
 * @global string $wp_version WordPress version.
 */
function bcaindiatemplatetwo_preview() {
	if ( isset( $_GET['preview'] ) ) {
		wp_die(
			sprintf(
				/* translators: %s: The current WordPress version. */
				__( 'BCA India Template Two requires at least WordPress version 4.4. You are running version %s. Please upgrade and try again.', 'bcaindiatemplatetwo' ),
				$GLOBALS['wp_version']
			)
		);
	}
}
add_action( 'template_redirect', 'bcaindiatemplatetwo_preview' );
