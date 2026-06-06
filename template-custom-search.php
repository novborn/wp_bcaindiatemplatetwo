<?php
/**
Template Name: Filter Page Template
**/
?>

<?php 

	get_header(); 
	global $query_string;
	parse_str($query_string, $query_params);

	if(isset($query_params['query_slug'])){
		$query_slug = $query_params['query_slug'];
	}else{
		$query_slug = '';
	}
	

	// get current stateObject by state id
	if( isset( $_GET['state_id']) ){
		if ((int)$_GET['state_id'] == $_GET['state_id']) {
					   
			$stateObj = get_term_by( 'id', $_GET['state_id'], 'state' );	
					  
		}
					
	}else{
		
		$stateObj = get_term_by( 'id', '23232323', 'state' );	 // not found
		
	}
	
	//set variable if state filter applied
	if( !empty($stateObj->slug) ){
		
		$stateId = $stateObj->term_id;
		$stateSlug = $stateObj->slug;
		$stateName = $stateObj->name;
											
	}else{
											
		$stateId = "";
		$stateSlug = "";
		$stateName = "";
										
	}
	
		//For Locations taxonomy term start 
		
		$state_term = array();
		$state_are = array();
		
		$city_string = '';
		$city_are = array();
		$city_term = array();
		$city_term_from_url = array();	
		
		if (preg_match('/-in-(.*)$/', $query_slug, $matches)) {
			$city_string = $matches[1];
			$city_term_from_url = array_unique( array_filter( explode('-', $city_string ) )  ); 
			
			$citydbArr = get_terms_by_post_type('location', 'page');
			
			if(count($citydbArr) > 0){
				
				$city_db_arr_list=array();	
				foreach ($citydbArr as $citydbList) {
					$city_db_arr_list[]=$citydbList->name;
				}
			
			}else{
				
				$city_db_arr_list=array();	
				
			}
			
			
			if( count($city_term_from_url) > 0 ){
				
					
					// find all cities form db
					if( !empty($stateSlug) ){
						$allcityArr = getstatewiseCities($stateSlug);	
							   
						$inputArray = findSimilarFirstWordCities($allcityArr, $city_term_from_url);
						
								$city_term = array();
								foreach ($inputArray as $item) {
									$item = strtolower($item); // Convert to lowercase
									$item = str_replace(' ', '-', $item); // Replace spaces with hyphens
									$city_term[] = $item;
								};
					}else{
						
						$inputArray = findSimilarFirstWordCities($city_db_arr_list, $city_term_from_url);
						
								$city_term = array();
								foreach ($inputArray as $item) {
									$item = strtolower($item); // Convert to lowercase
									$item = str_replace(' ', '-', $item); // Replace spaces with hyphens
									$city_term[] = $item;
								};
						
						
					}	

								
				if( count($city_term) > 0 ){
					$city_are =  array('taxonomy' => 'location', 'field' => 'slug', 'terms' => $city_term );
				}
				
			}
			
		}else{
			
			
			if(!empty($stateSlug)){	
			
				$state_term[] = $stateSlug;
				$state_are = array('taxonomy' => 'state', 'field' => 'slug', 'terms' => $state_term );
								
			}else{
				
				$state_term = array();
				
			}
					
			
		}
	


	
	// ================For studymode taxonomy ======================== //

		$studymode_string = '';
		$studymode_term = array();
		$studymode_term_from_url =array();
	

		if (preg_match('/-colleges-(.*)$/', $query_slug, $matches2)) {
			
			$studymode_string = $matches2[1];
			$studymode_term_from_url = array_filter(explode('-', $studymode_string));
				
		}else{
			if(preg_match('/-colleges-(.*)$/', $query_slug, $matches2)) {
				$studymode_string = $matches2[1];
				$studymode_term_from_url = array_filter(explode('-', $studymode_string));
				
				$position = strpos($studymode_string, 'in');
				if ($position !== false) {
					$result = substr($studymode_string, 0, $position);
					$studymode_term_from_url = array_filter(explode('-', $result));
					
				}
			}
		}
		

			$studymodeArr = get_terms_by_post_type('studymode', 'page');
		
			if(count($studymodeArr) > 0){
				
				$studymode_db_arr_list=array();	
				foreach ($studymodeArr as $studymodeList) {
					$studymode_db_arr_list[]=$studymodeList->slug;
				}
			
			}
			
		if( !empty($studymode_db_arr_list) ){
			
			$studymode_term=array_intersect($studymode_db_arr_list,$studymode_term_from_url);
			
		}else{
			
			$studymode_term=array();
		}
			
		if( count($studymode_term) > 0 ){
			$studymode_are =  array('taxonomy' => 'studymode', 'field' => 'slug', 'terms' => $studymode_term );
		}else{
			$studymode_are =  array();
			
		}
	
	
	
		// ================For Instype taxonomy ======================== //
	
	
		$instype_string='';
		$instype_term = array();
		$instype_term_from_url = array();
		// for instype
		if (preg_match('/bca-(.*?)-colleges/', $query_slug, $matches3)) {
			$instype_string = $matches3[1];
			$instype_term_from_url = array_filter(explode('-', $instype_string));
			
		}else{
			if(preg_match('/bca-(.*)$/', $query_slug, $matches3)) {
				$instype_string = $matches3[1];
				$instype_term_from_url = array_filter(explode('-', $instype_string));
				
				$positions = strpos($instype_string, 'colleges');
				if ($positions !== false) {
					$result = substr($studymode_string, 0, $positions);
					$instype_term_from_url = array_filter(explode('-', $result));
					
				}
			}
		}
		
		
		$instypeArr = get_terms_by_post_type('instype', 'page');
		
			if(count($instypeArr) > 0){
				
				$instype_db_arr_list=array();	
				foreach ($instypeArr as $instypeList) {
					$instype_db_arr_list[]=$instypeList->slug;
				}
			
			}
			
		if( !empty($instype_db_arr_list) ){
			
			$instype_term=array_intersect($instype_db_arr_list,$instype_term_from_url);
			
		}else{
			
			$instype_term=array();
		}
			
		if( count($instype_term) > 0 ){
			$instype_are =  array('taxonomy' => 'instype', 'field' => 'slug', 'terms' => $instype_term );
		}else{
			$instype_are =  array();
			
		}





		$filter_are =  array('taxonomy' => 'filter', 'field' => 'slug', 'terms' => 'colleges' );
		$tax_queries = array_filter(array('relation' => 'AND', $instype_are, $studymode_are, $city_are, $state_are, $filter_are));
		$tax_queries_json = json_encode($tax_queries); 
		
		
	//echo "<pre>";
	//print_r($tax_queries);
	//echo "</pre>";
	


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
												
						
						if(!empty($city_term) || !empty($studymode_term) || !empty($instype_term)){
							
							$get_filter_count = + count($city_term) + count($studymode_term) + count($instype_term);
					
						}else{
							
							$get_filter_count = 0;
						}
						
						if( $get_filter_count == 0 ){
							
							echo("<script>location.href = '".clearAll()."'</script>");
							
						}	
						
						
			
						
					
