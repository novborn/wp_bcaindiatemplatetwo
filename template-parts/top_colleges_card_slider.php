					<?php
					
						//$term = get_term_by('name', 'colleges', 'filter');
							
						$args = array(
								'post_type' => 'page', // Change this to your custom post type if needed
								'post_status' => 'publish',
								'posts_per_page' => 15, 
								'orderby' => 'rand',
								'order' => 'ASC',
								'tax_query' => array(
									array(
										'taxonomy' => 'filter', // Replace with your custom taxonomy name
										'field'    => 'slug', // You can use 'term_id', 'slug', or 'name' here
										'terms'    => 'colleges', // Replace with the term slug you want to filter by
									),
								),
							);

							$query = new WP_Query($args);
							global $logo_base_url;
							if ($query->have_posts()) :
							
									while ($query->have_posts()) : $query->the_post();
										
										$post_type="page";
										global $post;

										if(!empty( get_post_meta($post->ID, 'university_logo_url', true) )){
											
											$logo_url = $logo_base_url.get_post_meta(get_the_ID(), 'university_logo_url', true);
										
										}else {
											
											$logo_url = get_dummy_logo();
										}
		
	
										$cityArray = wp_get_post_terms(get_the_ID(), 'location',  array("fields" => "names"));
										if( count($cityArray) > 0 ){
											$get_city = implode(", ", $cityArray);
										}else{
											$get_city = "";
										}
										
										
										$stateArray = wp_get_post_terms(get_the_ID(), 'state',  array("fields" => "names"));
										if( count($stateArray) > 0 ){
											
											$state_name = "( ". implode(', ', $stateArray) ." )";
											
										}else{
										
											$state_name = "";
										
										}	
										
											
										
										$college_popular_name = get_post_meta(get_the_ID(), 'college_popular_name', true);
										
										$college_name = get_post_meta(get_the_ID(), 'college_name', true);
										
										if(!empty($college_popular_name)){

											$overview_title = $college_popular_name;
											$overview_slider_title = $overview_title. " BCA";
											
										}elseif(!empty($college_name)){

											$overview_title = $college_name;
											$overview_slider_title = $overview_title. " BCA";

										}else{
											
											$overview_title = get_the_title();
											$overview_slider_title = get_the_title();
										}

										//$overview_title = substr($college_name,0,26);

										//if(strlen($overview_title) > 25){
											//$addSlashes="...";
										//}else{
											//$addSlashes="";
										//}
								
										$admission = $post->post_name."-admission";	
										$courses = $post->post_name."-courses";	
					
										?>
										<div class="slid-block">
											<div class="top-mba-block">
												<div class="top-mba-head-block">
													<div class="home-slider-heading">
													
														<?php if (is_front_page() || is_home()) : ?>
													
															<a href="<?php echo get_the_permalink(); ?>"><h3><?php echo $overview_slider_title; ?></h3></a> 
														
														<?php else: ?>
														
															<a href="<?php echo get_the_permalink(); ?>"><?php echo $overview_slider_title; ?></a> 
															
														<?php endif; ?>
														
														
														<span><?php echo $get_city; ?>&nbsp;<?php  echo $state_name; ?>
													</div>
													<div class="logo-college-mba"><img src="<?php echo $logo_url; ?>" alt="<?php echo $college_popular_name ?>" width="37" height="37"></div>
												</div>
												
												<?php if( get_post_meta($post->ID, 'rating', true) ): ?>
												<div class="rating"><?php echo get_post_meta($post->ID, 'rating', true); ?> <span class="star-icon"></span></div>
												<?php endif; ?>
												
												<div class="card-link">
													<ul>
														<li><a title="<?php echo strtoupper($overview_title)." BCA FEES"  ?>" href="<?php echo get_the_permalink(); ?>">Fees</a></li>
														<?php
														
														if (the_slug_exists($courses,'course')){
															
															$courses = home_url("/").$courses;
															?>
																<li><a title="<?php echo strtoupper($overview_title)." BCA COURSES"  ?>" href="<?php echo $courses; ?>">Courses</a></li>
															<?php
														}
														if (the_slug_exists($admission,$post_type)){
															
															$admission = home_url("/").$admission;
															?>
																<li><a title="<?php echo strtoupper($overview_title)." BCA ADMISSION"  ?>" href="<?php echo $admission; ?>">Admission</a></li>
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
         