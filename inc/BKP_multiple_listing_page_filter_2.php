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
	function generateCollegeList($states, $cities, $studymode, $instype, $total) {
		
		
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
									
									<span id="total_posts" style="display:none"><?php echo generateCollegeList($stateValues,$locationValues,$studymodeValues,$instypeValues,$totalPosts); ?></span>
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
			
			
		
			
			//check state of cities 
			function check_state_of_city() {
				
				$wp_ur = '<?php echo home_url('/wp-admin/admin-ajax.php'); ?>';
				
				const checkedValues = [];

				$('.location-checkboxes input[type="checkbox"]').each(function() {
					
					if ($(this).is(':checked')) {
						
						checkedValues.push($(this).val());
									
					}
				  
				});	
				
				
				
				if( checkedValues.length == 0 ){
				
					$('.state-checkboxes .checkbox').each(function(){
								
						$(this).closest('li').css('display','block');
						$(this).closest('li').removeClass("real_time_search");
						
							
					});	
					
					
					
					$('.location-checkboxes .checkbox').each(function(){
								
						$(this).closest('li').css('display','block');
						$(this).closest('li').removeClass("real_time_search");
						
							
					});	
					
					
				}
				
				//console.log(checkedValues);	
				
				
				$.ajax({
					type: 'POST',
					dataType: 'json',
					url: $wp_ur, // Use WordPress AJAX URL
					data: {
						action: 'check_cities_and_state_filter',
						formdataAll: checkedValues
					},
					success: function(response) {
						
						console.log("filter_chips_response form states_" + response['state_slug']);
						
						// start success
						if( response['messesge'] =='success' ){
							
							var stateString = response['state_slug'];
							
							
							$('.state-checkboxes .checkbox').each(function(){
								// Check if the value of the checkbox matches any state slug in the array
								if ($.inArray($(this).val(), stateString) !== -1) {
								
									//$(this).prop("checked", true);
									$(this).closest('li').css('display','block');
									$(this).closest('li').addClass("real_time_search");
									
								
								
								}else{
									
									//$(this).prop("checked", false);
									$(this).closest('li').css('display','none');
									$(this).closest('li').removeClass("real_time_search");
									
								}
								
								
							});
							

						}
						// end success
						
						
					}
					
					
				});
				
				
			}	
				
				
				
				
				

		//check cities of state cities taxonomies	
			function check_cities_of_state() {
				
				$wp_ur = '<?php echo home_url('/wp-admin/admin-ajax.php'); ?>';
				
				const checkedValues = [];

				$('.state-checkboxes input[type="checkbox"]').each(function() {
					
					if ($(this).is(':checked')) {
						
						checkedValues.push($(this).val());
									
					}
				  
				});	
				
				
				
				if( checkedValues.length == 0 ){
				
					$('.location-checkboxes .checkbox').each(function(){
								
						$(this).closest('li').css('display','block');
						$(this).closest('li').removeClass("real_time_search");
						
							
					});	
					
				}	
				
				//console.log(statecheckedValues);	
				
				
				$.ajax({
					type: 'POST',
					dataType: 'json',
					url: $wp_ur, // Use WordPress AJAX URL
					data: {
						action: 'check_state_and_cities_filter',
						formdataAll: checkedValues
					},
					success: function(response) {
						
						console.log("filter_chips_response form cities_" + response['cities_slug']);
					
						
						//start success
						if( response['messesge'] =='success' ){
							
							var citiesString = response['cities_slug'];
							
							$('.location-checkboxes .checkbox').each(function(){
								// Check if the value of the checkbox matches any state slug in the array
								if ($.inArray($(this).val(), citiesString) !== -1) {
								
									//$(this).prop("checked", true);
									$(this).closest('li').css('display','block');
									$(this).closest('li').addClass("real_time_search");
									
									
								}else{
									
									//$(this).prop("checked", false);
									$(this).closest('li').css('display','none');
									$(this).closest('li').removeClass("real_time_search");
									
									
								}
								
								
							});
							

						}
							
						//start end	
						
						
						
						
					}	
						
						
				});
			}	
			
			
			
			
					function create_filter_slug(){
					
						var prefix = 'bca';
						var $instypeCheckbox = $('.instype-checkboxes input[type="checkbox"]');
						var $studymodeCheckbox = $('.studymode-checkboxes input[type="checkbox"]');
						var $locationCheckbox = $('.location-checkboxes input[type="checkbox"]');
						var $stateCheckbox = $('.state-checkboxes input[type="checkbox"]');
						var currentSlug = '';
					
					
							
							// States apply filter on click
							
							var state = '';
							var statecheckedValues = [];
							$stateCheckbox.each(function() {
					
								if ($(this).is(':checked')) {
									
									statecheckedValues.push($(this).val());
									
									
									(function($){
									  jQuery("#state_name").on('keyup', function(e) {
										var $this = $(this);
										var exp = new RegExp($this.val(), 'i');
										jQuery(".state-checkboxes li label").each(function() {
										  var $self = $(this);
										  if(!exp.test($self.text())) {
											$self.parent().hide();
										  } else {
											$self.parent().show();
										  }
										});
									  });
									})(jQuery);	
										
									
								}
								
								
								
							});
							
							
							 
			
							
							

							let state_checked_count = $('.state-checkboxes .checkbox:checked').length;
							
							if( state_checked_count > 0){
								
								state = '-' + statecheckedValues.join('-');
								
							}else{
								
								state = '';
								
									
			
							}
							
												
							// Locations apply filter on click
							var location = '';
							var locationcheckedValues = [];
							$locationCheckbox.each(function() {
					
								if ($(this).is(':checked')) {
						
									locationcheckedValues.push($(this).val());
								}
							});

							let location_checked_count = $('.location-checkboxes .checkbox:checked').length;
							
							if( location_checked_count > 0){
								
								location = '-' + locationcheckedValues.join('-');
								
								
							}else{
								location = '';
							}
							
							
							// instype apply filter on click
							var ins_type = '';
							var instypecheckedValues = [];
							$instypeCheckbox.each(function() {
					
								if ($(this).is(':checked')) {
						
									instypecheckedValues.push($(this).val());
								}
							});

							let instype_checked_count = $('.instype-checkboxes .checkbox:checked').length;
							
							if( instype_checked_count > 0){
								
								ins_type = '-' + instypecheckedValues.join('-');
								
								
							}else{
								ins_type = '';
							}
							
							
							// studymode apply filter on click
							
							var studymode = '';
							var studymode_checked_values = [];
							$studymodeCheckbox.each(function() {
								
								if ($(this).is(':checked')) {
										//alert($(this).val());
									studymode_checked_values.push($(this).val());
								}
							});
							
							let studymode_checked_count = $('.studymode-checkboxes .checkbox:checked').length;
							
							if( studymode_checked_count > 0){
								
								studymode = '-' + studymode_checked_values.join('-');
								
							}else{
								studymode = '';
							}
							
							
							// make url
							if(location_checked_count > 0 || state_checked_count > 0){
								
								//console.log( prefix + ins_type + '-colleges' + studymode + '-in' + location + state);
								
								currentSlug = prefix + ins_type + '-colleges' + studymode + '-in' + location + state;
								updateSlug(currentSlug);
								
								
							}else{
								
								//console.log( prefix + ins_type + studymode + '-colleges');
								
								currentSlug = prefix + ins_type + studymode + '-colleges';
								updateSlug(currentSlug);
							}
							
							
							
						
							// redirect when one city name applied
							//if( location_checked_count == 1 && studymode_checked_count == 0 && instype_checked_count == 0){
								//let get_current_term = jQuery('.location-checkboxes .checkbox:checked').val();
								//window.location.href = "<?php echo home_url(); ?>/bca-colleges-in-" + get_current_term;
									
							//}
							
							
					}		



					
						
				 function updateSlug(currentSlug) {
					
					const newSlug = '<?php echo home_url('/search/'); ?>' + currentSlug; 
					//console.log(newSlug);

					window.history.pushState(null, null, newSlug);
				  }
					

			
			


				// call functions on checkbox click
				var $instypeCheckbox = $('.instype-checkboxes input[type="checkbox"]');
				var $studymodeCheckbox = $('.studymode-checkboxes input[type="checkbox"]');
				var $locationCheckbox = $('.location-checkboxes input[type="checkbox"]');
				var $stateCheckbox = $('.state-checkboxes input[type="checkbox"]');
				$instypeCheckbox.add($studymodeCheckbox).add($locationCheckbox).add($stateCheckbox).on("change", function() {
					
					updateSlug();
					create_filter_slug();
					check_state_of_city();
					check_cities_of_state();

				});			
				
				
				
				
		// add on filter chips of selected checboxes	
		function filter_chips() {
			
			const checkedValues = [];

			// Loop through all checkboxes with class "checkbox"
			$('.checkbox-block .checkbox').each(function(){
				
				if( $(this).is(':checked') ){
				
					checkedValues.push($(this).val());
					
				}
			  
			});
			
			//alert(checkedValues);

			// Clear the existing list
			$('#filter_chips').empty();

			// Create a list item for each checked value and append it to the list
			for (let i = 0; i < checkedValues.length; i++) {
			  
			  
			  //console.log(checkedValues[i]);
			  
			   const listItem = '<span style="text-transform: capitalize;" class="applied_filter_chips" data-value="'+ checkedValues[i] +'">' + checkedValues[i] + '<span class="close-chips">&times;</span></span>';
			  
			   $('#filter_chips').append(listItem);
			   
			}
			
			
			
			
			if(checkedValues.length == 0){
				
				const listItem = '<span style="padding:10px">All Colleges</span>';
			  
			    $('#filter_chips').append(listItem);
				
				
				$('.checkbox-block .checkbox').each(function(){
					
					$(this).prop("checked", false);
					$(this).closest('li').css('display','block');
					
				});
				
				
						(function($){
							 jQuery("#state_name").on('keyup', function(e) {
								var $this = $(this);
								var exp = new RegExp($this.val(), 'i');
								jQuery(".state-checkboxes li label").each(function() {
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
						  jQuery("#location").on('keyup', function(e) {
							var $this = $(this);
							var exp = new RegExp($this.val(), 'i');
							jQuery(".location-checkboxes  li label").each(function() {
							  var $self = $(this);
							  if(!exp.test($self.text())) {
								$self.parent().hide();
							  } else {
								$self.parent().show();
							  }
							});
						  });
						})(jQuery);		
						
				
				
				
			}
			
			$("#filter_count").text(checkedValues.length);
			
			
		  }
				
				
				
				
				
		// template-custom-search.php	
		
		$('#ajax-search-form').submit(function(e) {
			e.preventDefault();

			filter_chips();
			
			
			var loading = '<img src="<?php echo get_bloginfo('template_url'); ?>/images/loading.gif" class="loading" alt="loading" width="25" height="25">';
			
			$('#search_results').html(loading);
			
			
			$wp_ur = '<?php echo home_url('/wp-admin/admin-ajax.php'); ?>';
			
			// Serialize the form data including checkbox values
			var formData = $(this).serializeArray();
			
			 var customFormData = [];
			  $.each(formData, function(index, field) {
				// Remove %5B%5D from the field name
				field.name = field.name.replace(/\%5B\%5D/g, '');
				customFormData.push(field);
			  });

			  // Now you have an array of objects with customized field names
			  //console.log(customFormData);
			
			$.ajax({
				type: 'POST',
				url: $wp_ur, // Use WordPress AJAX URL
				data: {
					action: 'custom_search',
					formdataAll: customFormData
				},
				success: function(response) {
					$('#search_results').html(response);
					
					var totalPosts = $(response).filter('#total_posts').text();
					
					$("#filter_head").text(totalPosts);
					
					$('#load-more-button').html('Load more');
				}
			});
		});
		
		
		
		//template-custom-search.php
		$('.checkbox-block input[type="checkbox"]').change(function() {
		
			$('#ajax-search-form').submit();
			$('#current_page').val('1');
			
		});
		
		
		
		var currentPage = 1;
		var query_slug = $("#query_slug").val();
		var maxPages = $("#max_num_pages").val();  // Total number of pages
		
		if( maxPages <=1){
			//$('#load-more-button').remove();
		}
		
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
		
		
		
		$('#search_results').on('submit', '#ajax_current_checkbox_filter', function(e) {
			e.preventDefault();
			
			var current_page = $('#current_page').val();
			
			var loading = '<img src="<?php echo get_bloginfo('template_url'); ?>/images/loading.gif" class="loading" alt="loading" width="25" height="25">';
			
			$('#search_results').find('#load_more_checkbox_button').html(loading);
			
			$wp_ur = '<?php echo home_url('/wp-admin/admin-ajax.php'); ?>';

			var max_pages = $(this).find("#max_num_pages").val();  // Total number of pages
			
			var load_more_filter_data = $(this).serializeArray();
			
			
				$.ajax({
					type: 'POST',
					url: $wp_ur, 
					data: {
						action: 'load_more_custom_search',
						current_filter_data: load_more_filter_data,
						page: current_page
					},
					success: function(response) {
					
						$('#search_results').find('#load_more_checkbox_button').before(response);
						$('#search_results').find('#load_more_checkbox_button').html('Load more');
						
						
							if (current_page == max_pages) {
								$('#search_results').find('#load_more_checkbox_button').remove();
							}
						
						
					}
				});
			
				
		});



		$('#search_results').on('click', '#load_more_checkbox_button', function(e) {
			e.preventDefault();
			
			var current_page_value = $('#current_page').val();
			var current_page_new_value = parseInt(current_page_value) + 1;
		
			$('#current_page').val(current_page_new_value);
		
			$('#search_results #ajax_current_checkbox_filter').submit();
			
		});





			
		// current filter for state checbox apply-filter
			let current_state_filter = [];
			$("#search_results #ajax_current_filter .state_name").each(function() {
						
				let checkboxValue = $(this).val();
				//console.log(checkboxValue);
				current_state_filter.push(checkboxValue);
					
			});
				
			//console.log("state: "+ current_state_filter);
		
				$.ajax({
					type: 'POST',
					dataType: 'json',
					url: $wp_ur, // Use WordPress AJAX URL
					data: {
						action: 'check_state_and_cities_filter',
						formdataAll: current_state_filter
					},
					success: function(response) {
						
						console.log("response form cities_" + response['messesge']);
						
						
						//start success
						if( response['messesge'] =='success' ){
							
							var citiesString = response['cities_slug'];
							
							$('.location-checkboxes .checkbox').each(function(){
								// Check if the value of the checkbox matches any state slug in the array
								if ($.inArray($(this).val(), citiesString) !== -1) {
								
								
									//$(this).prop("checked", true);
									$(this).closest('li').css('display','block');
									$(this).closest('li').addClass("real_time_search");
									
								
									
								}else{
									
									//$(this).prop("checked", false);
									$(this).closest('li').css('display','none');
									$(this).closest('li').removeClass("real_time_search");
									
									
								}
								
								
							});
							
							
							
							$('.state-checkboxes .checkbox').each(function(){
								// Check if the value of the checkbox matches any state slug in the array
								if ($.inArray($(this).val(), current_state_filter) !== -1) {
							
									$(this).prop("checked", true);
								
								}
						
							
							});
							
							
							

						}
							
						//start end	
							
							
							
						if( response['messesge'] =='fail' ){
							$('.location-checkboxes .checkbox').each(function(){
								
							//	$(this).prop("checked", false);
								$(this).closest('li').css('display','block');
								$(this).closest('li').addClass("real_time_search");
								
							});
							
							
						}
						
						
						
						
					}
				});
				
				
				
				
				
		
		
		
		
		// current filter for location checbox apply-filter
			let current_location_filter = [];
			$("#search_results #ajax_current_filter .location").each(function() {
						
				let checkboxValue = $(this).val();
				
				current_location_filter.push(checkboxValue);
					
			});
				
			//console.log("cities: "+ current_location_filter);
			
				$.ajax({
					type: 'POST',
					dataType: 'json',
					url: $wp_ur, // Use WordPress AJAX URL
					data: {
						action: 'check_cities_and_state_filter',
						formdataAll: current_location_filter
					},
					success: function(response) {
						
					
						console.log("response form states_" + response['messesge']);
							
						
						// start success
						if( response['messesge'] =='success' ){
							
							var stateString = response['state_slug'];
							
							
							$('.state-checkboxes .checkbox').each(function(){
								// Check if the value of the checkbox matches any state slug in the array
								if ($.inArray($(this).val(), stateString) !== -1) {
								
									//$(this).prop("checked", true);
									//$(this).closest('li').css('display','block');
									$(this).closest('li').addClass("real_time_search");
									
								
								
								}else{
									
									//$(this).prop("checked", false);
									//$(this).closest('li').css('display','none');
									$(this).closest('li').removeClass("real_time_search");
									
								}
								
								
							});
							
							
							
							
				
							$('.location-checkboxes .checkbox').each(function(){
								// Check if the value of the checkbox matches any state slug in the array
								if ($.inArray($(this).val(), current_location_filter) !== -1) {
							
									$(this).prop("checked", true);
								
								}
						
							
							});
							




						}
						// end success
						
						
						
						
						
						if( response['messesge'] =='fail' ){
							$('.state-checkboxes .checkbox').each(function(){
								
								//	$(this).prop("checked", false);
								$(this).closest('li').css('display','block');
								$(this).closest('li').addClass("real_time_search");
								
									
							});
							
							
						}
						
						
						
					}

					
				});
			
			
			
			
			
			
			
			
			
			
			

			// current filter for instype checbox apply-filter
			let current_instype_filter = [];
			$("#search_results #ajax_current_filter .instype").each(function() {
						
				let currentcheckboxValue = $(this).val();
				//console.log(currentcheckboxValue);
				current_instype_filter.push(currentcheckboxValue);
					
			});
				
			$(".instype-checkboxes .checkbox").each(function() {
				var instypecheckboxValue = $(this).val();
				//console.log( checkboxValue );
					
				if ($.inArray(instypecheckboxValue, current_instype_filter) !== -1) {
					$(this).prop("checked", true);
					
				}						
			});
		
		



			// current filter for studymode checbox apply-filter
			let current_studymode_filter = [];
			$("#search_results #ajax_current_filter .studymode").each(function() {
						
				let current_studymode_checked_value = $(this).val();
				//console.log(current_studymode_checked_value);
				current_studymode_filter.push(current_studymode_checked_value);
					
			});
				
			$(".studymode-checkboxes .checkbox").each(function() {
				var studymode_checkbox_value = $(this).val();
				//console.log( studymode_checkbox_value );
				if ($.inArray(studymode_checkbox_value, current_studymode_filter) !== -1) {
					$(this).prop("checked", true);
			
				}
									
			});
			
			
			
			
			
		// Remove similar checkbox filter applied on click filter chips - start
	
			$('#filter_chips').on('click','.applied_filter_chips',function() {
		
		
				let applied_filter_chips = [];
				let current_filterchips_value = $(this).data("value");
				
				applied_filter_chips.push(current_filterchips_value);
					
				$(".checkbox-block .checkbox").each(function() {
					var get_checked_value = $(this).val();
					
					 //console.log(get_checked_value);
					
					if ($.inArray(get_checked_value, applied_filter_chips) !== -1) {
						
						$(this).prop("checked", false);
							
				
					}
										
				});
		
		
				$('#ajax-search-form').submit();
				$('#current_page').val('1');
				
				updateSlug();
				create_filter_slug();
				
				check_state_of_city();
				check_cities_of_state();
				
				
			
			});
		
		// Remove similar checkbox filter applied on click filter chips - close

	
	
	
	
	});
	
	
		
		
				
// Script for realtime search filter	
(function($){
	jQuery("#ajax-search-form").on('keyup','#state_name', function(e) {
		var $this = $(this);
		var exp = new RegExp($this.val(), 'i');
		jQuery(".state-checkboxes li.real_time_search label").each(function() {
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
		jQuery(".location-checkboxes li.real_time_search label").each(function() {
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
add_action ( 'wp_footer', 'multiple_search_hook_inFooter', 900);