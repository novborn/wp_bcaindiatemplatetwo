<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package WordPress
 * @subpackage BCA_India_Template_Two
 * @since BCA India Template Two 1.0
 */

get_header(); ?>

	
				<section class="container-inner listing-top mb-15">
				<h1><?php _e( '404 error', 'bcaindiatemplatetwo' ); ?></h1>
				<h2><?php _e( 'Oops! That page can&rsquo;t be found.', 'bcaindiatemplatetwo' ); ?></h2>
				<p><?php _e( 'It looks like nothing was found at this location. Go to Home Page', 'bcaindiatemplatetwo' ); ?></p>
				<a href="<?php echo home_url(); ?>" class="primary-button">Home Page</a>
				<?php //get_search_form(); ?>
				
				</section>
		
<?php get_footer(); ?>
