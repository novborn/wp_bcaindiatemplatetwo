<?php
/**
Template Name: Filter Page Template
**/
?>

<?php 
	get_header(); 
    
	global $query_string;
	parse_str($query_string, $query_params);

	$query_slug = $query_params['query_slug'];

		// for filter type
		$filter_are =  array('taxonomy' => 'filter', 'field' => 'slug', 'terms' => 'colleges' );


		$city_are = array();
		// for city type
		if (preg_match('/-in-(.*)$/', $query_slug, $matches)) {
			$city_string = $matches[1];
			$city_term = array_unique( array_filter( explode('-', $city_string ) )  ); 
			
			if( count($city_term) > 0 ){
				$city_are =  array('taxonomy' => 'location', 'field' => 'slug', 'terms' => $city_term );
			}else{
				$city_are = array();
			}
		}


		$studymode_term = array();
		// for studymode
		if (preg_match('/-colleges-(.*?)-in-/', $query_slug, $matches2)) {
			$studymode_string = $matches2[1];
			$studymode_term = array_filter(explode('-', $studymode_string));
			
		}else{
			if(preg_match('/-colleges-(.*)$/', $query_slug, $matches2)) {
				$studymode_string = $matches2[1];
				$studymode_term = array_filter(explode('-', $studymode_string));
				
				$position = strpos($studymode_string, 'in');
				if ($position !== false) {
					$result = substr($studymode_string, 0, $position);
					$studymode_term = array_filter(explode('-', $result));
					
				}
			}
		}
		if( count($studymode_term) > 0 ){
			$studymode_are =  array('taxonomy' => 'studymode', 'field' => 'slug', 'terms' => $studymode_term );
		}else{
			$studymode_are =  array();
		}
	


		$instype_term = array();
		// for instype
		if (preg_match('/bca-(.*?)-colleges/', $query_slug, $matches3)) {
			$instype_string = $matches3[1];
			$instype_term = array_filter(explode('-', $instype_string));
			
		}else{
			if(preg_match('/bca-(.*)$/', $query_slug, $matches3)) {
				$instype_string = $matches3[1];
				$instype_term = array_filter(explode('-', $instype_string));
				
				$positions = strpos($instype_string, 'colleges');
				if ($positions !== false) {
					$result = substr($studymode_string, 0, $positions);
					$instype_term = array_filter(explode('-', $result));
					
				}
			}
		}
		if( count($instype_term) > 0 ){
			$instype_are =  array('taxonomy' => 'instype', 'field' => 'slug', 'terms' => $instype_term );
		}else{
			$instype_are =  array();
		}


		$tax_queries = array_filter(array('relation' => 'AND', $instype_are, $studymode_are, $city_are, $filter_are));
		$tax_queries_json = json_encode($tax_queries); 



		//echo "<pre>";	
		//print_r($tax_queries);
		//echo "</pre>";	
		//exit;

					if( !empty(get_state_name()) ){
		
						$state_name = get_state_name();
						$state_name = ", ".$state_name;
						
					}else{
						
						$state_name ='';
						
					}
	
					$paged =(get_query_var('paged')) ? get_query_var('paged') : 1; // Current page number
					$posts_per_page=10;
					
					$post_type = 'page';
				
						$args = array(
							'post_type' =>  $post_type,
							'post_status' => 'publish',
							'posts_per_page' => $posts_per_page, 
							'orderby' => 'ID',
							'order' => 'ASC',
							'paged' => $paged,
							'tax_query' => $tax_queries
										
						);
						
						$posts = new WP_Query($args);
						$totalPosts = $posts->found_posts;
						$college = ($totalPosts==1) ? 'College' : 'Colleges'; 									
