<?php
/**
Template Name: Home Page
**/
?>

<?php get_header(); ?>

<?php get_template_part( 'template-parts/hero_section' ); ?>
  
  
	<!-- Explore college body -->
    <section class="college-body-home">
        <div class="college-body-home-inner">
   
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
				<?php echo get_the_content(); ?>
		<?php endwhile; else : ?>
				<p><?php esc_html_e( 'Sorry, no posts matched your criteria.' ); ?></p>
		<?php endif; ?>
		
        </div>
    </section>
	
    <!-- Top BCA Colleges by Cities -->	
	   <section class="top-college-city">
        <h2>BCA Colleges in Top Cities of <?php echo get_country_name(); ?></h2>
			<div class="college-slider-wrap container-inner">
				<div class="college-city-slider">
				<?php get_template_part( 'template-parts/top_colleges_by_cities_slider' ); ?>	
				</div>
			</div>
    </section>
	
	
	
	<!-- Top BCA Colleges by States -->	
	   <section class="top-college-city">
        <h2>BCA Colleges in Top States of <?php echo get_country_name(); ?></h2>
			<div class="college-slider-wrap container-inner">
				<div class="college-city-slider">
				<?php get_template_part( 'template-parts/top_colleges_by_states_slider' ); ?>	
				</div>
			</div>
    </section>
	
	
	
    <!-- Top BCA colleges -->
    <section class="top-colleges-state">
        <h2>Top BCA Colleges in <?php echo get_country_name(); ?></h2>
        <div class="college-slider-wrap container-inner">
            <div class="college-state-slider">
			<?php get_template_part( 'template-parts/top_colleges_card_slider' ); ?>
		   </div>
        </div>
    </section>

<?php get_footer(); ?>