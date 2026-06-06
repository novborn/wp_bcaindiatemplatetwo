<?php
/**
 * BCA India Template Two functions and definitions
 *
 * Set up the theme and provides some helper functions, which are used in the
 * theme as custom template tags. Others are attached to action and filter
 * hooks in WordPress to change core functionality.
 
 * When using a child theme you can override certain functions (those wrapped
 * in a function_exists() call) by defining them first in your child theme's
 * functions.php file. The child theme's functions.php file is included before
 * the parent theme's file, so the child theme functions would be used.
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 * @link https://developer.wordpress.org/themes/advanced-topics/child-themes/
 *
 * Functions that are not pluggable (not wrapped in function_exists()) are
 * instead attached to a filter or action hook.
 *
 * For more information on hooks, actions, and filters,
 * {@link https://developer.wordpress.org/plugins/}
 *
 * @package WordPress
 * @subpackage BCA_India_Template_Two
 * @since BCA India Template Two 1.0
 */
/**
 * BCA India Template Two only works in WordPress 4.4 or later.
 */


require get_template_directory() . '/inc/india_listing_page_filter.php'; 
require get_template_directory() . '/inc/multiple_listing_page_filter.php'; 
require get_template_directory() . '/inc/state_listing_page_filter.php'; 
require get_template_directory() . '/inc/city_listing_page_filter.php'; 


require get_template_directory() . '/inc/top_search_section.php';
require get_template_directory() . '/inc/common-filter-script.php';
require get_template_directory() . '/inc/common-script.php';
require get_template_directory() . '/inc/ja_ajax_search.php';

require get_template_directory() . '/inc/api-lead-push.php'; 
require get_template_directory() . '/inc/custom-js-css.php'; 
require get_template_directory() . '/inc/custom-script.php'; 


if ( version_compare( $GLOBALS['wp_version'], '4.4-alpha', '<' ) ) {
	require get_template_directory() . '/inc/back-compat.php';
}

