	<?php 

	include( 'content_detail_pages.php' ); 

	$college_popular_name ='';

	?>					
					
						<?php if($cat_slug =="colleges"): ?>
							
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'overview_introduction', true) )):  ?>
								<li><a href="#overview_introduction"><?php echo $college_popular_name; ?>Introduction</a></li>
							  <?php endif; ?>
							  
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'overview_highlights', true) )):  ?>
								<li><a href="#overview_highlights"><?php echo $college_popular_name; ?>Highlights</a></li>
							  <?php endif; ?>
                              
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'overview_specializations_and_fees', true) )):  ?>
								<li><a href="#overview_specializations_and_fees"><?php echo $college_popular_name; ?>Specializations & fees</a></li>
							  <?php endif; ?>
                              
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'overview_admission_dates', true) )):  ?>
								<li><a href="#overview_admission_dates"><?php echo $college_popular_name; ?>Admission Dates</a></li>
							  <?php endif; ?>
							
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'overview_admission', true) )):  ?>
								<li><a href="#overview_admission"><?php echo $college_popular_name; ?>Admission</a></li>
							  <?php endif; ?>
							
							 <?php  if(!empty( get_post_meta(get_the_ID(), 'overview__entrance_exam_accepted', true) )):  ?>
								<li><a href="#overview__entrance_exam_accepted"><?php echo $college_popular_name; ?>Entrance Exam Accepted</a></li>
							 <?php endif; ?>	
							
							 <?php  if(!empty( get_post_meta(get_the_ID(), 'overview_ranking', true) )):  ?>
								<li><a href="#overview_ranking"><?php echo $college_popular_name; ?>Ranking</a></li>
							 <?php endif; ?>	
				
							 <?php  if(!empty( get_post_meta(get_the_ID(), 'overview_placements', true) )):  ?>
								<!--<li><a href="#overview_placements"><?php //echo $college_popular_name; ?>Placements</a></li>-->
							 <?php endif; ?>

							 <?php  if(!empty( get_post_meta(get_the_ID(), 'overview_faqs', true) )):  ?>
								<li><a href="#overview_faqs"><?php echo $college_popular_name; ?>FAQs</a></li>
							 <?php endif; ?>
							
							 <?php  if(!empty( get_post_meta(get_the_ID(), 'college_address', true) )):  ?>
								<li><a href="#college_address">College Address</a></li>
							 <?php endif; ?>
							
							<!--
							<li><a href="#top_colleges_in_<?php echo strtolower(get_country_name()); ?>">Top BCA Colleges in <?php echo get_country_name(); ?></a></li>
							<li><a href="#top_colleges_in_city">BCA Colleges in Other Cities of <?php echo get_country_name(); ?></a></li>
						-->
						<?php endif; ?>
						
						
						
						<?php if($cat_slug =="admission"): ?>
							
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'admission_introduction', true) )):  ?>
								<li><a href="#admission_introduction"><?php echo $college_popular_name; ?>Introduction</a></li>
							  <?php endif; ?>
							  
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'admission_dates', true) )):  ?>
								<li><a href="#admission_dates"><?php echo $college_popular_name; ?>BCA Admission Dates</a></li>
							  <?php endif; ?>
								
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'admission_eligibility', true) )):  ?>
								<li><a href="#admission_eligibility"><?php echo $college_popular_name; ?>BCA Admission Eligibility</a></li>
							  <?php endif; ?>
							
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'admission_application_form', true) )):  ?>
								<li><a href="#admission_application_form"><?php echo $college_popular_name; ?>BCA Admission Application Form</a></li>
							  <?php endif; ?>
							
							
							 <?php  if(!empty( get_post_meta(get_the_ID(), 'admission_process', true) )):  ?>
								<li><a href="#admission_process"><?php echo $college_popular_name; ?>BCA Admission Process</a></li>
							 <?php endif; ?>	
							
							 <?php  if(!empty( get_post_meta(get_the_ID(), 'admission_documents_required', true) )):  ?>
								<li><a href="#admission_documents_required"><?php echo $college_popular_name; ?>BCA Admission Documents Required</a></li>
							 <?php endif; ?>	
				
							 <?php  if(!empty( get_post_meta(get_the_ID(), 'admission_faqs', true) )):  ?>
								<li><a href="#admission_faqs"><?php echo $college_popular_name; ?>BCA Admission FAQs</a></li>
							 <?php endif; ?>
							
							<!--
							<li><a href="#top_colleges_in_<?php echo strtolower(get_country_name()); ?>">Top BCA Colleges in <?php echo get_country_name(); ?></a></li>
							<li><a href="#admission_top_colleges_in_<?php echo strtolower(get_country_name()); ?>">Admission Updates of Top BCA Colleges in <?php echo get_country_name(); ?></a></li>
							
							-->
							
						<?php endif; ?>
						
						<?php if($cat_slug =="placements"): ?>
							
							  <?php $college = ''; ?>
								
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_introduction', true) )):  ?>
								<li><a href="#placement_introduction"><?php echo $college_popular_name; ?>Introduction</a></li>
							  <?php endif; ?>
							  
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_highlights', true) )):  ?>
								<li><a href="#placement_highlights"><?php echo $college_popular_name; ?>BCA Placement Highlights</a></li>
							  <?php endif; ?>
								
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'placements_trends', true) )):  ?>
								<li><a href="#placements_trends"><?php echo $college_popular_name; ?>BCA Placements Trends</a></li>
							  <?php endif; ?>
							
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_highest_package_trends', true) )):  ?>
								<li><a href="#placement_highest_package_trends"><?php echo $college_popular_name; ?>BCA Placement Highest Package Trends</a></li>
							  <?php endif; ?>
							
							
							 <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_average_package_trends', true) )):  ?>
								<li><a href="#placement_average_package_trends"><?php echo $college_popular_name; ?>BCA Placement Aaverage Package Trends</a></li>
							 <?php endif; ?>	
							
							 <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_company_wise_mba_placement', true) )):  ?>
								<li><a href="#placement_company_wise_mba_placement"><?php echo $college_popular_name; ?>BCA Placement Company Wise BCA Placement</a></li>
							 <?php endif; ?>	
				
							 <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_top_recruiters', true) )):  ?>
								<li><a href="#placement_top_recruiters"><?php echo $college_popular_name; ?>BCA Placement Top Recruiters</a></li>
							 <?php endif; ?>
							 
							 <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_placement_cell', true) )):  ?>
								<li><a href="#placement_placement_cell"><?php echo $college_popular_name; ?>BCA Placement Cell</a></li>
							 <?php endif; ?>
							 
							 
							 <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_internship', true) )):  ?>
								<li><a href="#placement_internship"><?php echo $college_popular_name; ?>BCA  Placement Internship</a></li>
							 <?php endif; ?>
							 
							 
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'placement_alumni_network', true) )):  ?>
								<li><a href="#placement_alumni_network"><?php echo $college_popular_name; ?>BCA  Placement Alumni Network</a></li>
							 <?php endif; ?>
							 
							 
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'placements_faqs', true) )):  ?>
								<li><a href="#placements_faqs"><?php echo $college_popular_name; ?>BCA Placements FAQs</a></li>
							 <?php endif; ?>
							 
							 <!--
							 <li><a href="#top_colleges_in_<?php echo strtolower(get_country_name()); ?>">Top BCA Colleges in <?php echo get_country_name(); ?></a></li>
							 <li><a href="#placements_top_colleges_in_<?php echo strtolower(get_country_name()); ?>">Placement Updates of Top BCA Colleges in <?php echo get_country_name(); ?></a></li>
