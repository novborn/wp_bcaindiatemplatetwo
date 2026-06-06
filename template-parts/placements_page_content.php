<?php include( 'content_detail_pages.php' ); ?>

  <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_introduction', true) )){  ?>
    <section class="overview-user container-inner white-block" id="placement_introduction"><?php printf('Last Updated on %s', $last_updated_date); ?></section>
        <section class="white-block mb-15 container-inner overview-block clg-detail">
		
			<div class="block-data-top block-data-overview">
			<?php echo get_post_meta(get_the_ID(), 'placement_introduction', true); ?>
			</div>
				
			<div class="show-less show-less-button"><span>Show More</span></div>
        </section>
    <?php  } ?>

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

  <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_highlights', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="placement_highlights">
			
			<?php echo get_post_meta(get_the_ID(), 'placement_highlights', true); ?>
			
				<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>
  
  <?php  if(!empty( get_post_meta(get_the_ID(), 'placements_trends', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="placements_trends">
			
			<?php echo get_post_meta(get_the_ID(), 'placements_trends', true); ?>
			
				<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>
  
    <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_highest_package_trends', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="placement_highest_package_trends">
			
			<?php echo get_post_meta(get_the_ID(), 'placement_highest_package_trends', true); ?>
			
				<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>
  
     <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_average_package_trends', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="placement_average_package_trends">
			
			<?php echo get_post_meta(get_the_ID(), 'placement_average_package_trends', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>
  
       <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_company_wise_mba_placement', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="placement_company_wise_mba_placement">
			
			<?php echo get_post_meta(get_the_ID(), 'placement_company_wise_mba_placement', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>
  
  
  
   <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_top_recruiters', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="placement_top_recruiters">
			
			<?php echo get_post_meta(get_the_ID(), 'placement_top_recruiters', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>
  
  
  
      <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_placement_cell', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="placement_placement_cell">
			
			<?php echo get_post_meta(get_the_ID(), 'placement_placement_cell', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>
  
      <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_internship', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="placement_internship">
			
			<?php echo get_post_meta(get_the_ID(), 'placement_internship', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>
  
    
      <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_alumni_network', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="placement_alumni_network">
			
			<?php echo get_post_meta(get_the_ID(), 'placement_alumni_network', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>
  
  
 <?php   if( !empty( get_post_meta(get_the_ID(), 'placements_faqs', true) ) ){  ?>

   <!-- bca faqs -->
    <section class="white-block mb-15 container-inner latest-update-block clg-detail" id="placements_faqs">
        <h2><?php echo $college_popular_name; ?> BCA Placements FAQs</h2>
        <div class="faqs-wrap view-data">
		
		<?php
		
		$jsonData =  get_post_meta(get_the_ID(), 'placements_faqs', true);	 
		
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
        	<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
    </section>

<?php }  ?>