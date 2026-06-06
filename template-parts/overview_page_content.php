<?php include( 'content_detail_pages.php' ); ?>

  <?php  if(!empty( get_post_meta(get_the_ID(), 'overview_introduction', true) )){  ?>
    <section class="overview-user container-inner white-block" id="overview_introduction">
	     <?php printf('Last Updated on %s', $last_updated_date); ?></section>
        
		<section class="white-block mb-15 container-inner overview-block clg-detail">
			
			<div class="block-data-top block-data-overview">
			 <?php echo get_post_meta(get_the_ID(), 'overview_introduction', true); ?>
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

  <?php  if(!empty( get_post_meta(get_the_ID(), 'overview_highlights', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="overview_highlights">
			
			<?php echo get_post_meta(get_the_ID(), 'overview_highlights', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>

  
  <?php  if(!empty( get_post_meta(get_the_ID(), 'overview_specializations_and_fees', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="overview_specializations_and_fees">
			
			<?php echo get_post_meta(get_the_ID(), 'overview_specializations_and_fees', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>
  
  
    <?php  if(!empty( get_post_meta(get_the_ID(), 'overview_admission_dates', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="overview_admission_dates">
			
			<?php echo get_post_meta(get_the_ID(), 'overview_admission_dates', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>
  
  
   <?php  if(!empty( get_post_meta(get_the_ID(), 'overview_admission', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="overview_admission">
			
			<?php echo get_post_meta(get_the_ID(), 'overview_admission', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>
  
    <?php  if(!empty( get_post_meta(get_the_ID(), 'overview__entrance_exam_accepted', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="overview__entrance_exam_accepted">
			
			<?php echo get_post_meta(get_the_ID(), 'overview__entrance_exam_accepted', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>
  
  
      <?php  if(!empty( get_post_meta(get_the_ID(), 'overview_ranking', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="overview_ranking">
			
			<?php echo get_post_meta(get_the_ID(), 'overview_ranking', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>
  
   <?php  if(!empty( get_post_meta(get_the_ID(), 'overview_placements', true) )){  ?>
        <!--<section class="white-block mb-15 container-inner overview-block clg-detail" id="overview_placements">
			
			<?php //echo get_post_meta(get_the_ID(), 'overview_placements', true); ?>
			
			<div class="show-less show-less-button"><span>Show More</span></div>
        </section>-->
   <?php  } ?>
  
 

 <?php   if( !empty( get_post_meta(get_the_ID(), 'overview_faqs', true) ) ){  ?>

   <!-- bca faqs -->
    <section class="white-block mb-15 container-inner latest-update-block clg-detail" id="overview_faqs">
        <h2><?php echo $college_popular_name; ?> BCA FAQs</h2>
        <div class="faqs-wrap view-data">
		
		<?php
		
		$jsonData =  get_post_meta(get_the_ID(), 'overview_faqs', true);

		$array = json_decode(trim($jsonData), true);
		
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
  
  

   <section class="white-block mb-15 container-inner location-detail clg-detail" id="college_address">
        <div class="location-block-map container-inner">
            <div class="location-detail-left">
                    <?php
					
						// check valid website
						function isUrlWorking($website) {
							$ch = curl_init($website);
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
							curl_setopt($ch, CURLOPT_TIMEOUT, 10);
							curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
							curl_exec($ch);
							$responseCode = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
							curl_close($ch);
							
							return ($responseCode >= 200 && $responseCode < 400);
						}
					
                        $college_name = get_post_meta(get_the_ID(), 'college_name', true);
                        $address = get_post_meta(get_the_ID(), 'address', true);
                        $email = get_post_meta(get_the_ID(), 'email', true);
                        $phone = get_post_meta(get_the_ID(), 'phone', true);
                        $website = get_post_meta(get_the_ID(), 'website', true);

                        if(!empty($address)){
                            $get_map_address =  $college_name. ", " .$address;
                        }else{
                            $get_map_address = $college_name;
                        }
                    ?>
                  
                    <div class="location-detail-left">

                        <?php if(!empty($college_name)): ?>
                        <h2><?php echo $college_name; ?></h2>
                        <?php endif; ?>

                        <?php if(!empty($address)): ?>
                        <p><strong>Address:</strong> <?php echo $address; ?></p>
                        <?php endif; ?>
                        
                         <?php if(!empty($email)): ?>
                        <p><strong>Email:</strong> <?php echo $email; ?></p>
                        <?php endif; ?>

                        <?php if(!empty($phone)): ?>
                        <p><strong>Phone:</strong> <?php echo $phone; ?></p>
                        <?php endif; ?>


						
						<?php if(!empty($website)): ?>
						   <?php if (isUrlWorking($website)): ?>
								
								<p><strong>Website:&nbsp</strong><a target="_blank" rel="nofollow" href="<?php echo "https://".$website; ?>"><?php echo $website; ?></a></p>
								
							<?php endif; ?>
						<?php endif; ?>
						
						
						

                    </div>     
            </div>
            <div class="location-detail-right">
               
				<div class="mapouter"><div class="gmap_canvas"><iframe class="gmap_iframe" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?hl=en&amp;q=<?php echo $get_map_address; ?>&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe></div><style>.mapouter{position:relative;text-align:right;width:100%;height:250px;}.gmap_canvas {overflow:hidden;background:none!important;width:100%;height:250px;}.gmap_iframe {width:600px!important;height:400px!important;}</style></div>
				
            </div>
        </div>
    </section>
