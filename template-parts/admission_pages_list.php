
					<?php
					
					global $wpdb;
					global $logo_base_url;
					$image_url = '';
					
					$alphabetOrder = array();
					foreach (range('A', 'Z') as $alphabet){
						$alphabetOrder[]=$alphabet;
					}  
					
					$current_url = get_permalink( get_the_ID() );
					$orderby = (isset($_GET['orderby'])) ? $_GET['orderby'] : 'ASC';
					$paged =(get_query_var('paged')) ? get_query_var('paged') : 1;  // Current page number

					$first_char = $orderby;
					$postids = $wpdb->get_col($wpdb->prepare("
					SELECT      ID
					FROM        $wpdb->posts
					WHERE       SUBSTR($wpdb->posts.post_title,1,1) = %s
					ORDER BY    $wpdb->posts.post_title",$first_char));
							
					if (in_array(strtoupper($orderby), $alphabetOrder)){
						
						if ( !empty($postids) ) {
							$postids = $postids;
						}else{
							$postids = array('222222222'); // Not exists.
						}
					
						$order = $orderby;
						$active="";
						
					}else{
								
						$order = 'ASC';
						$active="active";
						$postids = array();
								
					}
					
					$args = array(
							'post__in' => $postids,
							'post_type' => 'page', // Change this to your custom post type if needed
							'post_status' => 'publish',
							'posts_per_page' => get_post_per_page(),
							'orderby' => 'title',
							'order' => $order,
							'paged' => $paged,
							'tax_query' => array(
								array(
									'taxonomy' => 'filter', // Replace with your custom taxonomy name
									'field'    => 'slug', // You can use 'term_id', 'slug', or 'name' here
									'terms'    => 'admission', // Replace with the term slug you want to filter by
								),
							),
						);

							$query = new WP_Query($args);
							
							if ($query->have_posts()) :
							
								?>
				
									<div class="filter-top-wrap">
										<div class="filter-top-inner">
											<div class="filter-by">Filter By Alphabet :</div>
											<div class="alphabets-blocks">
												<ul>
													<li><a href="<?php echo $current_url; ?>" class="<?php echo $active; ?>">All</a></li>
													
													<?php foreach($alphabetOrder as $alphabets): ?>
													
													<?php if( strtolower($alphabets) === strtolower($orderby) ){ $active='active'; }else{ $active=''; } ?>
													
													<li><a class="<?php echo $active; ?>" href="<?php echo $current_url."?orderby=".strtolower($alphabets); ?>"><?php echo $alphabets; ?></a></li>
													
													<?php endforeach; ?>
												   
												</ul>
											</div>
										</div>                
									</div>
									
									
									  <div class="search-listing">
										<div class="alphabet-block"><h1>College Admissions</h1></div>
										<div class="search-block">
											<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
											<input type="text" value="<?php echo get_search_query(); ?>" name="s" id="myInput" onkeyup="myFunction()" class="input-field-style" placeholder="Search College">
											<button type="submit" class="search-filter"><img src="<?php echo get_bloginfo('template_url'); ?>/images/search-black.svg" alt="search" width="25" height="25"></button>
											</form>
										</div>
									</div>
											
									<ul id="myUL">
							<?php
									while ($query->have_posts()) : $query->the_post();
										
										
										$current_slug = get_post_field( 'post_name', get_the_ID());
										if (preg_match('/(.*?)-admission/', $current_slug, $matches)) {
											$page_slug = $matches[1];	
										}else{
											
											$page_slug='';
										}
											
										$overview_page = get_page_by_path($page_slug);	
										if (get_page_by_path($page_slug)) {
										
									
												if(!empty( get_post_meta($overview_page->ID, 'university_logo_url', true) )){
													
													$logo_url = $logo_base_url.get_post_meta($overview_page->ID, 'university_logo_url', true);

												}elseif(!empty( get_post_meta($post->ID, 'university_logo_url', true) )){
													
													$logo_url = $logo_base_url.get_post_meta($post->ID, 'university_logo_url', true);
													
												}else{
													
													$logo_url = get_dummy_logo();
													
												}	
												
										}else{
													
											$logo_url = get_dummy_logo();
													
											
										}
										
											
										
										
										
										
										
										
										
										
										if(!empty(get_post_meta(get_the_ID(), 'college_popular_name', true))){
							
											$college_name = get_post_meta(get_the_ID(), 'college_popular_name', true). " BCA Admission";
											
										}elseif(!empty(get_post_meta(get_the_ID(), 'college_name', true))){
											
											$college_name = get_post_meta(get_the_ID(), 'college_name', true). " BCA Admission";
											
										}else{
											
											$college_name = get_the_title();
											
										}
										
										
										?>
								
										<li>
											<a href="<?php echo get_the_permalink(); ?>" title="<?php echo $college_name; ?>" >
												<span><img src="<?php echo $logo_url; ?>" alt="<?php echo $college_name; ?>" width="22" height="22" /></span>
												<span><?php echo $college_name; ?></span>
											</a>
										</li>											
										<?php
									endwhile;
								?>
								</ul>
								<div class="pagination-block">
									<?php custom_numeric_pagination($query); ?>
								</div>
								
								
								<?php else: ?>
									
										<div class="filter-top-wrap">
											<div class="filter-top-inner">
												<div class="filter-by">Filter By Alphabet :</div>
												<div class="alphabets-blocks">
													<ul>
														<li><a href="<?php echo $current_url; ?>" class="<?php echo $active; ?>">All</a></li>
														
														<?php foreach($alphabetOrder as $alphabets): ?>
														
														<?php if( strtolower($alphabets) === strtolower($orderby) ){ $active='active'; }else{ $active=''; } ?>
														
														<li><a class="<?php echo $active; ?>" href="<?php echo $current_url."?orderby=".strtolower($alphabets); ?>"><?php echo $alphabets; ?></a></li>
														
														<?php endforeach; ?>
													   
													</ul>
												</div>
											</div>                
										</div>
										
										 <div class="search-listing">
											<div class="alphabet-block"><h1>College Admissions</h1></div>
											<div class="search-block">
												<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
												<input type="text" value="<?php echo get_search_query(); ?>" name="s" id="myInput" onkeyup="myFunction()" class="input-field-style" placeholder="Search Colleges">
												<button type="submit" class="search-filter"><img src="<?php echo get_bloginfo('template_url'); ?>/images/search-black.svg" alt="search" width="25" height="25"></button>
												</form>
											</div>
										</div>
									
								<?php echo '<ul><li>No College Admissions Found</li></ul>'; ?>
								
								<?php endif; ?>
									
								<?php wp_reset_postdata(); ?>