if ( ! function_exists( 'bcaindiatemplatetwo_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 *
	 * Create your own bcaindiatemplatetwo_setup() function to override in a child theme.
	 *
	 * @since BCA India Template Two 1.0
	 */
	function bcaindiatemplatetwo_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed at WordPress.org. See: https://translate.wordpress.org/projects/wp-themes/bcaindiatemplatetwo
		 * If you're building a theme based on BCA India Template Two, use a find and replace
		 * to change 'bcaindiatemplatetwo' to the name of your theme in all the template files
		 */
		load_theme_textdomain( 'bcaindiatemplatetwo' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for custom logo.
		 *
		 *  @since BCA India Template Two 1.2
		 */
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 240,
				'width'       => 240,
				'flex-height' => true,
			)
		);

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/reference/functions/add_theme_support/#post-thumbnails
		 */
		add_theme_support( 'post-thumbnails' );
			
			
		add_image_size( 'cp-thumb', 50, 50, true ); 
		
		set_post_thumbnail_size( 1200, 9999, true );

		// This theme uses wp_nav_menu() in two locations.
		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'bcaindiatemplatetwo' ),
				'footer'  => __( 'Footer Menu', 'bcaindiatemplatetwo' )
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'script',
				'style',
				'navigation-widgets',
			)
		);

		/*
		 * Enable support for Post Formats.
		 *
		 * See: https://wordpress.org/support/article/post-formats/
		 */
		 
		add_theme_support(
			'post-formats',
			array(
				'aside',
				'image',
				'video',
				'quote',
				'link',
				'gallery',
				'status',
				'audio',
				'chat',
			)
		);

		/*
		 * This theme styles the visual editor to resemble the theme style,
		 * specifically font, colors, icons, and column width.
		 */
		add_editor_style( array( 'css/editor-style.css', bcaindiatemplatetwo_fonts_url() ) );

		// Load regular editor styles into the new block-based editor.
		add_theme_support( 'editor-styles' );

		// Load default block styles.
		add_theme_support( 'wp-block-styles' );

		// Add support for responsive embeds.
		add_theme_support( 'responsive-embeds' );

		// Add support for custom color scheme.
		add_theme_support(
			'editor-color-palette',
			array(
				array(
					'name'  => __( 'Dark Gray', 'bcaindiatemplatetwo' ),
					'slug'  => 'dark-gray',
					'color' => '#1a1a1a',
				),
				array(
					'name'  => __( 'Medium Gray', 'bcaindiatemplatetwo' ),
					'slug'  => 'medium-gray',
					'color' => '#686868',
				),
				array(
					'name'  => __( 'Light Gray', 'bcaindiatemplatetwo' ),
					'slug'  => 'light-gray',
					'color' => '#e5e5e5',
				),
				array(
					'name'  => __( 'White', 'bcaindiatemplatetwo' ),
					'slug'  => 'white',
					'color' => '#fff',
				),
				array(
					'name'  => __( 'Blue Gray', 'bcaindiatemplatetwo' ),
					'slug'  => 'blue-gray',
					'color' => '#4d545c',
				),
				array(
					'name'  => __( 'Bright Blue', 'bcaindiatemplatetwo' ),
					'slug'  => 'bright-blue',
					'color' => '#007acc',
				),
				array(
					'name'  => __( 'Light Blue', 'bcaindiatemplatetwo' ),
					'slug'  => 'light-blue',
					'color' => '#9adffd',
				),
				array(
					'name'  => __( 'Dark Brown', 'bcaindiatemplatetwo' ),
					'slug'  => 'dark-brown',
					'color' => '#402b30',
				),
				array(
					'name'  => __( 'Medium Brown', 'bcaindiatemplatetwo' ),
					'slug'  => 'medium-brown',
					'color' => '#774e24',
				),
				array(
					'name'  => __( 'Dark Red', 'bcaindiatemplatetwo' ),
					'slug'  => 'dark-red',
					'color' => '#640c1f',
				),
				array(
					'name'  => __( 'Bright Red', 'bcaindiatemplatetwo' ),
					'slug'  => 'bright-red',
					'color' => '#ff675f',
				),
				array(
					'name'  => __( 'Yellow', 'bcaindiatemplatetwo' ),
					'slug'  => 'yellow',
					'color' => '#ffef8e',
				),
			)
		);

		// Indicate widget sidebars can use selective refresh in the Customizer.
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Add support for custom line height controls.
		add_theme_support( 'custom-line-height' );
	}
endif; // bcaindiatemplatetwo_setup()
add_action( 'after_setup_theme', 'bcaindiatemplatetwo_setup' );

/**
 * Sets the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 *
 * @since BCA India Template Two 1.0
 */
function bcaindiatemplatetwo_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'bcaindiatemplatetwo_content_width', 840 );
}
add_action( 'after_setup_theme', 'bcaindiatemplatetwo_content_width', 0 );

/**
 * Add preconnect for Google Fonts.
 *
 * @since BCA India Template Two 1.6
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed.
 * @return array URLs to print for resource hints.
 */
