<?php include( 'content_detail_pages.php' ); ?>


  <?php  if(!empty( get_post_meta(get_the_ID(), 'admission_introduction', true) )){  ?>
    <section class="overview-user container-inner white-block" id="admission_introduction"><?php printf('Last Updated on %s', $last_updated_date); ?></section>
        <section class="white-block mb-15 container-inner overview-block clg-detail">
		 
			 <div class="block-data-top block-data-overview">
			 <?php echo get_post_meta(get_the_ID(), 'admission_introduction', true); ?>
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

  <?php  if(!empty( get_post_meta(get_the_ID(), 'admission_dates', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="admission_dates">
			
			<?php echo get_post_meta(get_the_ID(), 'admission_dates', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>

    <?php  if(!empty( get_post_meta(get_the_ID(), 'admission_eligibility', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="admission_eligibility">
			
			<?php echo get_post_meta(get_the_ID(), 'admission_eligibility', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>

  
      <?php  if(!empty( get_post_meta(get_the_ID(), 'admission_application_form', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="admission_application_form">
			
			<?php echo get_post_meta(get_the_ID(), 'admission_application_form', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>

  
   <?php  if(!empty( get_post_meta(get_the_ID(), 'admission_process', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="admission_process">
			
			<?php echo get_post_meta(get_the_ID(), 'admission_process', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>


   <?php  if(!empty( get_post_meta(get_the_ID(), 'admission_documents_required', true) )){  ?>
        <section class="white-block mb-15 container-inner overview-block clg-detail" id="admission_documents_required">
			
			<?php echo get_post_meta(get_the_ID(), 'admission_documents_required', true); ?>
			
			<!--<div class="show-less show-less-button"><span>Show More</span></div>-->
        </section>
  <?php  } ?>


 <?php   if( !empty( get_post_meta(get_the_ID(), 'admission_faqs', true) ) ){  ?>

   <!-- bca faqs -->
    <section class="white-block mb-15 container-inner latest-update-block clg-detail" id="admission_faqs">
        <h2><?php echo $college_popular_name; ?> BCA Admission FAQs</h2>
        <div class="faqs-wrap view-data">
		
		<?php
		
		$jsonData =  get_post_meta(get_the_ID(), 'admission_faqs', true);	 
		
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