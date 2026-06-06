<?php
/**
Template Name: Specializations Page Template
**/
?>

<?php get_header(); ?>
  

		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
				<!--
				<section class="container-inner listing-top">
				<?php //echo get_the_content(); ?>
				</section>
				-->
		<?php endwhile; else : ?>
				<section class="container-inner listing-top">
				<p><?php esc_html_e( 'Sorry, no posts matched your criteria.' ); ?></p>
				</section>
		<?php endif; ?>
    

    <!-- College overview page list -->
    <section class="container-inner">
        <div class="listing-bottom listing-with-logo">
			
			<?php get_template_part( 'template-parts/specializations_pages_list' ); ?>
			
		</div>        
    </section>


	<!-- fixed ctas -->
    <section class="fixed-cta-block">
       <a href="javascript:;"  class="secondary-button apply-now-btn">Know More</a>
        <a href="javascript:;" class="primary-button apply-now-btn">Apply Now</a>
    </section>
   

<?php get_template_part( 'template-parts/breadcrums' ); ?>
    
<?php get_footer(); ?>




			