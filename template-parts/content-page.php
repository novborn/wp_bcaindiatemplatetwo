<?php
/**
 * The template used for displaying page content
 *
 * @package WordPress
 * @subpackage BCA_India_Template_Two
 * @since BCA India Template Two 1.0
 */
?>

<?php include( 'content_detail_pages.php' ); ?>

    <!-- top para -->
    <section class="college-detail-banner">
        <div class="container-inner">
            <div class="college-name-block">
                <div class="college-logo-detail">
                  <img src="<?php echo $logo_url; ?>" alt="<?=$alt_title; ?>" width="45" height="44" />
                </div>
               <h1><?php echo $h1_title; ?></h1>
            </div>
            <div class="clg-banner-detail-block">
                <div class="star-loaction">
				
					<?php if(!empty($rating)) : ?>
                    <div class="star-block">
                        <span><?php echo $rating; ?></span>
                        <span class="star-icon"></span>
                    </div>
					 <?php endif; ?>
					
					<?php if( !empty($get_city) || !empty($state_name) ) : ?>
                    <div class="location-block">
                        <span><img src="<?php echo get_bloginfo('template_url'); ?>/images/location-icon.svg" alt="location" width="15" height="16"/></span>
                        <span><?php echo $get_city; ?>&nbsp;<?php  echo $state_name; ?>
						</span>
                    </div>
					 <?php endif; ?>
					
                </div>
                <div class="center-content-block">
                    
					<?php if(!empty($estd_in)) : ?>
					<div class="estd-block">
                       <span><img src="<?php echo get_bloginfo('template_url'); ?>/images/estd-icon.svg" alt="location" width="24" height="18"/></span>
                        <span>Estd In: <span><?php echo $estd_in; ?></span></span>
                    </div>
                    <?php endif; ?>
					
					<?php if(!empty($ranking)) : ?>
					<div class="ranking-block">
                         <span><img src="<?php echo get_bloginfo('template_url'); ?>/images/ranking-icon.svg" alt="location" width="20" height="24"/></span>
                        <span>NIRF BCA Ranking: <span><?php echo $ranking; ?></span></span>
                    </div>
                    <?php endif; ?>
				   
				   <?php if(!empty($accreditation)) : ?>
				   <div class="accre-block">
                          <span><img src="<?php echo get_bloginfo('template_url'); ?>/images/accer-icon.svg" alt="location" width="12" height="16"/></span>
                        <span>Accreditation: <span><?php echo $accreditation; ?></span></span>
                    </div>
					<?php endif; ?>
					
					
                </div>
                <div class="more-info-button">More Info</div>
                <div class="right-cta-block">
                    <a href="javascript:;" class="secondary-button-yellow apply-now-btn">Know More</a>
                    <a href="javascript:;" class="primary-button-yellow apply-now-btn">Apply Now</a>
                </div>
            </div>
        </div>
    </section>
	
	
	    <!-- more infor popup -->
    <section class="moreinfo-pupup-wrap">
        <!-- <div class="more-info-overlay"></div> -->
        <div class="moreinfo-body">
            <span class="close-mi-pupup">&times;</span>
            <div class="moreinfo-college-name">                
                <div class="mi-college-name"><?php echo $h1_title; ?></div>
                <div class="mi-college-logo"><img src="<?php echo $logo_url; ?>" alt="logo" width="45" height="44" /></div>
            </div>
			
			<?php if(!empty($rating)) : ?>
            <div class="mi-star-rating">
                <span><?php echo $rating; ?></span>
                <span class="star-icon"></span>
            </div>
			<?php endif; ?>
			
            <div class="mi-bottom-icons">
                <div class="mi-icon-left">
                    <div><img src="<?php echo get_bloginfo('template_url'); ?>/images/location-icon-blue.svg" alt="location" width="15" height="16"/></div>
                    <span class="location-text"><?php echo $get_city; ?> <?php echo $state_name; ?></span>
                </div>
				
				<?php if(!empty($estd_in)): ?>
                <div class="mi-icon-right">
                    <div><img src="<?php echo get_bloginfo('template_url'); ?>/images/pin-icon-blue.svg" alt="location" width="24" height="18"/></div>
                    <span>Estd In: <span><?php echo $estd_in; ?></span></span>
                </div>
				<?php endif; ?>
				
				<?php if(!empty($accreditation)): ?>
                <div class="mi-icon-left">
                    <div><img src="<?php echo get_bloginfo('template_url'); ?>/images/bookmark-icon-blue.svg" alt="location" width="12" height="16"/></div>
                    <span>Accreditation: <span><?php echo $accreditation; ?></span></span>
                </div>
				<?php endif; ?>
				
				<?php if(!empty($ranking)): ?>
                <div class="mi-icon-right">
                    <div><img src="<?php echo get_bloginfo('template_url'); ?>/images/rank-icon-blue.svg" alt="location" width="20" height="24"/></div>
                    <span>NIRF BCA Ranking: <span><?php echo $ranking; ?></span></span>
                </div>
				<?php endif; ?>
				
				
            </div>
        </div>
    </section>
    <!-- end more infor popup -->
	
    <section class="detail-tabs-outer">
        <!-- top tabs -->
        <div class="detail-tabs-block container-inner">
		
		
		 <!-- top TOC content 
            <div class="toc-icon">
                <span>
                    <img src="<?php //echo get_bloginfo('template_url'); ?>/images/toc-icon-n.svg" class="icon-n active-img" alt="toc" width="14" height="10">
                    <img src="<?php //echo get_bloginfo('template_url'); ?>/images/toc-icon-a.svg" class="icon-a" alt="toc" width="14" height="10">
                </span>
            </div>
           
            <div class="toc-top-block">
                    <h2>Table of Contents</h2>
                    <div class="table-content-inner">
                        <ul>
							<?php //get_template_part( 'template-parts/toc' ); ?>
                        </ul>
                    </div>
            </div>
             tabs -->
			
			
			
			
            <div class="top-tabs-detail">
               <?php get_template_part( 'template-parts/inner-menu' );  ?>
            </div>
			
			
        </div> 
    </section>    
    <!-- block overview -->
	

	<?php
	// body content pages
	if($cat_slug =="colleges"){
		get_template_part( 'template-parts/overview_page_content' ); 
	}
	
	if($cat_slug =="admission"){
		get_template_part( 'template-parts/adminssion_page_content' );
	}
	
	if($cat_slug =="placements"){
		get_template_part( 'template-parts/placements_page_content' );
	
	}
	?>


	<?php
	if($cat_slug =="colleges"){	
		get_template_part( 'template-parts/courses_by_college' ); 
	}
	?>

    <!-- Top colleges slider for Overview, Courses, Admission -->
    <section class="white-block mb-15 container-inner top-colleges-detail clg-detail" id="top_colleges_in_<?php strtolower(get_country_name()) ?>">
        <h3>Top BCA Colleges in <?php echo get_country_name(); ?></h3>
        <div class="college-slider-wrap container-inner">
            <div class="college-state-slider">
				<?php get_template_part( 'template-parts/top_colleges_card_slider' ); ?>
            </div>
        </div>
    </section>
    <!-- Top colleges -->


