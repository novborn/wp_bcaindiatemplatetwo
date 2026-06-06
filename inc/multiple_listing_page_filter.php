<?php
// for city listing filter
function check_cities_and_state_filter() {
	
	$locations = isset($_POST['formdataAll']) ? $_POST['formdataAll'] : array();
	
	$resultsArr = array();
	foreach ($locations as $currentCity) {
		
		global $wpdb;
	 	$db_table_name =  $wpdb->prefix. 'states_cities';
		$sql = "SELECT * FROM ". $db_table_name. " WHERE city_slug='" .$currentCity. "'";
		$results = $wpdb->get_results($sql);
		$resultsArr[] = $results;
		
	}
	
	
	
	// Initialize an empty array to store state slugs
	$states = array();
	foreach ($resultsArr as $innerArray) {
		foreach ($innerArray as $obj) {

			$states[] = $obj->state_slug;
		}
	}

	//print_r($stateSlugs);
	if( count($states) > 0){
		
		$html = array('messesge'=>'success','state_slug'=>$states);
		
	}else{
		
		$html = array('messesge'=>'fail');
	}
	
	
	echo json_encode($html);
    die();
}

add_action('wp_ajax_check_cities_and_state_filter', 'check_cities_and_state_filter');
add_action('wp_ajax_nopriv_check_cities_and_state_filter', 'check_cities_and_state_filter');





// for states listing filter
function check_state_and_cities_filter() {
	
	$states = isset($_POST['formdataAll']) ? $_POST['formdataAll'] : array();
	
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

	//print_r($stateSlugs);
	if( count($cities) > 0){
		
		$html = array('messesge'=>'success','cities_slug'=>$cities);
		
	}else{
		
		$html = array('messesge'=>'fail');
	}
	
	
	echo json_encode($html);
    die();
}

add_action('wp_ajax_check_check_state_and_cities_filter', 'check_state_and_cities_filter');
add_action('wp_ajax_nopriv_check_state_and_cities_filter', 'check_state_and_cities_filter');








// multiple search page - checboxes //

