 
				<?php
			
					$post_type="page";
					$taxonomy="state";
					
					$state_terms = get_terms_by_post_type($taxonomy, $post_type);
					  
					//echo "<pre>";
					//print_r($categories);
					//echo "</pre>";
					//exit;
					  
					foreach ($state_terms as $state_term) {
						
						if( $state_term->count > 5 ){
						
                        $state_page_url = home_url("/")."bca-colleges-in-".$state_term->slug;
						
						
					
						?>
						<div class="slide-item">
						<a href="<?php echo $state_page_url; ?>"><div class="home-slider-heading">BCA Colleges in&nbsp;<?php echo $state_term->name; ?></div></a>
						<ul>
						<?php
							 $args = array(
								'post_type' => $post_type,
								'post_status' => 'publish',
								'posts_per_page' => 4, 
								'orderby' => 'rand',
								'order' => 'ASC',
								'tax_query' => array(
												'relation' => 'AND',
												array(
													'taxonomy' => $taxonomy,
													'field' => 'slug',
													'terms' => $state_term->slug
												),
												 array(
													'taxonomy' => 'filter',
													'field' => 'slug',
													'terms' => 'colleges'
												  ),
												
											)
							);

							$posts = new WP_Query($args);
							global $logo_base_url;
							if ($posts->have_posts()) :
								while ($posts->have_posts()) : $posts->the_post();
								
								$cityArray = wp_get_post_terms(get_the_ID(), $taxonomy,  array("fields" => "names"));
								//wp_get_object_terms( $post->ID, 'portfolio-skills', array( 'fields' => 'names' ) );
								if( count($cityArray) == 1 ){
									$city = implode(',', $cityArray);
									$city =", ".$city;
								}
								
								if(!empty( get_post_meta($post->ID, 'university_logo_url', true) )){
									
									$logo_url = $logo_base_url.get_post_meta(get_the_ID(), 'university_logo_url', true);
								
								}else {
									
									$logo_url = get_dummy_logo();
								}

								
								
								$college_popular_name = get_post_meta(get_the_ID(), 'college_popular_name', true);
										$college_name = get_post_meta(get_the_ID(), 'college_name', true);
										
										if(!empty($college_popular_name)){

											$popular_name = $college_popular_name. " BCA";
											
										}elseif(!empty($college_name)){

											$popular_name = $college_name. " BCA";

										}else{
											
											$popular_name = get_the_title();
											
										}

								
								?>
									<li>
										<a href="<?php echo get_the_permalink(); ?>">
											<span class="college-logo"><img src="<?php echo $logo_url; ?>" width="23" height="23" alt="<?php echo $popular_name?> "></span>
											<span class="college-name"><?php echo $popular_name; ?></span>
										</a>
									</li>
								<?php
								endwhile;
								
								
							else :
								echo 'No posts found';
							endif;
							
						wp_reset_postdata();
						
						?></ul></div><?php
						
					}
						
				}	
			?>