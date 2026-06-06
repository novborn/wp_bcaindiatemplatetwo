<?php

// for state listing filter
function state_for_state_listing_page() {
	
	$states = isset($_POST['state_filter']) ? $_POST['state_filter'] : array();

	  ?> 
	   <div class="filter-accord-heading" id="state_title">State</div>
           <div class="filter-accord-content">
				 <input type="text" class="search-input" id="state_name" placeholder="State Name" />
				 <div class="checkbox-block state-checkboxes">
				<ul>
								<?php
			

										$stateArr = get_terms_by_post_type('state', 'page');

											if(count($stateArr) > 0) {
											    foreach ($stateArr as $state) {
											?>
											        <li>
											            <label class="checkbox" for="<?php echo $state->name; ?>">
											                <input type="radio" class="checkbox" <?php echo ($state->slug === $states[0]) ? "checked" : ""; ?> data-ref="state_name"  name="state_name" value="<?php echo $state->slug; ?>" id="<?php echo $state->name; ?>">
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
	   <?php
	   
	wp_reset_postdata();
    die();
}

add_action('wp_ajax_state_for_state_listing_page', 'state_for_state_listing_page');
add_action('wp_ajax_nopriv_state_for_state_listing_page', 'state_for_state_listing_page');










// for cities listing filter
function cities_for_state_listing(){
	
		
	$states = isset($_POST['cities_filter']) ? $_POST['cities_filter'] : array();
	
	
	
	$resultsArr = array();
	foreach ($states as $currentState) {
		
		global $wpdb;
	 	$db_table_name =  $wpdb->prefix. 'states_cities';
		$sql = "SELECT * FROM ". $db_table_name. " WHERE state_slug='" .$currentState. "'";
		$results = $wpdb->get_results($sql);
		$resultsArr[] = $results;
		
	}
	
	
	
	// Initialize an empty array to store state slugs
	$cities = array();
	foreach ($resultsArr as $innerArray) {
		foreach ($innerArray as $obj) {

			$cities[] = $obj->city_slug;
			
		}
	}
	
	   
	   
	  ?> 
	    <div class="filter-accord-heading" id="city_title">City</div>
           <div class="filter-accord-content">
				<input type="text" class="search-input" id="location" placeholder="City Name" />
				<div class="checkbox-block location-checkboxes">
				<ul>
				<?php
				
				
					$locationArr = get_terms_by_post_type('location', 'page');
			
					if(count($locationArr) > 0){
						
						$city_term=array();	
						foreach ($locationArr as $citydbList) {
							$city_term[]=$citydbList->slug;
							
						}
					
					}
				
					$city_by_state = findSimilarFirstWordStates($city_term, $cities);
				
					
					//echo "<pre>"; print_r($inputArray);
					
					
					if(count($city_by_state) > 0){
											
						foreach ($city_by_state as $city_terms) {
						?>						
						<li>
							<label class="checkbox" for="<?php echo $city_terms; ?>">
							<input type="radio" class="checkbox"  data-ref="location"  name="location[]" value="<?php echo $city_terms; ?>" id="<?php echo $city_terms; ?>">
							<span class="checkmark"></span>
							<?php echo ucwords(str_replace('-', ' ', $city_terms)); ?>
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
	   <?php
	   

   wp_reset_postdata();
    die();
}

add_action('wp_ajax_cities_for_state_listing', 'cities_for_state_listing');
add_action('wp_ajax_nopriv_cities_for_state_listing', 'cities_for_state_listing');












// for state listing filter
function state_load_more_posts() {
	
	$post_type="page";
	
    $paged = $_POST['page'];
	$posts_per_page=10;
	
	$term = $_POST['term'];

	if( !empty(get_state_name()) ){
		
		$state_name = get_state_name();
		$state_name = ", ".$state_name;
		
	}else{
		
		$state_name ='';
		
	}
	
					 $tax_queries = array(
							'relation' => 'AND', // Use 'AND' for posts matching both taxonomies
							array(
								'taxonomy' => 'state',
								'field' => 'slug',
								'terms' => $term
							),
							array(
								'taxonomy' => 'filter',
								'field' => 'slug',
								'terms' => 'colleges',
							),
						);
					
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
						$totalPosts = $posts->max_num_pages;
						$college = ($totalPosts==1) ? 'College' : 'Colleges'; 
						
					global $logo_base_url;
					if ($posts->have_posts()) :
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
						$logo_url = get_bloginfo('template_url')."/images/dummy-logo.jpeg";
													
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
								
								
								
								<?php if(!empty($approved_by)): ?>
									<div class="card-detail-text">
										<span>Approved by: </span><span><?php echo $approved_by; ?></span>
									</div>
								<?php endif; ?>	
								
								<?php if(!empty($instype)): ?>								
									<div class="card-detail-text">
										<span>Type: </span><span><?php echo $instype; ?></span>
									</div>
								<?php endif; ?>		
								<?php if(!empty($ranking)): ?>		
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
			<!-- card end -->							
					<?php
				$n++;
			endwhile;
				else :
			echo 'No posts found';
		endif;								
		wp_reset_postdata();
    die();
}

add_action('wp_ajax_state_load_more_posts', 'state_load_more_posts');
add_action('wp_ajax_nopriv_state_load_more_posts', 'state_load_more_posts');



// add custom js in footer
function state_hook_inFooter() {
  
	if( get_post_type( get_the_ID() ) =='statepage'){
	   ?>
		<script type="text/javascript">

			jQuery(document).ready(function($) {
	
			
				let urlArr = [];
				let current_term = $("#ajax-search-form #current_term").val();
				let current_state_term_id = $("#ajax-search-form #current_state_term_id").val();
				let currentSlug = "";
				
				
				const checkedValues = current_term.split(',');
				const prefix = "<?php echo strtolower(webPrefix()); ?>";
				
				const filterLeft = $('.filter-wrap-inner .filter-left');
				
				// pass a state name on page load function
				get_state_name(checkedValues);


				$('#ajax-search-form').on('change','.state-checkboxes input[type="radio"]',function(event) {
					event.stopPropagation(); // Prevent event bubbling

					let state_slug = '';
					
					$('#ajax-search-form .state-checkboxes input[type="radio"]').each(function() {
						if ($(this).is(":checked")) {

							state_slug += "-" + $(this).val();
							
						}

					});

					
					if (filterLeft.hasClass('show-filter')) {

							currentSlug = prefix + '-colleges' + '-in' + state_slug;
							urlArr.push( currentSlug );
							get_state_wise_cities($(this).val());

					} else {
							
							currentSlug = prefix + '-colleges' + '-in' + state_slug;

							window.location.href = "<?php echo home_url(); ?>/" + currentSlug;
						
					}

					
					
				});



				// Redirect cities listing pages
				$('#ajax-search-form').on('change','.location-checkboxes input[type="radio"]', function(event) {
					event.stopPropagation(); // Prevent event bubbling

					let city_slug = '';

					$('#ajax-search-form .location-checkboxes input[type="radio"]').each(function() {
						if ($(this).is(":checked")) {
							city_slug += "-" + $(this).val();
						}
					});

					if (filterLeft.hasClass('show-filter')) {
						
						currentSlug = prefix + '-colleges' + '-in' + city_slug;
						urlArr.push(currentSlug);
						
					} else {
						
						currentSlug = prefix + '-colleges' + '-in' + city_slug;
						//alert(currentSlug);
						
						window.location.href = "<?php echo home_url(); ?>/" + currentSlug;
					}

					
				});
				
				
				const $instypeCheckbox = $('.instype-checkboxes input[type="checkbox"]');
				const $studymodeCheckbox = $('.studymode-checkboxes input[type="checkbox"]');
				
			
				$("#ajax-search-form").on("change",$instypeCheckbox.add($studymodeCheckbox),function(event) {
					event.stopPropagation(); // Prevent event bubbling

					let currentSlug = '';
					let ins_type = '';
					let studymode = '';
					let city_slug = '';

					$('#ajax-search-form .location-checkboxes input[type="radio"]').each(function() {
						
						city_slug += "-" + $(this).val();
						
					});
					
					$('#ajax-search-form .instype-checkboxes input[type="checkbox"]').each(function() {
						if ($(this).is(":checked")) {
							ins_type += "-" + $(this).val();
						}
					});

					$('#ajax-search-form .studymode-checkboxes input[type="checkbox"]').each(function() {
						if ($(this).is(":checked")) {
							studymode += "-" + $(this).val();
						}
					});

					
					const studymode_checked_count = $('.studymode-checkboxes .checkbox:checked').length;
					const ins_type_checked_count = $('.instype-checkboxes .checkbox:checked').length;
					
					if ( studymode_checked_count > 0 || ins_type_checked_count > 0 ) {
						
						currentSlug = '/search/' + prefix + ins_type + '-colleges' + studymode + '?state_id=' + current_state_term_id;
						
					} else {
						
						currentSlug = prefix + '-colleges-in-' + checkedValues;
						
					}
					
					
					if (filterLeft.hasClass('show-filter')) {
						urlArr.push( currentSlug );
					} else {
						window.location.href = "<?php echo home_url("/"); ?>" + currentSlug;
					}

					
					
				});
				
				
			
			
			// Get statewise cities on click checkbox - mobile screen
				function get_state_wise_cities(stateSlug){
					
					const cityFilter = $('#fl_city');
					if (stateSlug !== '' && stateSlug !== null && stateSlug !== undefined) {
						
						let stateslugArr = stateSlug.split(',');
						
						$.ajax({
							type: 'POST',
							url: $wp_ur, // Use WordPress AJAX URL
							data: {
								action: 'cities_filter_bystate_for_india_listing',
								current_state_term: stateslugArr,
							},
							success: function(response) {
								
								cityFilter.html(response);
									
							},	
							error: function(xhr, status, error) {
								console.error('Error:', error);
							}	
									
						});
						
					}
			
				}
			
			
			

		   /*================================ Filter submit on mobile screen	===========================*/
			jQuery("#ajax-search-form").on('click','#mob_submit',function(e){
					
				e.preventDefault();
									
					var lastValue = urlArr[urlArr.length - 1];
					window.location.href = "<?php echo home_url('/'); ?>" + lastValue;
							
												
			});	
				
				
			/*================================ city listing	===========================*/
			
			
			var currentPage = 1;
			var maxPages = $("#max_num_pages").val();  // Total number of pages
			
			if( maxPages <=1){
				$('#load-more-button').remove();
			}

			$('#load-more-button').on('click', function() {
			
			var loading = '<img src="<?php echo get_bloginfo('template_url'); ?>/images/loading.gif" class="loading" alt="loading" width="25" height="25">';
				$('#load-more-button').html(loading);
			
			//alert(maxPages);
					if (currentPage < maxPages) {
						currentPage++;
						var ajaxurl = '<?php echo home_url(); ?>/wp-admin/admin-ajax.php';
						
						$.ajax({
							type: 'POST',
							url: ajaxurl,
							data: {
								action: 'state_load_more_posts',
								page: currentPage,
								term: current_term,
							},
							success: function(response) {
								$('#load-more-button').before(response);
								
								$('#load-more-button').html('Load more');
								//console.log(maxPages);
								
								if (currentPage == maxPages) {
									$('#load-more-button').remove();
								}
								
								
							}
						});
					}
				});
				
				
				
				
				
				
			
				
			/*=========== Display ajax load filters ===============*/
				
				
				function get_state_name(state){
					
					const stateFilter = $('#fl_state');
					const cityFilter = $('#fl_city');
					const studymodeFilter = $('#fl_study_mode');
					const instypeFilter = $('#fl_ins_type');
					
					
					
						$.ajax({
							type: 'POST',
							url: $wp_ur, // Use WordPress AJAX URL
							data: {
								action: 'state_for_state_listing_page',
								state_filter: state
							},
							success: function(response) {
									
								stateFilter.html(response);
								
							},	
							error: function(xhr, status, error) {
								console.error('Error:', error);
							}	
									
						});
					
						
						$.ajax({
							type: 'POST',
							url: $wp_ur, // Use WordPress AJAX URL
							data: {
								action: 'cities_for_state_listing',
								cities_filter: state
							},
							success: function(response) {
									
								cityFilter.html(response);
									
							},	
							error: function(xhr, status, error) {
								console.error('Error:', error);
							}	
									
						});
						
						
						$.ajax({
							type: 'POST',
							url: $wp_ur, // Use WordPress AJAX URL
							data: {
								action: 'study_mode_filter',
								study_mode_filter: state
							},
							success: function(response) {
									
								studymodeFilter.html(response);
									
							},	
							error: function(xhr, status, error) {
								console.error('Error:', error);
							}	
									
						});
						
						
						
						
						$.ajax({
							type: 'POST',
							url: $wp_ur, // Use WordPress AJAX URL
							data: {
								action: 'ins_type_filter',
								ins_type_filter: state
							},
							success: function(response) {
									
								instypeFilter.html(response);
									
							},	
							error: function(xhr, status, error) {
								console.error('Error:', error);
							}
									
						});
						
						
						
						
						
				}
				
					
				
		});
			
			
			
			
			
					
			
// Script for realtime search filter	
(function($){
	jQuery("#ajax-search-form").on('keyup','#state_name', function(e) {
		var $this = $(this);
		var exp = new RegExp($this.val(), 'i');
		jQuery(".state-checkboxes label").each(function() {
		  var $self = $(this);
		  if(!exp.test($self.text())) {
			$self.parent().hide();
		  } else {
			$self.parent().show();
		  }
		});
	  });
	})(jQuery);		
		
		
	(function($){
	  jQuery("#ajax-search-form").on('keyup','#location', function(e) {
		var $this = $(this);
		var exp = new RegExp($this.val(), 'i');
		jQuery(".location-checkboxes label").each(function() {
		  var $self = $(this);
		  if(!exp.test($self.text())) {
			$self.parent().hide();
		  } else {
			$self.parent().show();
		  }
		});
	  });
	})(jQuery);		
			
	(function($){
	   jQuery("#ajax-search-form").on('keyup','#studymode', function(e) {  
		var $this = $(this);
		var exp = new RegExp($this.val(), 'i');
		jQuery(".studymode-checkboxes label").each(function() {
		  var $self = $(this);
		  if(!exp.test($self.text())) {
			$self.parent().hide();
		  } else {
			$self.parent().show();
		  }
		});
	  });
	})(jQuery);

	(function($){
	jQuery("#ajax-search-form").on('keyup','#instype', function(e) { 
		var $this = $(this);
		var exp = new RegExp($this.val(), 'i');
		jQuery(".instype-checkboxes label").each(function() {
		  var $self = $(this);
		  if(!exp.test($self.text())) {
			$self.parent().hide();
		  } else {
			$self.parent().show();
		  }
		});
	  });
	})(jQuery);
		


	
	</script>
	 <?php
	  }
	  
  	
}
add_action ( 'wp_footer', 'state_hook_inFooter', 900);