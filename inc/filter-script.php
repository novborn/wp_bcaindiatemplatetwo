<?php


// for city listing filter
function load_more_posts() {
	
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
								'taxonomy' => 'location',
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
																						
												<!-- card start here -->
					<div class="college-card">
						<div class="card-logo"><img src="<?php echo $logo_url; ?>" alt="logo" width="42" height="42"></div>
						<div class="card-body">
							<div class="card-head"><a href="<?php echo get_the_permalink(get_the_ID()); ?>">			
								<?php echo sprintf("%s%s%s",ucwords($college_name),$city,$state_name); ?></a></div>
								<div class="card-detail">
								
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
						<!--	<a href="<?php //echo $placements_url; ?>" class="fee-structure"><?php //echo sprintf("%s Placement Details",ucwords($college_name)); ?></a>-->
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

add_action('wp_ajax_load_more_posts', 'load_more_posts');
add_action('wp_ajax_nopriv_load_more_posts', 'load_more_posts');



// is search page
function load_more_search_posts() {
	
					if( !empty(get_state_name()) ){
			
						$state_name = get_state_name();
						$state_name = ", ".$state_name;
						
					}else{
						
						$state_name ='';
						
					}
	
					$paged = $_POST['page'];
					$query_slug = $_POST['query_slug'];
					
					$posts_per_page=10;
					$post_type = 'page';
				
					$tax_queries = array(
							array(
								'taxonomy' => 'filter',
								'field' => 'slug',
								'terms' => 'colleges',
							),
					);
				
				
					$meta_query = array(
									  'relation' => 'OR',
									  array(
											  'key' => 'college_name',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE'
									  ),
									 array(
											  'key' => 'meta_title',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'meta_description',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'approved_by',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'overview_introduction',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'overview_highlights',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'overview_specializations_and_fees',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'overview_admission_dates',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'overview_admission',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'overview__entrance_exam_accepted',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'overview_ranking',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'overview_placements',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'overview_faqs',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'college_address',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'admission_introduction',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									 array(
											  'key' => 'admission_dates',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),   
									  array(
											  'key' => 'admission_eligibility',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ), 
									  array(
											  'key' => 'admission_application_form',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ), 
									  array(
											  'key' => 'admission_process',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ), 
									  array(
											  'key' => 'admission_documents_required',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ), 
									  array(
											  'key' => 'admission_faqs',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ), 
									  array(
											  'key' => 'placement_introduction',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ), 
									   array(
											  'key' => 'placement_highlights',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ), 
									   array(
											  'key' => 'placements_trends',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ), 
									   array(
											  'key' => 'placement_highest_package_trends',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ), 
									   array(
											  'key' => 'placement_average_package_trends',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ), 
									  array(
											  'key' => 'placement_company_wise_mba_placement',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ), 
									  array(
											  'key' => 'placement_top_recruiters',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									  array(
											  'key' => 'placement_placement_cell',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									   array(
											  'key' => 'placement_internship',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									  array(
											  'key' => 'placement_alumni_network',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									  array(
											  'key' => 'placements_faqs',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									  array(
											  'key' => 'course_introduction',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									  array(
											  'key' => 'course_highlights',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									  array(
											  'key' => 'course_syllabus',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									  array(
											  'key' => 'course_important_topics',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									   array(
											  'key' => 'course_faqs',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									  
								 );
				
				//'tax_query' => $tax_queries,
					$args = array(
							'post_type' => array('post', 'specialization'),
							'post_status' => 'publish',
							'posts_per_page' => $posts_per_page, 
							'orderby' => 'ID',
							'order' => 'ASC',
							'paged' => $paged,
							'meta_query' => $meta_query
						  );

						$posts = new WP_Query($args);
						$totalPosts = $posts->found_posts;
						$college = ($totalPosts==1) ? 'College' : 'Colleges'; 
						
					global $logo_base_url;	
					
			if ($posts->have_posts()) {
				
				
					while ($posts->have_posts()) { 
					
					$posts->the_post();
												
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
																						
												<!-- card start here -->
					<div class="college-card">
						<div class="card-logo"><img src="<?php echo $logo_url; ?>" alt="logo" width="42" height="42"></div>
						<div class="card-body">
							<div class="card-head"><a href="<?php echo get_the_permalink(get_the_ID()); ?>">			
								<?php echo sprintf("%s%s%s",ucwords($college_name),$city,$state_name); ?></a></div>
								<div class="card-detail">
								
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
							<!--<a href="<?php //echo $placements_url; ?>" class="fee-structure"><?php //echo sprintf("%s Placement Details",ucwords($college_name)); ?></a>-->
						</div>
						<div class="card-buttons">
						<button type="button" class="primary-button apply-now-btn">Apply Now</button>
																			
						</div>
					</div>
			<!-- card end -->							
					<?php
				
					}
			
		}else{
			echo 'No posts found';
		}							
		wp_reset_postdata();
    die();
}

add_action('wp_ajax_load_more_search_posts', 'load_more_search_posts');
add_action('wp_ajax_nopriv_load_more_search_posts', 'load_more_search_posts');




// Add an AJAX action for the custom search

function custom_search() {
    // Get the selected categories from the AJAX request
    $categories = isset($_POST['formdataAll']) ? $_POST['formdataAll'] : array();
	
	//echo "<pre>";
	//print_r($categories);
	//echo "</pre>";
	//exit;
	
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
	

	
					$state_name= get_country_name();
					$state_name = ", ".$state_name;
	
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
			<!-- card end -->							
					<?php
				
			endwhile;
			
			if( $posts->max_num_pages > 10000000 ): ?>
			
			<form id="load_more_ajax">
				<input type="text" class="max_num_pages" value="<?php echo $posts->max_num_pages; ?>">
				<input type="text" class="tax_queries" value="<?php echo $tax_queries_json; ?>">
			</form>
			<button class="secondary-button" id="load-more-button">Load More</button>
			<a style="visibility: hidden;" href="<?php echo home_url().'/colleges'; ?>" >view all</a>
			<?php endif; 
			
			
				else :
			echo 'No posts found';
		endif;								
		wp_reset_postdata();

    die();
}

add_action('wp_ajax_custom_search', 'custom_search');
add_action('wp_ajax_nopriv_custom_search', 'custom_search');







function load_more_custom_search() {
    // Get the selected categories from the AJAX request
    $categories = isset($_POST['formdataAll']) ? $_POST['formdataAll'] : array();
	
	//echo "<pre>";
	//print_r($categories);
	//echo "</pre>";
	//exit;
	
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
	
	
	//if( (count($locationValues) > 0) || (count($studymodeValues) > 0) || (count($instypeValues) > 0) ){
	
		  $tax_queries = array(
			'relation' => 'AND', // Use 'AND' for posts matching both taxonomies
			$getlocationValues,
			$getstudymodeValues,
			$getinstypeValues,
			array(
				'taxonomy' => 'filter',
				'field' => 'slug',
				'terms' => 'colleges',
			),
		);
	//}	
	
	//echo "<pre>";
	//print_r(array_filter($tax_queries));
	//echo "</pre>";
	//exit;
	

	
					$state_name= get_country_name();
					$state_name = ", ".$state_name;
	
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
			<!-- card end -->							
					<?php
				
			endwhile;
			
			if( $posts->max_num_pages > 1 ): ?>
			
			<input type="text" class="max_num_pages" value="<?php echo $posts->max_num_pages; ?>">
			<button class="secondary-button" id="load-more-button">Load More</button>
			<a style="visibility: hidden;" href="<?php echo home_url().'/colleges'; ?>" >view all</a>
			<?php endif; 
			
			
				else :
			echo 'No posts found';
		endif;								
		wp_reset_postdata();

    die();
}

add_action('wp_ajax_custom_search', 'custom_search');
add_action('wp_ajax_nopriv_custom_search', 'custom_search');







// add custom js in footer
function filter_hook_inFooter() {
   

   
   if( is_single() ){	
   ?>
   	<script type="text/javascript">

		jQuery(document).ready(function($) {
			
			var current_term = $("#current_term").val();
			var prefix = 'bca';
			var $instypeCheckbox = $('.instype-checkboxes input[type="checkbox"]');
			var $studymodeCheckbox = $('.studymode-checkboxes input[type="checkbox"]');
			var $locationCheckbox = $('.location-checkboxes input[type="checkbox"]');
			
		
			var ins_type = '';
			$instypeCheckbox.on("change", function() {
				 
				if ($(this).is(":checked")) {
					
					ins_type += "-" + $(this).val();
					
				} else {
					
					ins_type = ins_type.replace("-" + $(this).val(), "");
				}
				
			});

			

			var studymode = '';
			$studymodeCheckbox.on("change", function() {
				 
				if ($(this).is(":checked")) {
					
					studymode += "-" + $(this).val();
					
				} else {
					
					studymode = studymode.replace("-" + $(this).val(), "");
				}
				
			});


			var location = '';
			$locationCheckbox.on("change", function() {
				
				
				if ($(this).is(":checked")) {
					
					location += "-" + $(this).val();
					
				} else {
					
					location = location.replace("-" + $(this).val(), "");
				}
				
			});
			
			var currentSlug = '';
			$instypeCheckbox.add($studymodeCheckbox).add($locationCheckbox).on("change", function() {
			
				
					var location_checked_count = $('.location-checkboxes .checkbox:checked').length;
				
					if(location_checked_count > 0){
						
						console.log( prefix + ins_type + '-colleges' + studymode + '-in' + location );
						currentSlug = prefix + ins_type + '-colleges' + studymode + '-in' + location;
					
					}else{
						
						console.log( prefix + ins_type + studymode + '-colleges');
						
						currentSlug = prefix + ins_type + studymode + '-colleges';
						
					}
					
					var checkedCount = $('.checkbox:checked').length;
					//console.log(checkedCount);
					if( checkedCount > 0 ){
						
						setTimeout(function () {
								window.location.href = "<?php echo home_url(); ?>/search/" + currentSlug + "-" + current_term;
							  }, 0);

					}
			
			});
			
			
			
		// city listing page	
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
							action: 'load_more_posts',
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
			
			
			// checked if location matched
			var checked = $("#current_term").val();
			var checkedValues = checked.split(',');
			
			$(".location-checkboxes .checkbox").each(function() {
				var checkboxValue = $(this).val();
				//console.log( checkboxValue );
				
				if ($.inArray(checkboxValue, checkedValues) !== -1) {
					$(this).prop("checked", true);
					$(this).prop("disabled", true);
				}
				
			});
			
			//alert(performance.navigation.type);
			
			
		});
		
</script>
 <?php
  }
  
  

if(is_page_template( 'template-custom-search.php' ) ){	
	?>
	<script type="text/javascript">

	jQuery(document).ready(function($) {
		
		
		
		
			var prefix = 'bca';
			var $instypeCheckbox = $('.instype-checkboxes input[type="checkbox"]');
			var $studymodeCheckbox = $('.studymode-checkboxes input[type="checkbox"]');
			var $locationCheckbox = $('.location-checkboxes input[type="checkbox"]');
			
		
			
			var ins_type = '';
			var ins_filter_chips = '';
			$instypeCheckbox.on("change", function() {
				 
				if ($(this).is(":checked")) {
					
					ins_type += "-" + $(this).val();
					
				} else {
					
					ins_type = ins_type.replace("-" + $(this).val(), "");
					
				}
				
				
			});

			

			var studymode = '';
			$studymodeCheckbox.on("change", function() {
				 
				if ($(this).is(":checked")) {
					
					studymode += "-" + $(this).val();
					
				} else {
					
					studymode = studymode.replace("-" + $(this).val(), "");
				}
				
			});


			var location = '';
			$locationCheckbox.on("change", function() {
				
				
				if ($(this).is(":checked")) {
					
					location += "-" + $(this).val();
					
				} else {
					
					location = location.replace("-" + $(this).val(), "");
				}
				
			});
			
			var currentSlug = '';
			$instypeCheckbox.add($studymodeCheckbox).add($locationCheckbox).on("change", function() {
			
				
					var location_checked_count = $('.location-checkboxes .checkbox:checked').length;
				
					if(location_checked_count > 0){
						
						//console.log( prefix + ins_type + '-colleges' + studymode + '-in' + location );
						currentSlug = prefix + ins_type + '-colleges' + studymode + '-in' + location;
						
						updateSlug(currentSlug);
					
					}else{
						
						//console.log( prefix + ins_type + studymode + '-colleges');
						
						currentSlug = prefix + ins_type + studymode + '-colleges';
						
						updateSlug(currentSlug);
					}
					
				
			
			});
		
		
		
		 function updateSlug(currentSlug) {
			
			//const newSlug = '/cld_bca/search/' + currentSlug; // Append '/cld_bca/' to the current slug
			const newSlug = '/search/' + currentSlug; // Append '/cld_bca/' to the current slug

			//console.log(newSlug);

			window.history.pushState(null, null, newSlug);
		  }
				
				
				
				
		// add on filter chips of selected checboxes	
		function filter_chips() {
			const checkedValues = [];

			// Loop through all checkboxes with class "checkbox"
			$('.checkbox:checked').each(function() {
			  checkedValues.push($(this).val());
			});

			// Clear the existing list
			$('#filter_chips').empty();

			// Create a list item for each checked value and append it to the list
			for (let i = 0; i < checkedValues.length; i++) {
			  
			   const listItem = '<span style="padding:10px">' + checkedValues[i] + '</span>';
			  
			  $('#filter_chips').append(listItem);
			}
		  }
				
				
		// template-custom-search.php	
		
		$('#ajax-search-form').submit(function(e) {
			e.preventDefault();

			filter_chips();
			
			
			var loading = '<img src="<?php echo get_bloginfo('template_url'); ?>/images/loading.gif" class="loading" alt="loading" width="25" height="25">';
			$('#search_results').html(loading);
			
			
			
			$wp_ur = '<?php echo home_url(); ?>/wp-admin/admin-ajax.php';
			
			// Serialize the form data including checkbox values
			var formData = $(this).serializeArray();
			
			 var customFormData = [];
			  $.each(formData, function(index, field) {
				// Remove %5B%5D from the field name
				field.name = field.name.replace(/\%5B\%5D/g, '');
				customFormData.push(field);
			  });

			  // Now you have an array of objects with customized field names
			  console.log(customFormData);
			
			$.ajax({
				type: 'POST',
				url: $wp_ur, // Use WordPress AJAX URL
				data: {
					action: 'custom_search',
					formdataAll: customFormData
				},
				success: function(response) {
					$('#search_results').html(response);
					
				}
			});
		});
		
		
		
		var currentPage = 1;
		var query_slug = $("#query_slug").val();
		var maxPages = $(".max_num_pages").val();  // Total number of pages
		
		if( maxPages <=1){
			$('#load-more-button').remove();
		}


		//template-custom-search.php
		$('.checkbox-block input[type="checkbox"]').change(function() {
		
			$('#ajax-search-form').submit();
			
		});
		
		
		
		
		//load_more_custom_search
		//template-custom-search.php
		$('#search_results').on('click', '#load-more-button', function() {
          
			$('#load_more_ajax').submit();

		});
		
		
		$('#load_more_ajax').submit(function(e) {
			e.preventDefault();

			var loading = '<img src="<?php echo get_bloginfo('template_url'); ?>/images/loading.gif" class="loading" alt="loading" width="25" height="25">';
			
			$('#load-more-button').html(loading);
			
		
		});
		
		
		
		
	});


 		$(".apply-filter").click(function () {
                // Reload the current URL
                location.reload(true);
          });


	</script>	
		<?php	
	}
	
	
	
	// for search page search.php
	if( is_search() ){
	 ?>
			<script type="text/javascript">

		jQuery(document).ready(function($) {
			
		
			var prefix = 'bca';
			var $instypeCheckbox = $('.instype-checkboxes input[type="checkbox"]');
			var $studymodeCheckbox = $('.studymode-checkboxes input[type="checkbox"]');
			var $locationCheckbox = $('.location-checkboxes input[type="checkbox"]');
			
		
			var ins_type = '';
			$instypeCheckbox.on("change", function() {
				 
				if ($(this).is(":checked")) {
					
					ins_type += "-" + $(this).val();
					
				} else {
					
					ins_type = ins_type.replace("-" + $(this).val(), "");
				}
				
			});

			

			var studymode = '';
			$studymodeCheckbox.on("change", function() {
				 
				if ($(this).is(":checked")) {
					
					studymode += "-" + $(this).val();
					
				} else {
					
					studymode = studymode.replace("-" + $(this).val(), "");
				}
				
			});


			var location = '';
			$locationCheckbox.on("change", function() {
				
				
				if ($(this).is(":checked")) {
					
					location += "-" + $(this).val();
					
				} else {
					
					location = location.replace("-" + $(this).val(), "");
				}
				
			});
			
			var currentSlug = '';
			$instypeCheckbox.add($studymodeCheckbox).add($locationCheckbox).on("change", function() {
			
				
					var location_checked_count = $('.location-checkboxes .checkbox:checked').length;
				
					if(location_checked_count > 0){
						
						console.log( prefix + ins_type + '-colleges' + studymode + '-in' + location );
						currentSlug = prefix + ins_type + '-colleges' + studymode + '-in' + location;
					
					}else{
						
						console.log( prefix + ins_type + studymode + '-colleges');
						
						currentSlug = prefix + ins_type + studymode + '-colleges';
						
					}
					
					var checkedCount = $('.checkbox:checked').length;
					//console.log(checkedCount);
					if( checkedCount > 0 ){
						
						setTimeout(function () {
							window.location.href = "<?php echo home_url(); ?>/search/" + currentSlug;
						}, 0);

					}
			
			});
			
			
			
			
			
			
					
		// city listing page	
		var currentPage = 1;
		var query_slug = $("#query_slug").val();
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
							action: 'load_more_search_posts',
							page: currentPage,
							query_slug: query_slug,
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
			
			
			
			// checked if location matched
			var checked = $("#current_term").val();
			var checkedValues = checked.split(',');
			
			$(".location-checkboxes .checkbox").each(function() {
				var checkboxValue = $(this).val();
				//console.log( checkboxValue );
				
				if ($.inArray(checkboxValue, checkedValues) !== -1) {
					$(this).prop("checked", true);
					$(this).prop("disabled", true);
				}
				
			});
			
			
			
			
			
		});
		
</script>	
		<?php 
		  
	}
  // for search.php close
	
	
	
	
}
add_action ( 'wp_footer', 'filter_hook_inFooter', 900);