<?php
	if($cat_slug =="admission"){
	?>
  <!-- Top colleges -->
    <section class="white-block mb-15 container-inner top-colleges-detail clg-detail" id="admission_top_colleges_in_<?php strtolower(get_country_name()) ?>">
        <h3>Admission Updates of Top BCA Colleges in <?php echo get_country_name(); ?></h3>
        <div class="college-slider-wrap container-inner">
            <div class="college-state-slider">
				<?php get_template_part( 'template-parts/admission_pages_of_college_card_slider' ); ?>
            </div>
        </div>
    </section>
  <!-- Top colleges -->

<?php
	}
?>


<?php
	if($cat_slug =="placements"){
	?>
  <!-- Top colleges -->
    <section class="white-block mb-15 container-inner top-colleges-detail clg-detail" id="placements_top_colleges_in_<?php strtolower(get_country_name()) ?>">
        <h3>Placement Updates of Top BCA Colleges in <?php echo get_country_name(); ?></h3>
        <div class="college-slider-wrap container-inner">
            <div class="college-state-slider">
				<?php get_template_part( 'template-parts/placement_pages_of_college_card_slider' ); ?>
            </div>
        </div>
    </section>
  <!-- Top colleges -->

<?php
	}
?>





<?php
	if($cat_slug =="colleges"){

	$city_args = array(
				'post_type' => 'city',
				'post_status' => 'publish',
				'posts_per_page' => 30, 
				'orderby' => 'rand',
				'order' => 'ASC'
			);
			$n=1;
            $number=array();
			$city_posts = new WP_Query($city_args);
					
			if ($city_posts->have_posts()) :
					
	
	?>
	
    <!-- other cities colleges -->
    <section class="white-block mb-15 container-inner latest-update-block clg-detail" id="top_colleges_in_city">
        <h2>BCA Colleges in Top Cities of <?php echo get_country_name(); ?></h2>
        <div class="other-cities-colleges-wrap view-data">
            <div class="explore-courses-block">
                <ul>
				<?php
				
						while ($city_posts->have_posts()) : $city_posts->the_post();
							?>
							<li>
								<a href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?></a>
							</li>
							<?php
                            $number[]=$n;
                            $n++;
						endwhile;
						
						
					
				?>
                </ul>
            </div>
        </div>
    </section>
	<?php			
		endif;		
		wp_reset_postdata();
		
		// end cities script
		
		 $state_args = array(
				'post_type' => 'statepage',
				'post_status' => 'publish',
				'posts_per_page' => 30, 
				'orderby' => 'rand',
				'order' => 'ASC'
			);
				   
			$state_posts = new WP_Query($state_args);
					
			if ($state_posts->have_posts()) :
	?>
	
	 <!-- other states colleges -->
    <section class="white-block mb-15 container-inner latest-update-block clg-detail" id="top_colleges_in_city">
        <h2>BCA Colleges in Top States of <?php echo get_country_name(); ?></h2>
        <div class="other-cities-colleges-wrap view-data">
            <div class="explore-courses-block">
                <ul>
				<?php
					
						while ($state_posts->have_posts()) : $state_posts->the_post();
							?>
							<li>
								<a href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?></a>
							</li>
							<?php
						endwhile;
						
					
				?>
                </ul>
            </div>
        </div>

    </section>
	
	
<?php
		endif;		
		wp_reset_postdata();

    }   
?>	
	
	
	
	
	
    <!-- fixed ctas -->
    <section class="fixed-cta-block">
       <a href="javascript:;"  class="secondary-button apply-now-btn">Know More</a>
        <a href="javascript:;" class="primary-button apply-now-btn">Apply Now</a>
    </section>
   
  <?php get_template_part( 'template-parts/breadcrums' ); ?>