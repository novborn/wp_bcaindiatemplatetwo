<?php
/**
 * The template for the sidebar containing the main widget area
 *
 * @package WordPress
 * @subpackage BCA_India_Template_Two
 * @since BCA India Template Two 1.0
 */
?>
			<div class="filters-heading-left white-block">Filters <span class="close-filter">&times;</span></div>
			<div id="block-left-inner">
				 <div class="filter-accord-block white-block">
                        <div class="filter-accord-heading">BCA Colleges in India</div>
                        <div class="filter-accord-content">
                            <input type="text" class="search-input college-search-autocomplet" id="colleges" placeholder="Search Colleges" />
                            <div class="checkbox-block colleges">
                                <ul>
									
									<?php
									
									// colleges list
										global $logo_base_url;
										
										$tax_queries = array(
											'relation' => 'AND', 
											array(
												'taxonomy' => 'filter',
												'field' => 'slug',
												'terms' => 'colleges',
											),
										);
										
										$args = array(
											'post_type' =>  'page',
											'post_status' => 'publish',
											'posts_per_page' => 100, 
											'orderby' => 'rand',
											'order' => 'DESC',
											'tax_query' => $tax_queries											
										);
										$query = new WP_Query($args);
										if ($query->have_posts()) {
											while ($query->have_posts()) {
												$query->the_post();
												
												
												if(!empty( get_post_meta($post->ID, 'university_logo_url', true) )){
													$logo_url = $logo_base_url.get_post_meta($post->ID, 'university_logo_url', true);
												}else{
													$logo_url = get_dummy_logo();
												}

												
												$college_name = get_post_meta(get_the_ID(), 'college_name', true);
												if($college_name){

													$college_name = get_post_meta(get_the_ID(), 'college_name', true);

												}else{

													$college_name = get_the_title();
												}
												
												?>
												
													<li>
														<label class="checkbox" for="<?php echo $college_name; ?>">
															<span class="checkbox post_<?php echo get_the_ID(); ?>"><img src="<?php echo $logo_url; ?>" alt="<?php echo $college_name; ?>" width="22" height="22" /><a href="<?php echo get_the_permalink(get_the_ID()); ?>"><?php echo $college_name; ?></a></span>
														</label>	
													</li>	
												<?php
											}
											
										}
										wp_reset_postdata();		
									?>
									
                                </ul>
                            </div>
                        </div>                    
                    </div>
				 
                    <div class="filter-accord-block white-block">
                        <div class="filter-accord-heading">Recent Posts:</div>
                        <div class="filter-accord-content">
                            <input type="text" class="search-input" id="recent_posts" placeholder="Search Recent Posts" />
                            <div class="checkbox-block recent_posts">
                                <ul>
									
									<?php
									
										//Recent posts
										
										$args = array(
											'post_type' =>  'post',
											'post_status' => 'publish',
											'posts_per_page' => 12, 
											'orderby' => 'ID',
											'order' => 'DESC',			
										);
										$query = new WP_Query($args);
										if ($query->have_posts()) {
											while ($query->have_posts()) {
												$query->the_post();
												?>
												
													<li>
														<label class="checkbox" for="<?php echo get_the_title(); ?>">
															<span class="checkbox"><a href="<?php echo get_the_permalink(get_the_ID()); ?>"><?php echo get_the_title(); ?>...</a></span>
														</label>	
													</li>	
												<?php
											}
											
										}
										wp_reset_postdata();		
									?>
									
                                </ul>
                            </div>
                        </div>                    
                    </div>
                
				
					<div class="filter-accord-block white-block">
                        <div class="filter-accord-heading">Categories:</div>
						<div class="filter-accord-content">
                           <input type="text" class="search-input" id="categories" placeholder="Search Category" />
                            <div class="checkbox-block categories">
                               <ul>
									<?php
										// post Categoriess
										$categories = get_categories(array(
											'orderby' => 'ID',  // Order by category ID
											'order'   => 'DESC', // Order in descending order
											'number'  => 20,     // Limit the number of categories to 10
										));
										
										if(count($categories) > 0){
											
											foreach ($categories as $category) {
												?>
												
													<li>
														<label class="checkbox" for="<?php echo $category->slug; ?>">
															<span class="checkbox"><a href="<?php echo esc_url(get_category_link($category->term_id)); ?>"><?php echo $category->name; ?>...</a></span>
														</label>	
													</li>	
												<?php
											}
											
										}
											
									?>
								
								</ul>
                            </div>
                        </div>                    
                    </div>
				 
					
					<div class="filter-accord-block white-block">
                        <div class="filter-accord-heading">Tags:</div>
						<div class="filter-accord-content">
							<div class="filter-chips">
							
								<?php
									// Post tag
									$tags = get_tags(array(
										'orderby' => 'id',    // Order by tag ID
										'order'   => 'DESC',  // Order in descending order
										'number'  => 12,      // Limit the number of tags to 10
									));
								
									if ($tags) {
										
										foreach ($tags as $tag) {
											// Output each tag name and link
											echo '<span><a href="' . esc_url(get_tag_link($tag->term_id)) . '">' . esc_html($tag->name) . '</a></span>';
								
										}
										
									} 
								
								?>
							</div> 
                        </div>                    
                    </div>
                </div>