-->
						<?php endif; ?>
						
						
						<?php if($cat_slug =="specialization"): ?>
							
							  <?php $college = ''; ?>
								
							  <?php  if(!empty( get_post_meta(get_the_ID(), 'course_introduction', true) )):  ?>
								<li><a href="#course_introduction"><?php echo $college_popular_name; ?>Introduction</a></li>
							  <?php endif; ?>
							 
							 <?php  if(!empty( get_post_meta(get_the_ID(), 'course_highlights', true) )):  ?>
								<li><a href="#course_highlights"><?php echo $college_popular_name; ?>Specializations Highlights</a></li>
							  <?php endif; ?>
			
							<?php  if(!empty( get_post_meta(get_the_ID(), 'course_syllabus', true) )):  ?>
								<li><a href="#course_syllabus"><?php echo $college_popular_name; ?>Specializations Syllabus</a></li>
							<?php endif; ?>
							
							<?php  if(!empty( get_post_meta(get_the_ID(), 'course_important_topics', true) )):  ?>
								<li><a href="#course_important_topics"><?php echo $college_popular_name; ?>Specializations Important Topics</a></li>
							<?php endif; ?>
			
							<?php  if(!empty( get_post_meta(get_the_ID(), 'course_faqs', true) )):  ?>
								<li><a href="#course_faqs"><?php echo $college_popular_name; ?>FAQs</a></li>
							<?php endif; ?>
							 
							 
							 <!--
							 <li><a href="#top_colleges_in_<?php echo strtolower(get_country_name()); ?>">Top BCA Colleges in <?php echo get_country_name(); ?></a></li>
							-->

						<?php endif; ?>