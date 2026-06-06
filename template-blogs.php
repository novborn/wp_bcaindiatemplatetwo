<?php
/**
Template Name: Blogs Template
**/
?>

<?php get_header(); ?>
  
<section class="filter-wrap-outer container-inner">
        <h1 class="filter-head"><?php echo get_the_title(); ?>:</h1>
        <div class="filter-wrap-inner">
            <aside class="filter-cards">
				<?php get_template_part( 'template-parts/content', 'blogs' ); ?>
            </aside>

			 <aside class="filter-left">
              <?php get_template_part( 'blog', 'sidebar' ); ?>
            </aside>
        </div>       
    </section>
	
<!-- fixed ctas -->
    <section class="fixed-cta-block">
       <a href="javascript:;"  class="secondary-button apply-now-btn">Know More</a>
        <a href="javascript:;" class="primary-button apply-now-btn">Apply Now</a>
    </section>

<?php get_template_part( 'template-parts/breadcrums' ); ?>
    
<?php get_footer(); ?>




			