function custom_search() {
	

	// function for list of title results
	function generateCollegeLists($states, $cities, $studymode, $instype, $total) {
		
		
		$stateArray = array();
		foreach ($states as $stateItem) {
			$stateItem = ucwords(str_replace('-', ' ', $stateItem));
			
			if( $stateItem=='Delhi Ncr'){
				$stateItem ='Delhi / NCR';
			}else{
				$stateItem = $stateItem;
			}
			
			$stateArray[] = $stateItem;
		}
		
		$citiesArray = array();
		foreach ($cities as $citiesItem) {
			$citiesItem = ucwords(str_replace('-', ' ', $citiesItem)); 
			$citiesArray[] = $citiesItem;
		}
		
		
		$state_city_merge = array_merge($stateArray,$citiesArray);
		
		$foundCities = array_map('ucwords', $state_city_merge);
		$foundStudymode = array_map('ucwords', $studymode);
		$foundInstype = array_map('ucwords', $instype);

		$citiesCount = count($foundCities);
		$studymodeCount = count($foundStudymode);
		$instypeCount = count($foundInstype);
		
			if ($citiesCount === 0  &&   $studymodeCount === 0 && $instypeCount === 0) {
				
				$url = home_url('/city-district');
				//echo("<script>location.href = '".$url."'</script>");
			
			}else{
					if ($citiesCount === 1) {
						
						return "List of " . $total . " " . implode(', ', $foundInstype) . " Colleges " . implode(', ', $foundStudymode) . " in " . implode(' ',$foundCities);
					
					} elseif ($citiesCount === 2) {
						
						return "List of " . $total . " " . implode(', ', $foundInstype) . " Colleges " . implode(', ', $foundStudymode) . " in " . implode(' and ', $foundCities);
					
					} elseif ($citiesCount > 2) {
					
						$lastCity = array_pop($foundCities);
						return "List of " . $total . " " . implode(', ', $foundInstype) . " Colleges " . implode(', ', $foundStudymode) . " in " . implode(', ', $foundCities) . " and " . $lastCity;
					
					} else {
					
							if ($citiesCount > 0) {
								$in = 'in';
							}else{
								$in = '';	
							}
								
							if ($studymodeCount > 0 || $instypeCount > 0 ) {
								return "List of " . $total . " " . implode(', ', $foundInstype) . " Colleges " . implode(', ', $foundStudymode) . $in . implode(', ', $foundCities);
							} else {
								return "List of " . $total. " BCA Colleges in India";
							}
					
					}
					
						
					
			}	
			return "List of " . $total. " BCA Colleges in India";		
		}
		
    // Get the selected categories from the AJAX request
    $categories = isset($_POST['formdataAll']) ? $_POST['formdataAll'] : array();
	
	//echo "<pre>";
	//print_r($categories);
	//echo "</pre>";
	//exit;
	
	
	$stateValues = array();
	foreach ($categories as $item) {
		if ($item['name'] === 'state_name[]') {
			$stateValues[] = $item['value'];
		}
	}
	
	
	$locationValues = array();
	foreach ($categories as $item) {
		if ($item['name'] === 'location[]') {
			$locationValues[] = $item['value'];
		}
	}

	$studymodeValues = array();
	foreach ($categories as $item) {
		if ($item['name'] === 'studymode[]') {
			$studymodeValues[] = $item['value'];
		}
	}
	
	
	$instypeValues = array();
	foreach ($categories as $item) {
		if ($item['name'] === 'instype[]') {
			$instypeValues[] = $item['value'];
		}
	}
	
	
	
	
	
	
		
	// create query for WP
	
	if( count($stateValues) > 0 ){
	
			$getstateValues = array(
				'taxonomy' => 'state', // Replace with your first taxonomy name
				'field' => 'slug', // Use 'slug' or 'id' depending on how you want to query
				'terms' => $stateValues, // Replace with the terms you want to query for in location taxonomy
				);		
	}
	
	if( count($locationValues) > 0 ){
	
			$getlocationValues = array(
				'taxonomy' => 'location', // Replace with your first taxonomy name
				'field' => 'slug', // Use 'slug' or 'id' depending on how you want to query
				'terms' => $locationValues, // Replace with the terms you want to query for in location taxonomy
				);		
	}
	
	
	
	if( count($studymodeValues) > 0 ){
	
			$getstudymodeValues = array(
				'taxonomy' => 'studymode',
				'field' => 'slug',
				'terms' => $studymodeValues,
			);	
	}
	
	
	
	if( count($instypeValues) > 0 ){
	
			$getinstypeValues = array(
				'taxonomy' => 'instype',
				'field' => 'slug',
				'terms' => $instypeValues,
			);	
	}
	
	
	
		  $tax_queries = array(
			'relation' => 'AND', // Use 'AND' for posts matching both taxonomies
			$getstateValues,
			$getlocationValues,
			$getstudymodeValues,
			$getinstypeValues,
			array(
				'taxonomy' => 'filter',
				'field' => 'slug',
				'terms' => 'colleges',
			),
		);
		
	
	
	$tax_queries_json = json_encode(array_filter($tax_queries)); 
	
	
	//echo "<pre>";
	//print_r(array_filter($tax_queries));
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
							'tax_query' => array_filter($tax_queries) 
										
						);
						
						$posts = new WP_Query($args);
						$totalPosts = $posts->found_posts;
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
			<!-- card end -->							
					<?php
				
			endwhile;
									?>
									<form id="ajax_current_checkbox_filter">
									
									
									<?php
										foreach($stateValues as $state_value){
										?>
										<input type="hidden" name="state_name[]" id="state_name" value="<?php echo $state_value; ?>">
										<?php
										}
									?>
									
									<?php
										foreach($locationValues as $city_value){
										?>
										<input type="hidden" name="location[]" id="location" value="<?php echo $city_value; ?>">
										<?php
										}
									?>
									<?php
										foreach($studymodeValues as $studymode_value){
										?>
										<input type="hidden" name="studymode[]" id="studymode" value="<?php echo $studymode_value; ?>">
										<?php
										}	
									?>
									<?php
										foreach($instypeValues as $instype_value){
										?>
										<input type="hidden" name="instype[]" id="instype" value="<?php echo $instype_value; ?>">
										<?php
										}
									?>
										<input type="hidden" name="max_num_pages" id="max_num_pages" value="<?php echo $posts->max_num_pages; ?>">
										
									</form>
									
									<span id="total_posts" style="display:none"><?php echo generateCollegeLists($stateValues,$locationValues,$studymodeValues,$instypeValues,$totalPosts); ?></span>
									<?php	
									
									
									
									
				else :
					
				$response =  'No Colleges found';
			
				?><span><?php echo $response; ?></span><span id="total_posts" style="display:none"><?php echo $response; ?></span><?php
			
				
				
			
			
		endif;		

		if( $posts->max_num_pages > 1){
		?>
		<button class="secondary-button" id="load_more_checkbox_button">Load More</button>
		<a style="visibility: hidden;" href="<?php echo home_url().'/colleges'; ?>" >view all</a>
		
		<?php 
		}
		
		
		
		wp_reset_postdata();

    die();
}