?>

 <!-- filter block start from here -->
    <section class="filter-wrap-outer container-inner">
        <h2 class="filter-head"><?php echo sprintf("List of %u BCA %s in <?php echo get_country_name(); ?>.",$totalPosts,$college); ?></h2>
        <div class="filter-wrap-inner">
            <!-- left filter options -->
            <div class="filter-overlay"></div>
            <aside class="filter-left">
                <div class="filters-heading-left white-block">Filters <span class="close-filter">&times;</span></div>
                
				<form id="ajax-search-form">
				
				<div id="block-left-inner">
                    <!-- city block start here -->
                    <div class="filter-accord-block white-block">
                        <div class="filter-accord-heading">City</div>
                        <div class="filter-accord-content">
                            <input type="text" class="search-input" id="location" placeholder="Search Stream" />
                            <div class="checkbox-block location-checkboxes">
								<ul>
									<?php
										
										$categories = get_terms_by_post_type('location', $post_type);
										if(count($categories) > 0){
											
											foreach ($categories as $category) {
												?>
												
													<li>
														<label class="checkbox" for="<?php echo $category->name; ?>">
															<input type="checkbox" class="checkbox"  data-ref="location"  name="location[]" value="<?php echo $category->slug; ?>" id="<?php echo $category->name; ?>">
															<span class="checkmark"></span>
															<?php echo $category->name; ?>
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
					
					
                    <!-- Study Mode block start here -->
                    <div class="filter-accord-block white-block">
                        <div class="filter-accord-heading">Study Mode</div>
                        <div class="filter-accord-content">
                            <input type="text" class="search-input" id="studymode" placeholder="Search Stream" />
                            <div class="checkbox-block studymode-checkboxes">
								<ul>
								<?php
							
									$studymodes = get_terms_by_post_type('studymode', $post_type);
									if(count($studymodes) > 0){
										
										foreach ($studymodes as $studymode) {
											?>
											
												<li>
													<label class="checkbox" for="<?php echo $studymode->name; ?>">
														<input type="checkbox" class="checkbox"  name="studymode[]" value="<?php echo $studymode->slug; ?>" id="<?php echo $studymode->name; ?>">
														<span class="checkmark"></span>
														<?php echo $studymode->name; ?>
													</label>	
												</li>	
											<?php
										}
										
									}else{
										?>
										
										<li>
											<label class="checkbox" for="distance_Learning">
												<input type="checkbox" class="checkbox"  name="studymode[]" value="distance_Learning" id="distance_Learning">
												<span class="checkmark"></span>
												Distance Learning
											</label>
										</li>	
										<li>
											<label class="checkbox" for="regular">
												<input type="checkbox" class="checkbox"  name="studymode[]" value="regular" id="regular">
												<span class="checkmark"></span>
												Regular
											</label>
										</li>	
										<li>
											<label class="checkbox" for="part_time">
												<input type="checkbox" class="checkbox"  name="studymode[]" value="part_time" id="part_time">
												<span class="checkmark"></span>
												Part Time
											</label>
										</li>		
										<?php
									}
										
								?>
								</ul>
                            </div>
                        </div>
                    </div>
                    <!-- Specialization block start here -->
                    <div class="filter-accord-block white-block">
                        <div class="filter-accord-heading">Institute type</div>
                        <div class="filter-accord-content">
                            <input type="text" class="search-input" id="instype" placeholder="Search Stream" />
                             <div class="checkbox-block instype-checkboxes">
								<ul>
								<?php
									
									$instypes = get_terms_by_post_type('instype', $post_type);
									if(count($instypes) > 0){
										
										foreach ($instypes as $instype) {
											?>
											
												<li>
													<label class="checkbox" for="<?php echo $instype->name; ?>">
														<input type="checkbox" class="checkbox"  name="instype[]" value="<?php echo $instype->slug; ?>" id="<?php echo $instype->name; ?>">
														<span class="checkmark"></span>
														<?php echo $instype->name; ?>
													</label>	
												</li>
											<?php
										}
										
									}else{
										?>
										<li>
											<label class="checkbox" for="govt">
												<input type="checkbox" class="checkbox"  name="instype[]" value="govt" id="govt">
												<span class="checkmark"></span>
												Govt
											</label>
										</li>
										<li>
											<label class="checkbox" for="private">
												<input type="checkbox" class="checkbox"  name="instype[]" value="private" id="private">
												<span class="checkmark"></span>
												Private
											</label>
										</li>
										<li>
											<label class="checkbox" for="public">
												<input type="checkbox" class="checkbox"  name="instype[]" value="public" id="public">
												<span class="checkmark"></span>
												Public
											</label>
										</li>	
										<?php
									}
										
								?>
								
								
								</ul>
                            </div>
                        </div>
                    </div>
                </div>
				
				<button class="apply-filter" onClick="location.href=location.href">Apply Filters</button>
				
				</form>
				
            </aside>
            <!-- right listing -->
            <aside class="filter-cards">
                <div class="applied-filter-wrap">
                    <div class="applied-text">Applied Filters:</div>
                    <div class="filter-btn"><button type="button"><img src="<?php echo get_bloginfo('template_url'); ?>/images/filter-icon.svg" alt="filter" width="10" height="13">Filter <span>2</span></button></div>
                    <div class="filter-chips" id="filter_chips">
					
					
					 <!--<span><span class="close-chips">&times;</span></span>-->
					
					
					<?php foreach( $instype_term as $ins_list ){ ?>
					
                        <span style="padding:10px"><?php echo ucfirst($ins_list); ?></span>
						
					<?php } ?>
					
					<?php foreach( $studymode_term as $studymode_list ){ ?>
					
                         <span style="padding:10px"><?php echo ucfirst($studymode_list); ?></span>
						
					<?php } ?>
					
					<?php foreach( $city_term as $city_list ){ ?>
					
                         <span style="padding:10px"><?php echo ucfirst($city_list); ?></span>
						
					<?php } ?>
					
						
                    </div>                    
                    <div class="clear-all"><a href="<?php echo home_url()."/search/bca-colleges/"; ?>">Clear All</a></div>                
                </div>
				
	
				<?php
				global $logo_base_url;
				if ($posts->have_posts()) :
					while ($posts->have_posts()) : $posts->the_post();
												
					$page_slug = get_post_field( 'post_name', get_the_ID());
					$placements_url = home_url()."/".$page_slug."-placements";	

					$cityArray = wp_get_post_terms(get_the_ID(), 'location',  array("fields" => "names"));
					if( count($cityArray) == 1 ){
						$city = implode(',', $cityArray);
						$city =", ".$city;
					}
												
					$instype = implode(', ', wp_get_post_terms(get_the_ID(), 'instype',  array("fields" => "names")) );
																	
					if(!empty( get_post_meta(get_the_ID(), 'university_logo_url', true) )){
						$logo_url = $logo_base_url.get_post_meta(get_the_ID(), 'university_logo_url', true);
					}else{
						$logo_url = get_dummy_logo();
													
					}
						
					$college_name = get_post_meta(get_the_ID(), 'college_name', true);
					if( !empty($college_name) ){
							$college_name = get_post_meta(get_the_ID(), 'college_name', true);
					}else{

						$college_name = substr(strtolower(get_the_title()), 0, strpos(strtolower(get_the_title()), "bca"));
					}

					$approved_by = get_post_meta(get_the_ID(), 'approved_by', true);
					$ranking = get_post_meta(get_the_ID(), 'ranking', true);

					?>
																						
					
				<div id="search_results">
				
					<!-- card start here -->
					<div class="college-card">
						<div class="card-logo"><img src="<?php echo $logo_url; ?>" alt="logo" width="42" height="42"></div>
						<div class="card-body">
							<div class="card-head"><a href="<?php echo get_the_permalink(get_the_ID()); ?>">
														
								<?php echo sprintf("%s%s%s",ucwords($college_name),$city,$state_name); ?></a></div>
								<div class="card-detail">
								
								
									<?php if( !empty($approved_by) ): ?>
									<div class="card-detail-text">
										<span>Approved by: </span><span><?php echo $approved_by; ?></span>
									</div>
									<?php endif; ?>
									
									<?php if( !empty($instype) ): ?>
									<div class="card-detail-text">
										<span>Type: </span><span><?php echo $instype; ?></span>
									</div>
									<?php endif; ?>
									
									<?php if( !empty($ranking) ): ?>
									<div class="card-detail-text">
										<span>NIRF Ranking: </span><span><?php echo $ranking; ?></span>
									</div>
									<?php endif; ?>
									
									
								</div>
									<!--<a href="<?php //echo $placements_url; ?>" class="fee-structure"><?php //echo sprintf("%s Placement Details",ucwords($college_name)); ?></a>-->
							</div>
							<div class="card-buttons">
								<button type="button" class="primary-button apply-now-btn">Apply Now</button>					
							</div>
					</div>								
					<?php					
						
						endwhile;
						?>
						
						<?php
						
						else :
							echo 'No posts found';
						endif;
											
					wp_reset_postdata();		
					?>
					
					
					<!--<button class="secondary-button" id="load-more-button">Load More</button>-->
				</div>
				
				
				
				
            </aside>
        </div>       
    </section>
	
    <!-- other cities colleges -->
    <section class="white-block mb-15 container-inner latest-update-block clg-detail">
       <h2>BCA Colleges in Top Cities of <?php echo get_country_name(); ?></h2>
        <div class="other-cities-colleges-wrap view-data">
            <div class="explore-courses-block">
                <ul>
				<?php
					 $city_args = array(
						'post_type' => 'city',
						'post_status' => 'publish',
						'posts_per_page' => 30, 
						'orderby' => 'ID',
						'order' => 'ASC',
						'post__not_in' => array( get_the_ID() )
					);
				    $n=1;
                    $number=array();
					$city_posts = new WP_Query($city_args);
					
					if ($city_posts->have_posts()) :
						while ($city_posts->have_posts()) : $city_posts->the_post();
							?>
							<li>
								<a href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?></a>
							</li>
							<?php
                            $number[]=$n;
                            $n++;
						endwhile;
						
					endif;		
					wp_reset_postdata();
				?>
                </ul>
            </div>
        </div>

       
	   
    </section>

	
   <!-- fixed ctas -->
    <section class="fixed-cta-block">
        <a href="javascript:;" class="secondary-button apply-now-btn">Know More</a>
        <a href="javascript:;" class="primary-button apply-now-btn">Apply Now</a>
    </section>
   
  <?php get_template_part( 'template-parts/breadcrums' ); ?> 




<?php get_footer(); ?>