<?php
/**
 * The template for displaying all blog posts, attachments and custom post type pages - city and specialization
 *
 * @package WordPress
 * @subpackage BCA_India_Template_Two
 * @since BCA India Template Two 1.0
 */

get_header(); ?>
    <section class="college-body-home">
        <div class="college-body-home-inner">
   
	<?php
	
		if( get_post_type(get_the_ID())=='specialization' ){
		
				the_post();
				
				get_template_part( 'template-parts/content', 'specialization' );

			
		}elseif( get_post_type(get_the_ID())=='course' ){
		
				
				the_post();
				
				get_template_part( 'template-parts/content', 'courses' );

		
		
		}elseif( get_post_type(get_the_ID())=='city' ){
			
			
			if(get_the_content()){
				?>
					<section class="container-inner listing-top">
						<div class="city-filter-page clg-detail">
							
							<div class="block-data-top block-data-overview">
								<?php echo get_the_content(); ?>
							</div>
							
							<div class="show-less show-less-button"><span>Show More</span></div>
					     </div>
					
					</section>	
						
				<?php 
			}
			
			get_template_part( 'template-parts/city_custom_filter_page' ); 

			
		}elseif( get_post_type(get_the_ID())=='statepage' ){
			
			
			if(get_the_content()){
				?>
					<section class="container-inner listing-top">
						<div class="city-filter-page clg-detail">
							
							<div class="block-data-top block-data-overview">
								<?php echo get_the_content(); ?>
							</div>
							
							<div class="show-less show-less-button"><span>Show More</span></div>
					     </div>
					
					</section>	
						
				<?php 
			}
			
			get_template_part( 'template-parts/state_custom_filter_page' ); 

			
		}else{
			
			// Start the loop.
			while ( have_posts() ) :
			
				the_post();

				// Include the single post content template.
				get_template_part( 'template-parts/content', 'single' );
				
				
			endwhile;
			
		}
		?>

        </div>
    </section>

<?php get_footer(); ?>