add_action('wp_ajax_custom_search', 'custom_search');
add_action('wp_ajax_nopriv_custom_search', 'custom_search');






// multiple search page - load more
function load_more_custom_search() {

	
    $current_filter_data = isset($_POST['current_filter_data']) ? $_POST['current_filter_data'] : array();
	
	//echo "<pre>";
	//print_r($current_filter_data);
	//echo "</pre>";
	//exit;
	
	
	
	$stateValues = array();
	foreach ($current_filter_data as $item) {
		if ($item['name'] === 'state_name[]') {
			$stateValues[] = $item['value'];
		}
	}
	
	$locationValues = array();
	foreach ($current_filter_data as $item) {
		if ($item['name'] === 'location[]') {
			$locationValues[] = $item['value'];
		}
	}

	$studymodeValues = array();
	foreach ($current_filter_data as $item) {
		if ($item['name'] === 'studymode[]') {
			$studymodeValues[] = $item['value'];
		}
	}
	
	
	$instypeValues = array();
	foreach ($current_filter_data as $item) {
		if ($item['name'] === 'instype[]') {
			$instypeValues[] = $item['value'];
		}
	}
	
	
	
	
	
	
	
	// create query for WP
	
	if( count($stateValues) > 0 ){
	
			$getstateValues = array(
				'taxonomy' => 'state', // Replace with your first taxonomy name
				'field' => 'slug', // Use 'slug' or 'id' depending on how you want to query
				'terms' => $stateValues, // Replace with the terms you want to query for in location taxonomy
				);		
	}
	
	
	
	if( count($locationValues) > 0 ){
	
			$getlocationValues = array(
				'taxonomy' => 'location', // Replace with your first taxonomy name
				'field' => 'slug', // Use 'slug' or 'id' depending on how you want to query
				'terms' => $locationValues, // Replace with the terms you want to query for in location taxonomy
				);		
	}
	
	
	
	if( count($studymodeValues) > 0 ){
	
			$getstudymodeValues = array(
				'taxonomy' => 'studymode',
				'field' => 'slug',
				'terms' => $studymodeValues,
			);	
	}
	
	
	
	if( count($instypeValues) > 0 ){
	
			$getinstypeValues = array(
				'taxonomy' => 'instype',
				'field' => 'slug',
				'terms' => $instypeValues,
			);	
	}
	
	
	
		  $tax_queries = array(
			'relation' => 'AND', // Use 'AND' for posts matching both taxonomies
			$getstateValues,
			$getlocationValues,
			$getstudymodeValues,
			$getinstypeValues,
			array(
				'taxonomy' => 'filter',
				'field' => 'slug',
				'terms' => 'colleges',
			),
		);
		
	


	//echo "<pre>";
	//print_r(array_filter($tax_queries));
	//echo "</pre>";
	//exit;
	
					if( !empty(get_state_name()) ){
		
						$state_name = get_state_name();
						$state_name = ", ".$state_name;
						
					}else{
						
						$state_name ='';
						
					}
	
					$paged = $_POST['page'];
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
			<!-- card end -->							
					<?php
				
			endwhile;
			
				else :
			echo 'No colleges found';
			
		endif;								
		wp_reset_postdata();


    die();
}

