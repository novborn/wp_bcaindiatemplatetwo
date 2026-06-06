<?php
/**
 * The template for displaying pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages and that
 * other "pages" on your WordPress site will use a different template.
 *
 * @package WordPress
 * @subpackage BCA_India_Template_Two
 * @since BCA India Template Two 1.0
 */

get_header(); ?>


		<?php
		// Start the loop.
		while ( have_posts() ) :
			the_post();
			
			get_template_part( 'template-parts/content', 'page' );

		endwhile;
		?>




<?php get_footer(); ?>
