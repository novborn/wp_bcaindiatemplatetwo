					<?php
					
						//$term = get_term_by('name', 'colleges', 'filter');
							
						$args = array(
								'post_type' => 'page', // Change this to your custom post type if needed
								'post_status' => 'publish',
								'posts_per_page' => 10, 
								'orderby' => 'rand',
								'order' => 'ASC',
								'tax_query' => array(
									array(
										'taxonomy' => 'filter', // Replace with your custom taxonomy name
										'field'    => 'slug', // You can use 'term_id', 'slug', or 'name' here
										'terms'    => 'admission', // Replace with the term slug you want to filter by
									),
								),
							);

							$query = new WP_Query($args);
							global $logo_base_url;
							if ($query->have_posts()) :
							
									while ($query->have_posts()) : $query->the_post();
										
										$post_type="page";

										if(!empty( get_post_meta($post->ID, 'university_logo_url', true) )){
											
											$logo_url = $logo_base_url.get_post_meta(get_the_ID(), 'university_logo_url', true);
										
										}else {
											
											$logo_url = get_dummy_logo();
										}
	

										$cityArray = wp_get_post_terms(get_the_ID(), 'location',  array("fields" => "names"));
										if( count($cityArray) == 1 ){
											$city = implode(',', $cityArray);
										}else{
											$city = "";
										}


										$college_popular_name = get_post_meta(get_the_ID(), 'college_popular_name', true);
										$college_name = get_post_meta(get_the_ID(), 'college_name', true);
										
										if(!empty($college_popular_name)){

											$admission_title = $college_popular_name." BCA Admission";
											
										}elseif(!empty($college_name)){

											$admission_title = $college_name." BCA Admission";

										}else{
											$admission_title = get_the_title();
										}


										//$admission_title = substr(get_the_title(),0,26);

										//if(strlen($admission_title) > 25){
											//$addSlashes="...";
										//}else{
											//$addSlashes="";
										//}
								
								
										$current_slug = get_post_field( 'post_name', get_the_ID());
										
										if (preg_match('/(.*?)-admission/', $current_slug, $matches)) {
											$overview_page_slug = $matches[1];	
										}
										
										
										$courses = $overview_page_slug."-courses";	
										$placement_page_slug = $overview_page_slug."-placements";
									
										?>
										<div class="slid-block">
											<div class="top-mba-block">
												<div class="top-mba-head-block">
													<div class="home-slider-heading">
														<a href="<?php echo get_the_permalink(); ?>"><?php echo $admission_title; ?><?php //echo $addSlashes; ?></a> 
														<span><?php echo $city; ?></span>
													</div>
													<div class="logo-college-mba"><img src="<?php echo $logo_url; ?>" alt="<?=$admission_title; ?>" width="37" height="37"></div>
												</div>
												
												<div class="card-link">
													<ul>
														
														<?php
														
														if (the_slug_exists($courses,'course')){
															?>
																<li><a href="<?php echo home_url("/").$courses; ?>">Courses</a></li>
															<?php
														}
														
														if (the_slug_exists($overview_page_slug,$post_type)){
															?>
																<li><a href="<?php echo home_url("/").$overview_page_slug; ?>">Fees</a></li>
															<?php
														}
														
														
														?>	
													</ul>
												</div>
												<div class="arrow-btn apply-now-btn"><a href="#">Apply Now</a></div>
											</div>
										</div>
												
										<?php
									endwhile;
								
							endif;

							wp_reset_postdata();
							
					?>
         