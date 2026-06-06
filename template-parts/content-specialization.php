<?php
/**
 * The template used for displaying page content
 *
 * @package WordPress
 * @subpackage BCA_CLD_City
 * @since BCA CLD City 1.0
 */
?>


<?php include( 'content_detail_pages.php' ); ?>

    <!-- top para -->
    <section class="college-detail-banner">
        <div class="container-inner">
            <div class="college-name-block">
                <div class="college-logo-detail">
                  <img src="<?php echo $logo_url; ?>" alt="<?php echo $alt_title; ?>" width="45" height="44" />
                </div>
				
				<?php if(!empty($h1_title)) : ?>
                <h1><?php echo $h1_title; ?></h1>
			    <?php endif; ?>	
			   
            </div>
            <div class="clg-banner-detail-block">
                <div class="star-loaction">
				
				<?php if(!empty($rating)) : ?>
                    <div class="star-block">
                        <span><?php echo $rating; ?></span>
                        <span class="star-icon"></span>
                    </div>
				 <?php endif; ?>	
					
				<?php if(!empty($get_city)) : ?>
                    <div class="location-block">
                        <span><img src="<?php echo get_bloginfo('template_url'); ?>/images/location-icon.svg" alt="location" width="15" height="16"/></span>
                      <span><?php echo $get_city; ?>&nbsp;<?php  echo $state_name; ?>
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
			
			<?php if(!empty($rating)): ?>
            <div class="mi-star-rating">
                <span><?php echo $rating; ?></span>
                <span class="star-icon"></span>
            </div>
			<?php endif; ?>
			
            <div class="mi-bottom-icons">
			
			
				<?php if(!empty($get_city)) : ?>
                <div class="mi-icon-left">
                    <div><img src="<?php echo get_bloginfo('template_url'); ?>/images/location-icon-blue.svg" alt="location" width="15" height="16"/></div>
                    <span class="location-text"><?php echo $get_city; ?> <?php echo $state_name; ?></span>
                </div>
				<?php endif; ?>
				
				<?php if(!empty($estd_in)) : ?>
                <div class="mi-icon-right">
                    <div><img src="<?php echo get_bloginfo('template_url'); ?>/images/pin-icon-blue.svg" alt="location" width="24" height="18"/></div>
                    <span>Estd In: <span><?php echo $estd_in; ?></span></span>
                </div>
				<?php endif; ?>
				
				<?php if(!empty($accreditation)) : ?>
                <div class="mi-icon-left">
                    <div><img src="<?php echo get_bloginfo('template_url'); ?>/images/bookmark-icon-blue.svg" alt="location" width="12" height="16"/></div>
                    <span>Accreditation: <span><?php echo $accreditation; ?></span></span>
                </div>
				<?php endif; ?>
				
				<?php if(!empty($ranking)) : ?>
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
	

  <?php  if(!empty( get_post_meta(get_the_ID(), 'course_introduction', true) )){  ?>
    <section class="overview-user container-inner white-block" id="course_introduction"><?php printf('Last Updated on %s', $last_updated_date); ?></section>
        <section class="white-block mb-15 container-inner overview-block clg-detail">
			
			<div class="block-data-top block-data-overview">
			<?php echo get_post_meta(get_the_ID(), 'course_introduction', true); ?>
			</div>
			
			<div class="show-less show-less-button"><span>Show More</span></div>
        </section>
    <?php  
	
	
	} ?>


    <!-- latest update block 
    <section class="white-block mb-15 container-inner latest-update-block clg-detail" id="detail-latest-update">
        <h2>LPU BCA Latest Update</h2>
        <div class="yellow-box-detail view-data">
            <div class="date-detail-block">
                <span class="date-line">August 23, 2023 12:30 PM</span>
                <span class="detail-line">Three students of LPU B.Des courses got placed in NxtWave (Ed-Tech startups) with an annual package of Rs 12 LPA.</span>
            </div>
            <div class="date-detail-block">
                <span class="date-line">August 23, 2023 12:30 PM</span>
                <span class="detail-line">Three students of LPU B.Des courses got placed in NxtWave (Ed-Tech startups) with an annual package of Rs 12 LPA.</span>
            </div>
            <div class="date-detail-block">
                <span class="date-line">August 23, 2023 12:30 PM</span>
                <span class="detail-line">Three students of LPU B.Des courses got placed in NxtWave (Ed-Tech startups) with an annual package of Rs 12 LPA.</span>
            </div>
        </div>
        <div class="show-less show-less-button"><span>Show More</span></div>
    </section>
    -->

    <!-- Table of Contents -->
    <section class="white-block mb-15 container-inner table-content-block clg-detail">
        <h2>Table of Contents</h2>
        <div class="table-content-inner">
            <ul>
                <?php get_template_part( 'template-parts/toc' ); ?>
            </ul>
        </div>
    </section>


