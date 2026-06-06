			<?php


				    if( !empty(get_post_meta(get_the_ID(), 'college_popular_name', true))){
							
						$college_name = get_post_meta(get_the_ID(), 'college_popular_name', true);	
							
					}elseif( !empty(get_post_meta(get_the_ID(), 'college_name', true)) ){
						
						$college_name = get_post_meta(get_the_ID(), 'college_name', true);	
						
					}else{
						
						$college_name = get_the_title();
					}
					



					// get institute taxonomy name
					$college_popular_slug = '';
					$institute_slug = get_the_terms($post->ID, 'institute');
					
					if( !empty(get_post_meta(get_the_ID(), 'college_popular_slug', true)) ){
							
						$college_popular_slug = get_post_meta(get_the_ID(), 'college_popular_slug', true);
					
					}elseif( !empty($institute_slug) ){
						
						$college_popular_slug =  $institute_slug[0]->slug;
						
					}else{
						
						$post_name = get_post_field( 'post_name', get_the_ID());
						$college_popular_slug = preg_replace('/-bca/', '', $post_name);
						
					}
					
					
					
					$posts_per_page = 50; // Number of posts per page
					$args = array(
							'post_type' => 'specialization',
							'post_status' => 'publish',
							'orderby' => 'ID',
							'posts_per_page' => $posts_per_page,
							'order' => 'DESC',
                            'tax_query' => array(
                                    array(
                                        'taxonomy' => 'institute', // Replace with your custom taxonomy name
                                        'field'    => 'slug', // You can use 'term_id', 'slug', or 'name' here
                                        'terms'    => $college_popular_slug, 
                                    ),
                                ),


							
					);
					
                
					$bca_in_posts = new WP_Query($args);

				
					if ($bca_in_posts->have_posts()) {
						
						
						?>
						
						<section class="white-block mb-15 container-inner latest-update-block clg-detail">
						<h2><?php printf('Explore BCA Courses at %s', $college_name); ?></h2>
							<div class="courses-wrap view-data">
								<div class="explore-courses-block">
									<ul>
							
									<?php
									while ($bca_in_posts->have_posts()) {
										$bca_in_posts->the_post();
										
											$position = strstr(get_the_title(), 'BCA in');

											if ($position !== false) {
											   
											   $course_name = substr($position, 0);

											} else {
												
											   $course_name = '';
											   
											}

									   
											?>
											<li>
												<a href="<?php echo get_the_permalink(); ?>"><?php echo $course_name; ?></a>
											</li>

											<?php
													
										}
									
									
									?>
								</ul>
							</div>
						</div>

				
					
					</section>
						
				<?php
				
					wp_reset_postdata();	
				}
			?>
		