add_action('wp_ajax_load_more_custom_search', 'load_more_custom_search');
add_action('wp_ajax_nopriv_load_more_custom_search', 'load_more_custom_search');






// add custom js in footer
function multiple_search_hook_inFooter() {
   
	if(is_page_template( 'template-custom-search.php' ) ){	
	
	
	
		?>
	<script type="text/javascript">

	jQuery(document).ready(function($) {
			
			
				let urlArr = [];
				const prefix = "<?php echo strtolower(webPrefix()); ?>";
				const filterLeft = $('.filter-wrap-inner .filter-left');
				
				
				
				// Redirect to state listing page
				$('#ajax-search-form').on('change','.state-checkboxes input[type="radio"]',function(event) {
					event.stopPropagation(); // Prevent event bubbling
					
					let state_slug = '';
					let currentstateSlug = '';
					
					$('#ajax-search-form .state-checkboxes input[type="radio"]').each(function() {
						if ($(this).is(":checked")) {

							state_slug += "-" + $(this).val();
							
						}

					});

					
					if (filterLeft.hasClass('show-filter')) {

							currentstateSlug = prefix + '-colleges' + '-in' + state_slug;
							urlArr.push( currentstateSlug );
							get_state_wise_cities($(this).val());

					} else {
							
							currentstateSlug = prefix + '-colleges' + '-in' + state_slug;

							window.location.href = "<?php echo home_url(); ?>/" + currentstateSlug;
						
					}

					
				});
	
	
				
				
				
			//Redirect to multiple search page	
			function create_filter_slug(){
				
					
					let state_id = '';
					let current_state_term_id = $("#ajax-search-form #current_state_term_id").val();
					if (current_state_term_id !== '' && current_state_term_id !== null && current_state_term_id !== undefined) {
						state_id = '?state_id=' + current_state_term_id;
					}else{
						state_id = '';	
					}
					
					let currentSlug = '';
					let ins_type = '';
					let studymode = '';
					let location = '';
					
					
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

					$('#ajax-search-form .location-checkboxes input[type="checkbox"]').each(function() {
						if ($(this).is(":checked")) {
							location += "-" + $(this).val();
						}
					});

					
					const location_checked_count = $('.location-checkboxes .checkbox:checked').length;
					const studymode_checked_count = $('.studymode-checkboxes .checkbox:checked').length;
					const ins_type_checked_count = $('.instype-checkboxes .checkbox:checked').length;
					
					
					if ( location_checked_count ===1 && studymode_checked_count===0 && ins_type_checked_count===0) {
						
							currentSlug = prefix + '-colleges-in' + location; //redirect city listing page
							
					}else if( location_checked_count > 0 ) {
						
							currentSlug = '/search/' + prefix + ins_type + '-colleges' + studymode + '-in' + location + state_id;
							
					}else {
						
						currentSlug = '/search/' + prefix + ins_type + '-colleges' + studymode + state_id;
							
					}
				
					
					if (filterLeft.hasClass('show-filter')) {
						
						urlArr.push( currentSlug );
						
						
					} else {
						
						
						//alert(currentSlug);
						window.location.href = "<?php echo home_url("/"); ?>" + currentSlug;
						
					}
					
				
			}
			
	
			
			
	
				// call functions on checkbox click
				const $instypeCheckbox = $('.instype-checkboxes input[type="checkbox"]');
				const $studymodeCheckbox = $('.studymode-checkboxes input[type="checkbox"]');
				const $locationCheckbox = $('.location-checkboxes input[type="checkbox"]');
			
				$("#ajax-search-form").on("change",$instypeCheckbox.add($studymodeCheckbox).add($locationCheckbox),function(event) {
					
					create_filter_slug();
					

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
								action: 'cities_filter_for_city_listing',
								current_state_term: stateslugArr,
							},
							success: function(response) {
								
								cityFilter.html(response);
							
							},	
							error: function(xhr, status, error) {
								console.error('Error:', error);
							}	
									
						});
						
						
						// get state info
						$.ajax({
							type: 'POST',
							dataType: 'json',
							url: $wp_ur, // Use WordPress AJAX URL
							data: {
								action: 'get_state_current_details',
								current_state_term: stateslugArr,
							},
							success: function(response) {
								
								//console.log(response['messege']);
								
								if( response['messege']==="success"){
									
									//console.log(response['statetermId']);
									//console.log(response['statetermSlug']);
									//console.log(response['statetermName']);
									
									$("#current_state_term").val(response['statetermSlug']);
									$("#current_state_term_id").val(response['statetermId']);
									
									
									
								}
								
								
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
					
					//console.log(lastValue);
					
					window.location.href = "<?php echo home_url("/"); ?>" + lastValue;	
												
			});	
				
	
	
	
		// Remove similar checkbox filter applied on click filter chips - start
	
		$('#filter_chips').on('click','.applied_filter_chips',function() {
		
				
				let applied_filter_chips = [];
				let current_filterchips_value = $(this).data("value");
				applied_filter_chips.push(current_filterchips_value);
				
				$('.checkbox-block input[type="checkbox"]:checked').each(function() {
					var get_checked_value = $(this).val();
					
					
					if ($.inArray(get_checked_value, applied_filter_chips) !== -1) {
						
						$(this).prop("checked", false);
							
				
					}
							
					
				});	
				
			
				$('#current_page').val('1');
				
				create_filter_slug();
			
		});
		
		// Remove similar checkbox filter applied on click filter chips - close
	
	
	
	
	
	
	
		////////////////////// Display data on click read more ////////////////////////////////
		let currentPage = 1;
		var query_slug = $("#query_slug").val();
		var maxPages = $("#max_num_pages").val();  // Total number of pages
		
		$('.filter-cards #search_results #ajax_current_filter').submit(function(e) {
			e.preventDefault();

			$wp_ur = '<?php echo home_url('/wp-admin/admin-ajax.php'); ?>';
			
			var loading = '<img src="<?php echo get_bloginfo('template_url'); ?>/images/loading.gif" class="loading" alt="loading" width="25" height="25">';
			
			$('#load-more-button').html(loading);
			var current_filter_data = $(this).serializeArray();
			//console.log(current_filter_data);
			
			if (currentPage < maxPages) {
					currentPage++;
			
				$.ajax({
					type: 'POST',
					url: $wp_ur, // Use WordPress AJAX URL
					data: {
						action: 'load_more_custom_search',
						current_filter_data: current_filter_data,
						page:currentPage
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
		
		//template-custom-search.php  function name - load_more_custom_search
		$('.filter-cards').on('click', '#load-more-button', function() {
		  
			$('#ajax_current_filter').submit();

		});
		
		
	
	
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
			
			
		
	jQuery(document).ready(function () {
		
		// Handler for .ready() called.
		$('html, body').animate({
			scrollTop: $(".listing-top").outerHeight()
		}, 'slow');
	});		
			
	</script>	
		<?php	
	}
	
	
	
	
}
add_action ( 'wp_footer', 'multiple_search_hook_inFooter', 900);