<?php  if(!empty( get_post_meta(get_the_ID(), 'course_highlights', true) )){  ?>
 <!-- BCA Highlights -->
    <section class="white-block mb-15 container-inner latest-update-block clg-detail" id="course_highlights">
    <?php echo get_post_meta(get_the_ID(), 'course_highlights', true); ?>
   	<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
    </section>
<?php  } ?>

<?php  if(!empty( get_post_meta(get_the_ID(), 'course_syllabus', true) )){  ?>
 <!-- BCA Highlights -->
    <section class="white-block mb-15 container-inner latest-update-block clg-detail" id="course_syllabus">
    <?php echo get_post_meta(get_the_ID(), 'course_syllabus', true); ?>
   	<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
    </section>
<?php  } ?>

<?php  if(!empty( get_post_meta(get_the_ID(), 'course_important_topics', true) )){  ?>
 <!-- BCA Highlights -->
    <section class="white-block mb-15 container-inner latest-update-block clg-detail" id="course_important_topics">
    <?php echo get_post_meta(get_the_ID(), 'course_important_topics', true); ?>
   	<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
    </section>
<?php  } ?>

 <?php   if( !empty( get_post_meta(get_the_ID(), 'course_faqs', true) ) ){  ?>

   <!-- bca faqs -->
    <section class="white-block mb-15 container-inner latest-update-block clg-detail" id="course_faqs">
       <h2><?php echo $college_popular_name; ?> BCA Course FAQs</h2>
        <div class="faqs-wrap view-data">
		
		<?php
		
		$jsonData =  get_post_meta(get_the_ID(), 'course_faqs', true);	 
		
		$array = json_decode($jsonData, true);
		
		//echo "<pre>";
		//print_r($array);
		//echo "</pre>";
		
			if (!empty($array)) {
				foreach ($array as $faq) {
					?>
					<div class="accord-head"><?php echo esc_html($faq['question']); ?></div>
					<div class="accord-content"><?php echo esc_html($faq['answer']); ?></div>
					<?php	
				}
			}


			?>
		</div>
       <!-- <div class="show-less show-less-button"><span>Show More</span></div>-->
    </section>

<?php }  ?>


    <!-- Top colleges -->
    <section class="white-block mb-15 container-inner top-colleges-detail clg-detail college_slider" id="top_colleges_in_<?php echo get_country_name(); ?>">
        <h3>Top BCA Colleges in <?php echo get_country_name(); ?></h3>
        <div class="college-slider-wrap container-inner">
            <div class="college-state-slider">
				<?php get_template_part( 'template-parts/top_colleges_card_slider' ); ?>
            </div>
        </div>
    </section>
    <!-- Top colleges -->


   <!-- fixed ctas -->
    <section class="fixed-cta-block">
        <a href="javascript:;" class="secondary-button apply-now-btn">Know More</a>
        <a href="javascript:;" class="primary-button apply-now-btn">Apply Now</a>
    </section>
   
  <?php get_template_part( 'template-parts/breadcrums' ); ?> 
   
   
	