function bcaindiatemplatetwo_resource_hints( $urls, $relation_type ) {
	if ( wp_style_is( 'bcaindiatemplatetwo-fonts', 'queue' ) && 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'bcaindiatemplatetwo_resource_hints', 10, 2 );

/**
 * Registers a widget area.
 *
 * @link https://developer.wordpress.org/reference/functions/register_sidebar/
 *
 * @since BCA India Template Two 1.0
 */
function bcaindiatemplatetwo_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Social Topbar', 'bcaindiatemplatetwo' ),
			'id'            => 'social-topbar-1',
			'description'   => __( 'Appears at the bottom of the content on posts and pages.', 'bcaindiatemplatetwo' ),
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
		)
	);

	
	
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'bcaindiatemplatetwo' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Add widgets here to appear in your sidebar.', 'bcaindiatemplatetwo' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Page Sidebar', 'bcaindiatemplatetwo' ),
			'id'            => 'page-sidebar',
			'description'   => __( 'Appears at the bottom of the content on posts and pages.', 'bcaindiatemplatetwo' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Sidebar 3', 'bcaindiatemplatetwo' ),
			'id'            => 'sidebar-3',
			'description'   => __( 'Appears at the bottom of the content on posts and pages.', 'bcaindiatemplatetwo' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => __( 'Sidebar 4', 'bcaindiatemplatetwo' ),
			'id'            => 'sidebar-4',
			'description'   => __( 'Appears at the bottom of the content on posts and pages.', 'bcaindiatemplatetwo' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => __( 'Footer 1', 'bcaindiatemplatetwo' ),
			'id'            => 'footer_1',
			'description'   => __( 'Appears at the bottom of the content on posts and pages.', 'bcaindiatemplatetwo' ),
			'before_widget' => '<div class="footer-widget address-widget-box desktop">',
			'after_widget'  => '</div>',
			
		)
	);
	register_sidebar(
		array(
			'name'          => __( 'Footer 2', 'bcaindiatemplatetwo' ),
			'id'            => 'footer_2',
			'description'   => __( 'Appears at the bottom of the content on posts and pages.', 'bcaindiatemplatetwo' ),
			'before_widget' => '<div class="footer-widget address-widget-box">',
			'after_widget'  => '</div>',
			
		)
	);
	register_sidebar(
		array(
			'name'          => __( 'Footer 3', 'bcaindiatemplatetwo' ),
			'id'            => 'footer_3',
			'description'   => __( 'Appears at the bottom of the content on posts and pages.', 'bcaindiatemplatetwo' ),
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
		)
	);
	register_sidebar(
		array(
			'name'          => __( 'Footer 4', 'bcaindiatemplatetwo' ),
			'id'            => 'footer_4',
			'description'   => __( 'Appears at the bottom of the content on posts and pages.', 'bcaindiatemplatetwo' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	
	
}
add_action( 'widgets_init', 'bcaindiatemplatetwo_widgets_init' );

if ( ! function_exists( 'bcaindiatemplatetwo_fonts_url' ) ) :
	/**
	 * Register Google fonts for BCA India Template Two.
	 *
	 * Create your own bcaindiatemplatetwo_fonts_url() function to override in a child theme.
	 *
	 * @since BCA India Template Two 1.0
	 *
	 * @return string Google fonts URL for the theme.
	 */
	function bcaindiatemplatetwo_fonts_url() {
		$fonts_url = '';
		$fonts     = array();
		$subsets   = 'latin,latin-ext';

		/*
		 * translators: If there are characters in your language that are not supported
		 * by Merriweather, translate this to 'off'. Do not translate into your own language.
		 */
		if ( 'off' !== _x( 'on', 'Merriweather font: on or off', 'bcaindiatemplatetwo' ) ) {
			$fonts[] = 'Merriweather:400,700,900,400italic,700italic,900italic';
		}

		/*
		 * translators: If there are characters in your language that are not supported
		 * by Montserrat, translate this to 'off'. Do not translate into your own language.
		 */
		if ( 'off' !== _x( 'on', 'Montserrat font: on or off', 'bcaindiatemplatetwo' ) ) {
			$fonts[] = 'Montserrat:400,700';
		}

		/*
		 * translators: If there are characters in your language that are not supported
		 * by Inconsolata, translate this to 'off'. Do not translate into your own language.
		 */
		if ( 'off' !== _x( 'on', 'Inconsolata font: on or off', 'bcaindiatemplatetwo' ) ) {
			$fonts[] = 'Inconsolata:400';
		}

		if ( $fonts ) {
			$fonts_url = add_query_arg(
				array(
					'family'  => urlencode( implode( '|', $fonts ) ),
					'subset'  => urlencode( $subsets ),
					'display' => urlencode( 'fallback' ),
				),
				'https://fonts.googleapis.com/css'
			);
		}

		return $fonts_url;
	}
endif;

/**
 * Handles JavaScript detection.
 *
 * Adds a `js` class to the root `<html>` element when JavaScript is detected.
 *
 * @since BCA India Template Two 1.0
 */
function bcaindiatemplatetwo_javascript_detection() {
	echo "<script>(function(html){html.className = html.className.replace(/\bno-js\b/,'js')})(document.documentElement);</script>\n";
}
add_action( 'wp_head', 'bcaindiatemplatetwo_javascript_detection', 0 );

/**
 * Enqueues scripts and styles.
 *
 * @since BCA India Template Two 1.0
 */
function bcaindiatemplatetwo_scripts() {
	
	wp_enqueue_style( 'bcaindiatemplatetwo-style', get_stylesheet_uri(), array(), '24221239' );                           
	// Add Genericons, used in the main stylesheet.
	wp_enqueue_style( 'genericons', get_template_directory_uri() . '/genericons/genericons.css', array(), '24202208' );

	//theme css
	wp_enqueue_style( 'bcaindiatemplatetwo-slick', get_template_directory_uri() . '/css/slick.css', array(), '24222217' );
	wp_enqueue_style( 'bcaindiatemplatetwo-slick-theme', get_template_directory_uri() . '/css/slick-theme.min.css', array(), '24222218' );
	
	
	//theme js
	wp_enqueue_script( 'bcaindiatemplatetwo-new-jquery', get_template_directory_uri() . '/js/jquery.min.js', array(), '23221528', true );
	wp_enqueue_script( 'bcaindiatemplatetwo-scripts', get_template_directory_uri() . '/js/scripts.js', array(), '23281156', true );
	wp_enqueue_script( 'bcaindiatemplatetwo-slick-min', get_template_directory_uri() . '/js/slick-slick.min.js', array(), '23221530', true );
	
	//wp_enqueue_script( 'bcaindiatemplatetwo-validator', get_template_directory_uri() . '/js/validator.js', array(), '23191531', true );
	

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	if ( is_singular() && wp_attachment_is_image() ) {
		wp_enqueue_script( 'bcaindiatemplatetwo-keyboard-image-navigation', get_template_directory_uri() . '/js/keyboard-image-navigation.js', array( 'jquery' ), '20171530' );
	}

	wp_localize_script(
		'bcaindiatemplatetwo-script',
		'screenReaderText',
		array(
			'expand'   => __( 'expand child menu', 'bcaindiatemplatetwo' ),
			'collapse' => __( 'collapse child menu', 'bcaindiatemplatetwo' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'bcaindiatemplatetwo_scripts' );

/**
 * Enqueue styles for the block-based editor.
 *
 * @since BCA India Template Two 1.6
 */
function bcaindiatemplatetwo_block_editor_styles() {
	// Block styles.
	wp_enqueue_style( 'bcaindiatemplatetwo-block-editor-style', get_template_directory_uri() . '/css/editor-blocks.css', array(), '20201208' );
	// Add custom fonts.
	wp_enqueue_style( 'bcaindiatemplatetwo-fonts', bcaindiatemplatetwo_fonts_url(), array(), null );
}
add_action( 'enqueue_block_editor_assets', 'bcaindiatemplatetwo_block_editor_styles' );

/**
 * Adds custom classes to the array of body classes.
 *
 * @since BCA India Template Two 1.0
 *
 * @param array $classes Classes for the body element.
 * @return array (Maybe) filtered body classes.
 */
function bcaindiatemplatetwo_body_classes( $classes ) {
	// Adds a class of custom-background-image to sites with a custom background image.
	if ( get_background_image() ) {
		$classes[] = 'custom-background-image';
	}

	// Adds a class of group-blog to sites with more than 1 published author.
	if ( is_multi_author() ) {
		$classes[] = 'group-blog';
	}

	// Adds a class of no-sidebar to sites without active sidebar.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	return $classes;
}
add_filter( 'body_class', 'bcaindiatemplatetwo_body_classes' );

/**
 * Converts a HEX value to RGB.
 *
 * @since BCA India Template Two 1.0
 *
 * @param string $color The original color, in 3- or 6-digit hexadecimal form.
 * @return array Array containing RGB (red, green, and blue) values for the given
 *               HEX code, empty array otherwise.
 */
function bcaindiatemplatetwo_hex2rgb( $color ) {
	$color = trim( $color, '#' );

	if ( strlen( $color ) === 3 ) {
		$r = hexdec( substr( $color, 0, 1 ) . substr( $color, 0, 1 ) );
		$g = hexdec( substr( $color, 1, 1 ) . substr( $color, 1, 1 ) );
		$b = hexdec( substr( $color, 2, 1 ) . substr( $color, 2, 1 ) );
	} elseif ( strlen( $color ) === 6 ) {
		$r = hexdec( substr( $color, 0, 2 ) );
		$g = hexdec( substr( $color, 2, 2 ) );
		$b = hexdec( substr( $color, 4, 2 ) );
	} else {
		return array();
	}

	return array(
		'red'   => $r,
		'green' => $g,
		'blue'  => $b,
	);
}

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Block Patterns.
 */
require get_template_directory() . '/inc/block-patterns.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Add custom image sizes attribute to enhance responsive image functionality
 * for content images
 *
 * @since BCA India Template Two 1.0
 *
 * @param string $sizes A source size value for use in a 'sizes' attribute.
 * @param array  $size  Image size. Accepts an array of width and height
 *                      values in pixels (in that order).
 * @return string A source size value for use in a content image 'sizes' attribute.
 */
function bcaindiatemplatetwo_content_image_sizes_attr( $sizes, $size ) {
	$width = $size[0];

	if ( 840 <= $width ) {
		$sizes = '(max-width: 709px) 85vw, (max-width: 909px) 67vw, (max-width: 1362px) 62vw, 840px';
	}

	if ( 'page' === get_post_type() ) {
		if ( 840 > $width ) {
			$sizes = '(max-width: ' . $width . 'px) 85vw, ' . $width . 'px';
		}
	} else {
		if ( 840 > $width && 600 <= $width ) {
			$sizes = '(max-width: 709px) 85vw, (max-width: 909px) 67vw, (max-width: 984px) 61vw, (max-width: 1362px) 45vw, 600px';
		} elseif ( 600 > $width ) {
			$sizes = '(max-width: ' . $width . 'px) 85vw, ' . $width . 'px';
		}
	}

	return $sizes;
}
add_filter( 'wp_calculate_image_sizes', 'bcaindiatemplatetwo_content_image_sizes_attr', 10, 2 );

/**
 * Add custom image sizes attribute to enhance responsive image functionality
 * for post thumbnails
 *
 * @since BCA India Template Two 1.0
 *
 * @param string[]     $attr       Array of attribute values for the image markup, keyed by attribute name.
 *                                 See wp_get_attachment_image().
 * @param WP_Post      $attachment Image attachment post.
 * @param string|int[] $size       Requested image size. Can be any registered image size name, or
 *                                 an array of width and height values in pixels (in that order).
 * @return string[] The filtered attributes for the image markup.
 */
function bcaindiatemplatetwo_post_thumbnail_sizes_attr( $attr, $attachment, $size ) {
	if ( 'post-thumbnail' === $size ) {
		if ( is_active_sidebar( 'sidebar-1' ) ) {
			$attr['sizes'] = '(max-width: 709px) 85vw, (max-width: 909px) 67vw, (max-width: 984px) 60vw, (max-width: 1362px) 62vw, 840px';
		} else {
			$attr['sizes'] = '(max-width: 709px) 85vw, (max-width: 909px) 67vw, (max-width: 1362px) 88vw, 1200px';
		}
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'bcaindiatemplatetwo_post_thumbnail_sizes_attr', 10, 3 );

/**
 * Modifies tag cloud widget arguments to display all tags in the same font size
 * and use list format for better accessibility.
 *
 * @since BCA India Template Two 1.1
 *
 * @param array $args Arguments for tag cloud widget.
 * @return array The filtered arguments for tag cloud widget.
 */
function bcaindiatemplatetwo_widget_tag_cloud_args( $args ) {
	$args['largest']  = 1;
	$args['smallest'] = 1;
	$args['unit']     = 'em';
	$args['format']   = 'list';

	return $args;
}
add_filter( 'widget_tag_cloud_args', 'bcaindiatemplatetwo_widget_tag_cloud_args' );



function dm_remove_wp_block_library_css(){
wp_dequeue_style( 'wp-block-library' );
}
add_action( 'wp_enqueue_scripts', 'dm_remove_wp_block_library_css' );

function wp_custom_pagination($args = [], $class = 'pagination') {

if ($GLOBALS['wp_query']->max_num_pages <= 1) return;

$args = wp_parse_args( $args, [
		'title'              		 => '', // this should hide the title
        'mid_size'                   => 2,
        'prev_next'                  => false,
        'prev_text'                  => __('<i class="far fa-angle-right"></i>', 'textdomain'),
        'next_text'                  => __('<i class="far fa-angle-left"></i>', 'textdomain'),
        'screen_reader_text' => __('', 'textdomain'),
]);

$links       = paginate_links($args);
$next_link = get_previous_posts_link($args['next_text']);
$prev_link = get_next_posts_link($args['prev_text']);
$check_prev = (!empty($prev_link))?$prev_link:'<i class="far fa-angle-right"></i>';
$check_next = (!empty($next_link))?$next_link:'<i class="far fa-angle-left"></i>';
$template    = apply_filters( 'navigation_markup_template','<div class="pagination-wrapper centred text-center my-4">
            <ul class="pagination clearfix">
				<li class="page-item">%3$s</li>
                <li class="page-item">%4$s</li>
				<li class="page-item">%5$s</li>
            </ul>
    </div>', $args, $class);

echo sprintf($template, $class, $args['screen_reader_text'], $check_next, $links, $check_prev);

}


//====================================================================
add_action( 'wp_loaded', 'disable_wp_theme_update_loaded' );
function disable_wp_theme_update_loaded() {
    remove_action( 'load-update-core.php', 'wp_update_themes' );
    add_filter( 'pre_site_transient_update_themes', '__return_null' );
}
//====================================================================



function custom_filter_wpcf7_is_tel( $result, $tel ) { 
  $result = preg_match( '/^\(?\+?([0-9]{1,4})?\)?[-\. ]?(\d{10})$/', $tel );
  return $result; 
}

add_filter( 'wpcf7_is_tel', 'custom_filter_wpcf7_is_tel', 10, 2 );




// get only blog search results

function custom_search_filter($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_search()) {
        $query->set('paged', get_query_var('paged'));
    }
    return $query;
}
add_filter('pre_get_posts', 'custom_search_filter');



// add  custom logo
//function logo_size_change(){
	//remove_theme_support( 'custom-logo' );
	//add_theme_support( 'custom-logo', array(
	    //'flex-height' => true,
	    //'flex-width'  => true,
	//) );
//}
//add_action( 'after_setup_theme', 'logo_size_change', 11 );



// custom post slug remove from url
/*
function rewrite_rules_for_removing_post_type_slug()
{
    add_rewrite_rule(
        '(.?.+?)(?:/([0-9]+))?/?$',
        'index.php?college=$matches[1]/$matches[2]&post_type=college',
        'bottom'
    );
}

add_action('init', 'rewrite_rules_for_removing_post_type_slug', 1, 1);
*/