?>

 <!-- filter block start from here -->
    <section class="filter-wrap-outer container-inner">
        <h1 class="filter-head" id="filter_head"><?php echo generateCollegeList($state_term,$city_term,$studymode_term,$instype_term,$totalPosts); ?></h1>
        <div class="filter-wrap-inner">
            <!-- left filter options -->
            <div class="filter-overlay"></div>
            <aside class="filter-left">
                <div class="filters-heading-left white-block">Filters <span class="close-filter">&times;</span></div>
                
				<form id="ajax-search-form">
				
				<div id="block-left-inner">
                    
					<!-- state block start here -->
                    <div class="filter-accord-block white-block">
                        <div class="filter-accord-heading">State</div>
                        <div class="filter-accord-content">
                            <input type="text" class="search-input" id="state_name" placeholder="State Name" />
                            <div class="checkbox-block state-checkboxes">
								<ul>
									<?php
										
										$states = get_terms_by_post_type('state', $post_type);
										if(count($states) > 0){
											
											foreach ($states as $state) {
												?>
												
													<li>
														<label class="checkbox" for="<?php echo $state->slug; ?>">
															<input type="radio" class="checkbox"  <?php echo ( $state->slug ===$stateSlug ) ? "checked" : ""; ?> data-ref="state_name"  name="state_name[]" value="<?php echo $state->slug; ?>" id="<?php echo $state->slug; ?>">
															<span class="checkmark"></span>
															<?php echo $state->name; ?>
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
					
					
					
					
					<!-- city block start here -->
                    <div class="filter-accord-block white-block" id="fl_city">
                        <div class="filter-accord-heading">City</div>
                        <div class="filter-accord-content">
                            <input type="text" class="search-input" id="location" placeholder="City Name" />
                            <div class="checkbox-block location-checkboxes">
								<ul>
									<?php
										
										
										$allCities = getstatewiseCities($stateSlug);
										$locationTax = get_terms_by_post_type('location', 'page');
			
										if(count($locationTax) > 0){
											
											$cityTerm=array();	
											foreach ($locationTax as $citydbList) {
												$cityTerm[]=$citydbList->slug;
												
											}
										
										}
										$city_by_state = findSimilarFirstWordStates($cityTerm, $allCities);
										

										if(count($city_by_state) > 0){
											
											//if State OR City filter applied
											foreach ($city_by_state as $city_terms) {
												
												
												if (in_array($city_terms, $city_term)) {
													
													//echo "Checkbox checked"; 
													$checked = "checked";
													
												} else {
													
													//echo "Checkbox not checked";
													$checked = "";
													
												}
										
												
											?>						
											<li>
												<label class="checkbox" for="<?php echo $city_terms; ?>">
												<input type="checkbox" class="checkbox"  <?php echo $checked; ?> data-ref="location"  name="location[]" value="<?php echo $city_terms; ?>" id="<?php echo $city_terms; ?>">
												<span class="checkmark"></span>
												<?php echo ucwords(str_replace('-', ' ', $city_terms)); ?>
												</label>	
											</li>	
											<?php
											}					
										}else{
											
											//if State OR City filter not applied display all city terms
											foreach ($locationTax as $cityTerms) {
												
												if (in_array($cityTerms->slug, $city_term)) {
													
													//echo "Checkbox checked"; 
													$checked = "checked";
													
												} else {
													
													//echo "Checkbox not checked";
													$checked = "";
													
												}
												
												
											?>						
											<li>
												<label class="checkbox" for="<?php echo $cityTerms->slug; ?>">
												<input type="checkbox" class="checkbox"  <?php echo $checked; ?>  data-ref="location"  name="location[]" value="<?php echo $cityTerms->slug; ?>" id="<?php echo $cityTerms->slug; ?>">
												<span class="checkmark"></span>
												<?php echo $cityTerms->name; ?>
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
                            <input type="text" class="search-input" id="studymode" placeholder="Study Mode" />
                            <div class="checkbox-block studymode-checkboxes">
								<ul>
								<?php
							
									$studymodes = get_terms_by_post_type('studymode', $post_type);
									
									if(count($studymodes) > 0){
										
										foreach ($studymodes as $studymode) {
											
												if (in_array($studymode->slug, $studymode_term)) {
													
													$checked = "checked";
													
												} else {
													
													
													$checked = "";
														
												}
											
											
											?>
											
												<li>
													<label class="checkbox" for="<?php echo $studymode->slug; ?>">
														<input type="checkbox" class="checkbox" <?php echo $checked; ?>  name="studymode[]" value="<?php echo $studymode->slug; ?>" id="<?php echo $studymode->slug; ?>">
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
										<li>
											<label class="checkbox" for="online">
												<input type="checkbox" class="checkbox"  name="studymode[]" value="online" id="online">
												<span class="checkmark"></span>
												Online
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
                            <input type="text" class="search-input" id="instype" placeholder="Institute type" />
                             <div class="checkbox-block instype-checkboxes">
								<ul>
								<?php
									
									$instypes = get_terms_by_post_type('instype', $post_type);
									if(count($instypes) > 0){
										
										foreach ($instypes as $instype) {
											
												if (in_array($instype->slug, $instype_term)) {
													
													//echo "Checkbox checked"; 
													$checked = "checked";
													
												} else {
													
													//echo "Checkbox not checked";
													$checked = "";
													
												}
											
											
											?>
											
												<li>
													<label class="checkbox" for="<?php echo $instype->slug; ?>">
														<input type="checkbox" class="checkbox" <?php echo $checked; ?> name="instype[]" value="<?php echo $instype->slug; ?>" id="<?php echo $instype->slug; ?>">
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
			
				<input type="hidden" id="current_state_term" value="<?php echo $stateSlug; ?>">
				<input type="hidden" id="current_state_term_id" value="<?php echo $stateId; ?>">
				<input type="hidden" id="max_num_pages" value="<?php echo $posts->max_num_pages; ?>">
				<button class="apply-filter" id="mob_submit">Apply Filters</button>
				
				</form>
				
            </aside>
            <!-- right listing -->
            <aside class="filter-cards">
               <div class="applied-filter-wrap">
                    <div class="applied-text">Applied Filters:</div>
                    <div class="filter-btn"><button type="button"><img src="<?php echo get_bloginfo('template_url'); ?>/images/filter-icon.svg" alt="filter" width="10" height="13">Filter <span id="filter_count"><?php echo $get_filter_count; ?></span></button></div>
                    <div class="filter-chips" id="filter_chips">
					
						
						
						<?php foreach( $instype_term as $ins_list ){ ?>
						
							<span class="applied_filter_chips" data-value="<?php echo $ins_list; ?>"><?php echo ucfirst($ins_list); ?><span class="close-chips">&times;</span></span>
							
						<?php } ?>
						
						<?php foreach( $studymode_term as $studymode_list ){ ?>
						
							 <span class="applied_filter_chips" data-value="<?php echo $studymode_list; ?>"><?php echo ucfirst($studymode_list); ?><span class="close-chips">&times;</span></span>
							
						<?php } ?>
						
						<?php foreach( $city_term as $city_list ){ ?>
						
							 <span class="applied_filter_chips" data-value="<?php echo $city_list; ?>"><?php echo ucwords($city_list); ?><span class="close-chips">&times;</span></span>
							
						<?php } ?>
						
						
                    </div>                    
                 <div class="clear-all"><a href="<?php echo clearAll(); ?>">Clear All</a></div>              
                </div>
				
				<input type="hidden" value="" name="current_page" id="current_page">

					
				<?php
				global $logo_base_url;
				if ($posts->have_posts()) :
					
					?><div id="search_results"><?php 
				
					while ($posts->have_posts()) : $posts->the_post();
												
					$page_slug = get_post_field( 'post_name', get_the_ID());
					
					$admission_slug = $page_slug."-admission";
					$admission_title = get_the_title()."&nbsp;Admission";
					$admission_url = home_url("/").$page_slug."-admission";
					
					$placements_title = get_the_title()."&nbsp;Placements";
					$placements_url = home_url("/").$page_slug."-placements";

					$courses_slug = $page_slug."-courses";
					$courses_title = get_the_title()."&nbsp;Courses";
					$courses_url = home_url("/").$page_slug."-courses";	
					
					
					$cityArray = wp_get_post_terms(get_the_ID(), 'location',  array("fields" => "names"));
					if( count($cityArray) > 0 ){
						$city = implode(',', $cityArray);
					
					}else{
					
						$city="";
						
					}
					
					$stateArray = wp_get_post_terms(get_the_ID(), 'state',  array("fields" => "names"));
					if( count($stateArray) > 0 ){
							
						$state_name = "( ". implode(', ', $stateArray) ." )";
							
					}else{
						
						$state_name = "";
						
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
																						
				
				
				
					<!-- card start here -->
					<div class="college-card">
						<div class="card-logo"><img src="<?php echo $logo_url; ?>" alt="<?php echo sprintf("%s",ucwords($college_name)); ?>" width="42" height="42"></div>
						<div class="card-body">
								<div class="card-head">
									<a href="<?php echo get_the_permalink(get_the_ID()); ?>">
										<h3 class="card_h3"><?php echo sprintf("%s",ucwords($college_name)); ?></h3>
									</a>
								</div>
								
								<div class="card-detail">
								
								
								   <?php if(!empty($city)) : ?>
									<div class="card-detail-text">
										<span><img src="<?php echo get_bloginfo('template_url'); ?>/images/location-icon-blue.svg" alt="location" width="15" height="16"/></span>
										<span><?php echo $city; ?>&nbsp;<?php echo $state_name; ?></span>
									</div>
									 <?php endif; ?>
								
									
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
							<?php
							if (the_slug_exists($courses_slug,'course')){	
								?>
								<a title="<?php echo $courses_title; ?>" href="<?php echo $courses_url; ?>" class="fee-structure">Courses</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								<?php
							}
							
							if (the_slug_exists($admission_slug,$post_type)){
								?>
								<a title="<?php echo $admission_title; ?>" href="<?php echo $admission_url; ?>" class="fee-structure">Admission</a>
								<?php
							}
							
							?>
							
							
							</div>
							<div class="card-buttons">
								<button type="button" class="primary-button apply-now-btn">Apply Now</button>					
							</div>
					</div>								
					<?php					
						
						endwhile;
						
						?>
						
						
						
						
						
						<form id="ajax_current_filter">
						
						<?php
							foreach($state_term as $state_value){
							?>
							<input type="hidden" name="state_name[]" class="state_name" value="<?php echo $state_value; ?>">
							<?php
							}
						?>
						
						
						<?php
							foreach($city_term as $city_value){
							?>
							<input type="hidden" name="location[]" class="location" value="<?php echo $city_value; ?>">
							<?php
							}
						?>
						<?php
							foreach($studymode_term as $studymode_value){
							?>
							<input type="hidden" name="studymode[]" class="studymode" value="<?php echo $studymode_value; ?>">
							<?php
							}	
						?>
						<?php
							foreach($instype_term as $instype_value){
							?>
							<input type="hidden" name="instype[]" class="instype" value="<?php echo $instype_value; ?>">
							<?php
							}
						?>
						
							<input type="hidden" name="max_num_pages" id="max_num_pages" value="<?php echo $posts->max_num_pages; ?>">
						</form>
						
						
							<div>
					
							<?php if($posts->max_num_pages > 1){ ?>
							<button class="secondary-button" id="load-more-button">Load More</button>
							<a style="visibility: hidden;" href="<?php echo home_url().'/colleges'; ?>" >view all</a>
							<?php } ?>
							
							</div>
						
						
						</div>
						<?php
						
						else :
						
						
							echo '<div id="search_results">No colleges found</div>';
							
							
						endif;
											
					wp_reset_postdata();		
					?>
					
				
				
				
				
				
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
   
  <?php //get_template_part( 'template-parts/breadcrums' ); ?> 




<?php get_footer(); ?>