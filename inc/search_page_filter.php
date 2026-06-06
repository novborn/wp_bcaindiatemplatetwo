<?php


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
							<!--<a href="<?php// echo $placements_url; ?>" class="fee-structure"><?php //echo sprintf("%s Placement Details",ucwords($college_name)); ?></a>-->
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



// add custom js in footer
function search_page_hook_inFooter() {
   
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
						
						window.location.href = "<?php echo home_url(); ?>/search/" + currentSlug;
						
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

	

}
add_action ( 'wp_footer', 'search_page_hook_inFooter', 900);